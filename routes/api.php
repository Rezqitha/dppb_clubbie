<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\MeetingNoteController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\MemberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // Akun
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Fitur aktivitas mahasiswa
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('attendances', AttendanceController::class);
    Route::apiResource('meeting-notes', MeetingNoteController::class);

    // Organisasi yang diikuti mahasiswa
    Route::apiResource('organizations', OrganizationController::class);

    // Divisi yang diikuti mahasiswa
    Route::apiResource('divisions', DivisionController::class);

    // Jabatan pribadi mahasiswa dalam divisi
    Route::apiResource(
        'divisions.members',
        MemberController::class
    );
});