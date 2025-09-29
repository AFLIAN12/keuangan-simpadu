<?php

namespace App\Http\Controllers;

use App\Models\Penerima;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\TemplateProcessor;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    // Generate surat Word
    public function generateWord($id)
    {
        $penerima = Penerima::findOrFail($id);

        // Gunakan template surat di storage/app/template_surat.docx
        $template = new TemplateProcessor(storage_path('app/template_surat.docx'));

        // Replace placeholder
        $template->setValue('nama', $penerima->nama);
        $template->setValue('alamat', $penerima->alamat);
        $template->setValue('jabatan', $penerima->jabatan);

        $fileName = 'surat_' . $penerima->id . '.docx';
        $path = storage_path('app/public/' . $fileName);

        $template->saveAs($path);

        return response()->download($path)->deleteFileAfterSend(true);
    }

    // Generate surat PDF
    public function generatePdf($id)
    {
        $penerima = Penerima::findOrFail($id);

        $pdf = Pdf::loadView('surat.template', compact('penerima'));

        return $pdf->download('surat_' . $penerima->id . '.pdf');
    }
}

