<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePatientRequest;
use App\Http\Requests\Api\V1\UpdatePatientRequest;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(): JsonResponse
    {
        $patients = Patient::query()->orderBy('id')->paginate(15);

        return ApiResponse::success(
            'Pacientes consultados.',
            PatientResource::collection($patients->getCollection())->resolve(),
            meta: [
                'current_page' => $patients->currentPage(),
                'last_page' => $patients->lastPage(),
                'per_page' => $patients->perPage(),
                'total' => $patients->total(),
            ],
        );
    }

    public function store(StorePatientRequest $request): JsonResponse
    {
        $patient = Patient::create($request->validated());

        return ApiResponse::success('Paciente creado.', (new PatientResource($patient))->resolve(), 201);
    }

    public function show(Patient $patient): JsonResponse
    {
        return ApiResponse::success('Paciente consultado.', (new PatientResource($patient))->resolve());
    }

    public function update(UpdatePatientRequest $request, Patient $patient): JsonResponse
    {
        $patient->update($request->validated());

        return ApiResponse::success('Paciente actualizado.', (new PatientResource($patient->refresh()))->resolve());
    }

    public function destroy(Patient $patient): JsonResponse
    {
        if ($patient->appointments()->exists() || $patient->medicalRecords()->exists()) {
            return ApiResponse::error('No se puede eliminar un paciente con citas o historias clínicas asociadas.', 409);
        }

        $patient->delete();

        return ApiResponse::success('Paciente eliminado.');
    }

    public function mine(Request $request): JsonResponse
    {
        $patient = Patient::query()->whereBelongsTo($request->user(), 'user')->firstOrFail();

        return ApiResponse::success('Perfil del paciente.', (new PatientResource($patient))->resolve());
    }
}
