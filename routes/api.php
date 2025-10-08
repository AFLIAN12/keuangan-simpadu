<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\InputManualController;
use App\Http\Controllers\SuratController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Endpoint untuk otentikasi (tidak memerlukan login)
Route::post('/login', [AuthController::class, 'login']);

// --- Template Surat ---
// Kita hanya akan menggunakan apiResource untuk konsistensi.
// Rute 'POST /templates' akan menangani upload/store.
Route::apiResource('templates', TemplateController::class);

// --- Penerima (dari Excel) ---
Route::post('/penerima/import', [PenerimaController::class, 'importExcel'])->name('penerima.import');
Route::apiResource('penerima', PenerimaController::class);

// --- Input Manual ---
Route::apiResource('manual', InputManualController::class);

// --- Surat ---
Route::get('/surat', [SuratController::class, 'index']);
Route::post('/surat/generate', [SuratController::class, 'generate']);
Route::get('/surat/download/{surat}', [SuratController::class, 'download']);
Route::post('/surat/download-batch', [SuratController::class, 'downloadBatchAsZip']);
// == ROUTE BARU YANG LEBIH CANGGIH ==
Route::get('/surat/download/{surat}/{format}', [SuratController::class, 'downloadAsFormat']);

// --View Surat--
Route::get('/surat/preview/{surat}', [SuratController::class, 'preview']);
Route::get('/surat', [SuratController::class, 'index']);
