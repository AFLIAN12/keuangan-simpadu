<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Penerima;
use Barryvdh\DomPDF\Facade\Pdf;

class PenerimaController extends Controller
{
    /**
     * Import data penerima dari file Excel/CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        (new FastExcel)->import($request->file('file'), function ($line) {
            // Normalisasi key (supaya header Excel bebas format)
            $normalized = [];
            foreach ($line as $key => $value) {
                $key = strtolower(trim($key));
                $key = str_replace(' ', '_', $key);
                $normalized[$key] = $value;
            }

            return Penerima::create([
                'nama'    => $normalized['nama'] ?? null,
                'alamat'  => $normalized['alamat'] ?? null,
                'telepon' => $normalized['telepon'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diimport'
        ], 201);

    }
    /**
     * Export semua data penerima ke file Excel
     */
    public function export()
    {
        $fileName = 'penerima_' . now()->format('Ymd_His') . '.xlsx';

        return (new \Rap2hpoutre\FastExcel\FastExcel(Penerima::all()))
            ->download($fileName);
    }
    public function exportPdf()
    {
        $penerima = Penerima::all();

        $pdf = Pdf::loadView('penerima.pdf', compact('penerima'))
            ->setPaper('a4', 'portrait'); // bisa juga landscape

        $fileName = 'penerima_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($fileName);
    }

    public function previewPdf()
    {
        $penerima = Penerima::all();

        $pdf = Pdf::loadView('penerima.pdf', compact('penerima'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('penerima_preview.pdf'); // tampilkan di browser
    }

    /**
     * Ambil semua data penerima
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Penerima::all()
        ]);
    }

    /**
     * Tambah data penerima manual
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'alamat'  => 'nullable|string',
            'telepon' => 'nullable|string|max:20'
        ]);

        $penerima = Penerima::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Penerima berhasil ditambahkan',
            'data'    => $penerima
        ], 201);
    }

    /**
     * Detail penerima berdasarkan ID
     */
    public function show(string $id)
    {
        $penerima = Penerima::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $penerima
        ]);
    }

    /**
     * Update data penerima
     */
    public function update(Request $request, string $id)
    {
        $penerima = Penerima::findOrFail($id);

        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'alamat'  => 'nullable|string',
            'telepon' => 'nullable|string|max:20'
        ]);

        $penerima->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Penerima berhasil diperbarui',
            'data'    => $penerima
        ]);
    }

    /**
     * Hapus data penerima
     */
    public function destroy(string $id)
    {
        $penerima = Penerima::findOrFail($id);
        $penerima->delete();

        return response()->json([
            'success' => true,
            'message' => 'Penerima berhasil dihapus'
        ]);
    }
}
