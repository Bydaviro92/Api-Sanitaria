<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreProfessionalRequest;
use App\Http\Requests\Api\V1\UpdateProfessionalRequest;
use App\Http\Resources\ProfessionalResource;
use App\Models\Professional;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class ProfessionalController extends Controller
{
    public function index(): JsonResponse
    {
        $professionals = Professional::query()->orderBy('id')->paginate(15);

        return ApiResponse::success(
            'Profesionales consultados.',
            ProfessionalResource::collection($professionals->getCollection())->resolve(),
            meta: [
                'current_page' => $professionals->currentPage(),
                'last_page' => $professionals->lastPage(),
                'per_page' => $professionals->perPage(),
                'total' => $professionals->total(),
            ],
        );
    }

    public function store(StoreProfessionalRequest $request): JsonResponse
    {
        $professional = Professional::create($request->validated());

        return ApiResponse::success(
            'Profesional creado.',
            (new ProfessionalResource($professional))->resolve(),
            201,
        );
    }

    public function show(Professional $professional): JsonResponse
    {
        return ApiResponse::success(
            'Profesional consultado.',
            (new ProfessionalResource($professional))->resolve(),
        );
    }

    public function update(UpdateProfessionalRequest $request, Professional $professional): JsonResponse
    {
        $professional->update($request->validated());

        return ApiResponse::success(
            'Profesional actualizado.',
            (new ProfessionalResource($professional->refresh()))->resolve(),
        );
    }

    public function destroy(Professional $professional): JsonResponse
    {
        if ($professional->appointments()->exists() || $professional->medicalRecords()->exists()) {
            return ApiResponse::error('No se puede eliminar un profesional con citas o historias clínicas asociadas.', 409);
        }

        $professional->delete();

        return ApiResponse::success('Profesional eliminado.');
    }
}
