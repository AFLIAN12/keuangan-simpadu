<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Penerima;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // <-- TAMBAHKAN INI
use Rap2hpoutre\FastExcel\FastExcel;

class PenerimaController extends Controller
{
    // ... (method index tetap sama) ...
    public function index()
    {
        $penerima = Penerima::with('metadata')->latest()->paginate(15);
        return response()->json($penerima);
    }
    
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240'
        ]);

        try {
            (new FastExcel)->import($request->file('file'), function ($line) {
                // Konversi semua nama kolom (keys) menjadi huruf kecil
                $normalizedLine = array_change_key_case($line, CASE_LOWER);

                $standardColumns = ['nama', 'alamat', 'telepon', 'email', 'jabatan', 'no_surat'];
                $penerimaData = collect($normalizedLine)->only($standardColumns)->toArray();
                
                if (isset($penerimaData['nama']) && !empty($penerimaData['nama'])) {
                    $penerima = Penerima::create($penerimaData);
                    $metadata = collect($normalizedLine)->except($standardColumns);

                    foreach ($metadata as $key => $value) {
                        if ($key && $value !== null) {
                            // ================== PERUBAHAN DI SINI ==================
                            // Ubah key menjadi snake_case (misal: "masuk kerja" -> "masuk_kerja")
                            $cleanKey = Str::snake($key);
                            // =======================================================
                            
                            $penerima->metadata()->create([
                                'key_name' => $cleanKey,
                                'value' => $value,
                            ]);
                        }
                    }
                }
            });

            return response()->json(['message' => 'Data penerima berhasil diimpor!'], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat memproses file.', 'error' => $e->getMessage()], 500);
        }
    }

    // ... (method show, update, destroy tetap sama) ...
    public function show(Penerima $penerima)
    {
        return $penerima->load('metadata');
    }

    public function update(Request $request, Penerima $penerima)
    {
        $validated = $request->validate([
            'nama' => 'sometimes|required|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'jabatan' => 'nullable|string|max:150',
            'no_surat' => 'nullable|string|max:100',
        ]);

        $penerima->update($validated);

        return response()->json([
            'message' => 'Data penerima berhasil diperbarui.', 
            'data' => $penerima->load('metadata')
        ]);
    }

    public function destroy(Penerima $penerima)
    {
        $penerima->delete();
        return response()->json(['message' => 'Data penerima berhasil dihapus.']);
    }
}

