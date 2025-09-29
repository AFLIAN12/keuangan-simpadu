<?php

use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\SuratController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 🔹 Custom route untuk import/export/preview
Route::post('/penerima/import', [PenerimaController::class, 'import'])->name('penerima.import');
Route::get('/penerima/export-excel', [PenerimaController::class, 'export']);
Route::get('/penerima/export-pdf', [PenerimaController::class, 'exportPdf']);   // Download PDF
Route::get('/penerima/preview-pdf', [PenerimaController::class, 'previewPdf']); // Preview di browser

// 🔹 Resource route (index, store, show, update, destroy)
Route::apiResource('penerima', PenerimaController::class);

// 🔹 Surat
Route::apiResource('surat', SuratController::class);
Route::get('/surat/{id}/word', [SuratController::class, 'generateWord']);
Route::get('/surat/{id}/pdf', [SuratController::class, 'generatePdf']);

// 🔹 Testing view PDF langsung
Route::get('/test-pdf', function () {
    return view('penerima.pdf', ['penerima' => \App\Models\Penerima::all()]);
});
