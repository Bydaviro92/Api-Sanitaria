<?php

use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MedicalRecordController;
use App\Http\Controllers\Api\V1\PatientController;
use App\Http\Controllers\Api\V1\ProfessionalController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::delete('/logout', [AuthController::class, 'logout']);

        Route::get('/my/patient', [PatientController::class, 'mine'])->middleware('role:patient');
        Route::get('/my/appointments', [AppointmentController::class, 'mine'])->middleware('role:patient');
        Route::get('/my/medical-records', [MedicalRecordController::class, 'mine'])->middleware('role:patient');

        Route::apiResource('patients', PatientController::class)
            ->middleware('role:admin,professional');

        Route::apiResource('professionals', ProfessionalController::class)
            ->only(['index', 'show'])
            ->middleware('role:admin,professional');
        Route::apiResource('professionals', ProfessionalController::class)
            ->except(['index', 'show'])
            ->middleware('role:admin');

        Route::apiResource('appointments', AppointmentController::class)
            ->only(['index', 'show'])
            ->middleware('role:admin,professional,patient');
        Route::apiResource('appointments', AppointmentController::class)
            ->except(['index', 'show'])
            ->middleware('role:admin,professional');

        Route::get('/medical-records', [MedicalRecordController::class, 'index'])
            ->middleware('role:admin,professional');
        Route::get('/medical-records/{medicalRecord}', [MedicalRecordController::class, 'show'])
            ->middleware('role:admin,professional');
        Route::post('/medical-records', [MedicalRecordController::class, 'store'])
            ->middleware('role:admin,professional');
    });
});
