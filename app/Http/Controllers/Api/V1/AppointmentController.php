<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAppointmentRequest;
use App\Http\Requests\Api\V1\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $appointments = $this->visibleAppointments($request->user())
            ->with(['patient', 'professional'])
            ->orderBy('scheduled_at')
            ->paginate(15);

        return $this->appointmentListResponse($appointments, 'Citas consultadas.');
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $this->ensureAssignedProfessional($request, (int) $validated['professional_id']);

        $appointment = Appointment::create($validated)->load(['patient', 'professional']);

        return ApiResponse::success(
            'Cita creada.',
            (new AppointmentResource($appointment))->resolve(),
            201,
        );
    }

    public function show(Request $request, Appointment $appointment): JsonResponse
    {
        $this->ensureVisibleAppointment($request, $appointment);
        $appointment->load(['patient', 'professional']);

        return ApiResponse::success('Cita consultada.', (new AppointmentResource($appointment))->resolve());
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): JsonResponse
    {
        $validated = $request->validated();
        $professionalId = (int) ($validated['professional_id'] ?? $appointment->professional_id);
        $this->ensureAssignedProfessional($request, $professionalId);
        $this->ensureVisibleAppointment($request, $appointment);

        $appointment->update($validated);
        $appointment->refresh()->load(['patient', 'professional']);

        return ApiResponse::success(
            'Cita actualizada.',
            (new AppointmentResource($appointment))->resolve(),
        );
    }

    public function destroy(Request $request, Appointment $appointment): JsonResponse
    {
        $this->ensureVisibleAppointment($request, $appointment);
        $appointment->delete();

        return ApiResponse::success('Cita eliminada.');
    }

    public function mine(Request $request): JsonResponse
    {
        $appointments = $this->visibleAppointments($request->user())
            ->with(['patient', 'professional'])
            ->orderBy('scheduled_at')
            ->paginate(15);

        return $this->appointmentListResponse($appointments, 'Citas del paciente consultadas.');
    }

    private function visibleAppointments(User $user): Builder
    {
        $query = Appointment::query();

        if ($user->role === 'patient') {
            $query->where('patient_id', $user->patient()->value('id') ?? 0);
        } elseif ($user->role === 'professional') {
            $query->where('professional_id', $user->professional()->value('id') ?? 0);
        }

        return $query;
    }

    private function ensureVisibleAppointment(Request $request, Appointment $appointment): void
    {
        $user = $request->user();

        if ($user->role === 'patient' && (int) $user->patient()->value('id') !== (int) $appointment->patient_id) {
            abort(404);
        }

        if ($user->role === 'professional' && (int) $user->professional()->value('id') !== (int) $appointment->professional_id) {
            abort(404);
        }
    }

    private function ensureAssignedProfessional(Request $request, int $professionalId): void
    {
        $user = $request->user();

        if ($user->role === 'professional' && (int) $user->professional()->value('id') !== $professionalId) {
            abort(403);
        }
    }

    private function appointmentListResponse(LengthAwarePaginator $appointments, string $message): JsonResponse
    {
        return ApiResponse::success(
            $message,
            AppointmentResource::collection($appointments->getCollection())->resolve(),
            meta: [
                'current_page' => $appointments->currentPage(),
                'last_page' => $appointments->lastPage(),
                'per_page' => $appointments->perPage(),
                'total' => $appointments->total(),
            ],
        );
    }
}
