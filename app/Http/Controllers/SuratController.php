<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Penerima;
use App\Models\Surat;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage; // <-- PERBAIKAN: Menambahkan impor yang hilang
use Illuminate\Support\Str;              // <-- PERBAIKAN: Menambahkan impor yang hilang
use PhpOffice\PhpWord\TemplateProcessor; // <-- PERBAIKAN: Menambahkan impor yang hilang
use ZipArchive;                          // <-- PERBAIKAN: Menambahkan impor yang hilang
use PhpOffice\PhpWord\IOFactory;         // <-- PERBAIKAN: Menambahkan impor yang hilang
use Barryvdh\DomPDF\Facade\Pdf;          // <-- PERBAIKAN: Menambahkan impor yang hilang

class SuratController extends Controller
{
    // ... (method lainnya tetap sama) ...

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required|exists:template_surat,id',
            'penerima_ids' => 'required|array|min:1',
            'penerima_ids.*' => 'exists:penerima,id',
            'judul' => 'nullable|string|max:255',
            'format' => 'nullable|string|in:docx,pdf',
            'no_surat_start' => 'nullable|integer' // <-- Perubahan: hanya menerima angka awal
        ]);

        $template = TemplateSurat::findOrFail($validated['template_id']);
        $templatePath = storage_path('app/public/' . $template->file_path);
        
        if (!file_exists($templatePath)) {
            return response()->json(['message' => 'File template tidak ditemukan.'], 404);
        }

        $penerimas = Penerima::with('metadata')->find($validated['penerima_ids']);
        $generatedSuratIds = [];
        $format = $validated['format'] ?? 'docx';
        $outputPath = 'public/generated_surat';
        Storage::makeDirectory($outputPath);

        // ================== LOGIKA BARU YANG DISEDERHANAKAN ==================
        $nomorSuratCounter = $validated['no_surat_start'] ?? null;
        // ======================================================================

        foreach ($penerimas as $penerima) {
            $templateProcessor = new TemplateProcessor($templatePath);

            $nomorSuratUntukPenerima = $penerima->no_surat; // Default dari data penerima

            // ================== LOGIKA BARU YANG DISEDERHANAKAN ==================
            if ($nomorSuratCounter !== null) {
                // Format angka agar selalu 3 digit (misal: 007, 008, 012)
                $nomorSuratUntukPenerima = str_pad($nomorSuratCounter, 3, '0', STR_PAD_LEFT);
                $nomorSuratCounter++; // Naikkan counter untuk penerima berikutnya
            }
            // ======================================================================

            $templateProcessor->setValue('nama', $penerima->nama ?? '');
            $templateProcessor->setValue('alamat', $penerima->alamat ?? '');
            $templateProcessor->setValue('jabatan', $penerima->jabatan ?? '');
            // Mengisi placeholder ${no_surat}
            $templateProcessor->setValue('no_surat', $nomorSuratUntukPenerima ?? '');
            $templateProcessor->setValue('tanggal', now()->translatedFormat('d F Y'));

            foreach ($penerima->metadata as $meta) {
                $valueToSet = $meta->value ?? '';
                try {
                    if (strtotime($valueToSet)) {
                        $valueToSet = Carbon::parse($valueToSet)->translatedFormat('d F Y');
                    }
                } catch (\Exception $e) {
                    // Biarkan nilai apa adanya
                }
                $templateProcessor->setValue($meta->key_name, $valueToSet);
            }
            
            // ... (sisa kode untuk menyimpan file tetap sama) ...
            $baseFileName = Str::slug($penerima->nama) . '_' . time();
            $docxFileName = $baseFileName . '.docx';
            $savedDocxPath = storage_path('app/' . $outputPath . '/' . $docxFileName);
            $templateProcessor->saveAs($savedDocxPath);
            $finalFilePath = $outputPath . '/' . $docxFileName;
            
            if ($format === 'pdf') {
                $pdfFileName = $baseFileName . '.pdf';
                $pdfPath = storage_path('app/' . $outputPath . '/' . $pdfFileName);
                $phpWord = IOFactory::load($savedDocxPath);
                $htmlWriter = IOFactory::createWriter($phpWord, 'HTML');
                $htmlContent = $htmlWriter->getContent();
                Pdf::loadHTML($htmlContent)->save($pdfPath);
                Storage::delete('public/' . $outputPath . '/' . $docxFileName);
                $finalFilePath = $outputPath . '/' . $pdfFileName;
            }

            // Simpan nomor surat LENGKAP ke database
            $nomorSuratLengkap = $nomorSuratUntukPenerima . '/UND/IX/2025';

            $surat = Surat::create([
                'penerima_id' => $penerima->id,
                'template_id' => $template->id,
                'judul' => $validated['judul'] ?? "Surat untuk " . $penerima->nama,
                'file_generated' => $finalFilePath,
                'nomor_surat' => ($nomorSuratCounter !== null) ? $nomorSuratLengkap : $penerima->no_surat,
            ]);
            
            $generatedSuratIds[] = $surat->id;
        }

        return response()->json([
            'message' => count($generatedSuratIds) . ' surat berhasil dibuat dalam format ' . strtoupper($format),
            'generated_ids' => $generatedSuratIds
        ], 201);
    }
    
    // ... (sisa method yang sudah ada) ...
    public function index()
    {
        return Surat::with(['penerima:id,nama', 'templateSurat:id,nama_template'])->latest()->paginate(20);
    }
    
    public function preview(Surat $surat)
    {
        $filePath = storage_path('app/' . $surat->file_generated);

        if (!file_exists($filePath)) {
            return response()->json(['message' => 'File tidak ditemukan di server.'], 404);
        }

        $mimeType = mime_content_type($filePath);
        $headers = ['Content-Type' => $mimeType];

        return response()->file($filePath, $headers);
    }
        
    public function download(Surat $surat)
    {
        $filePath = storage_path('app/' . $surat->file_generated);
        if (!file_exists($filePath)) {
            return response()->json(['message' => 'File tidak ditemukan di server.'], 404);
        }
        return response()->download($filePath);
    }

    public function downloadAsFormat(Surat $surat, $format = 'docx')
    {
        if (!in_array($format, ['docx', 'pdf'])) {
            return response()->json(['message' => 'Format tidak didukung.'], 400);
        }

        $originalPath = storage_path('app/' . $surat->file_generated);
        $originalExtension = pathinfo($originalPath, PATHINFO_EXTENSION);

        if (!file_exists($originalPath)) {
            return response()->json(['message' => 'File asli tidak ditemukan.'], 404);
        }

        if ($originalExtension === $format) {
            return response()->download($originalPath);
        }

        if ($format === 'pdf' && $originalExtension === 'docx') {
            try {
                $tempDir = storage_path('app/public/temp');
                if (!is_dir($tempDir)) {
                    mkdir($tempDir, 0775, true);
                }
                $tempPdfPath = $tempDir . '/' . Str::uuid() . '.pdf';
                
                $phpWord = IOFactory::load($originalPath);
                $htmlWriter = IOFactory::createWriter($phpWord, 'HTML');
                $htmlContent = $htmlWriter->getContent();
                Pdf::loadHTML($htmlContent)->save($tempPdfPath);

                $downloadName = pathinfo($surat->file_generated, PATHINFO_FILENAME) . '.pdf';

                return response()->download($tempPdfPath, $downloadName)->deleteFileAfterSend(true);

            } catch (\Exception $e) {
                return response()->json(['message' => 'Gagal mengonversi file ke PDF.', 'error' => $e->getMessage()], 500);
            }
        }

        return response()->json([
            'message' => 'Konversi dari ' . strtoupper($originalExtension) . ' ke ' . strtoupper($format) . ' tidak didukung.'
        ], 400);
    }
    
    public function downloadBatchAsZip(Request $request)
    {
        $validated = $request->validate([
            'surat_ids' => 'required|array|min:1',
            'surat_ids.*' => 'exists:surat,id',
        ]);
        $surats = Surat::find($validated['surat_ids']);
        $zip = new ZipArchive;
        $zipFileName = 'surat_batch_' . time() . '.zip';
        $zipPath = storage_path('app/public/' . $zipFileName);
        $filesAdded = 0;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($surats as $surat) {
                $filePath = storage_path('app/' . $surat->file_generated);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, basename($filePath));
                    $filesAdded++;
                }
            }
            $zip->close();
        } else {
            return response()->json(['message' => 'Gagal membuat file zip.'], 500);
        }
        if ($filesAdded === 0) {
            if (file_exists($zipPath)) {
                unlink($zipPath);
            }
            return response()->json([
                'message' => 'Tidak ada file yang valid untuk diunduh.'
            ], 404);
        }
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}

