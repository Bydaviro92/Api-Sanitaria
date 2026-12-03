<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreMedicalRecordRequest;
use App\Http\Resources\MedicalRecordResource;
use App\Models\MedicalRecord;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $records = $this->visibleRecords($request->user())
            ->with(['patient', 'professional'])
            ->orderByDesc('recorded_at')
            ->paginate(15);

        return $this->recordListResponse($records, 'Historias clínicas consultadas.');
    }

    public function store(StoreMedicalRecordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        if ($user->role === 'professional' && (int) $user->professional()->value('id') !== (int) $validated['professional_id']) {
            abort(403);
        }

        $record = MedicalRecord::create($validated)->load(['patient', 'professional']);

        return ApiResponse::success(
            'Historia clínica registrada.',
            (new MedicalRecordResource($record))->resolve(),
            201,
        );
    }

    public function show(Request $request, MedicalRecord $medicalRecord): JsonResponse
    {
        $user = $request->user();

        if ($user->role === 'professional' && (int) $user->professional()->value('id') !== (int) $medicalRecord->professional_id) {
            abort(404);
        }

        $medicalRecord->load(['patient', 'professional']);

        return ApiResponse::success(
            'Historia clínica consultada.',
            (new MedicalRecordResource($medicalRecord))->resolve(),
        );
    }

    public function mine(Request $request): JsonResponse
    {
        $records = $this->visibleRecords($request->user())
            ->with(['patient', 'professional'])
            ->orderByDesc('recorded_at')
            ->paginate(15);

        return $this->recordListResponse($records, 'Historias clínicas del paciente consultadas.');
    }

    private function visibleRecords(User $user): Builder
    {
        $query = MedicalRecord::query();

        if ($user->role === 'patient') {
            $query->where('patient_id', $user->patient()->value('id') ?? 0);
        } elseif ($user->role === 'professional') {
            $query->where('professional_id', $user->professional()->value('id') ?? 0);
        }

        return $query;
    }

    private function recordListResponse(LengthAwarePaginator $records, string $message): JsonResponse
    {
        return ApiResponse::success(
            $message,
            MedicalRecordResource::collection($records->getCollection())->resolve(),
            meta: [
                'current_page' => $records->currentPage(),
                'last_page' => $records->lastPage(),
                'per_page' => $records->perPage(),
                'total' => $records->total(),
            ],
        );
    }
}
