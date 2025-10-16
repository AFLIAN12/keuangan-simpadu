<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Penerima;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PenerimaController extends Controller
{
    /**
     * Menampilkan SEMUA daftar penerima dengan data metadata mereka.
     */
    public function index()
    {
        // --- PERUBAHAN DI SINI: Mengganti paginate() dengan get() ---
        $penerima = Penerima::with('metadata')->latest()->get();
        return response()->json($penerima);
    }
    
    // ... (method lainnya tetap sama) ...
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $fastExcel = new FastExcel;
            if (strtolower($extension) === 'csv') {
                $fastExcel->setDelimiter(';');
            }
            $rows = $fastExcel->import($file);
            
            $errors = [];
            $rules = [
                'nama' => 'required|string|max:255',
            ];

            foreach ($rows as $index => $line) {
                if (empty(array_filter($line))) {
                    continue;
                }
                $normalizedLine = array_change_key_case($line, CASE_LOWER);
                $validator = Validator::make($normalizedLine, $rules);
                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $index + 1,
                        'messages' => $validator->errors()->all(),
                    ];
                }
            }

            if (!empty($errors)) {
                return response()->json([
                    'message' => 'Validasi gagal. Perbaiki data di file Anda dan coba lagi.',
                    'errors' => $errors
                ], 422);
            }
            
            DB::beginTransaction();
            foreach ($rows as $line) {
                if (empty(array_filter($line))) {
                    continue;
                }

                $normalizedLine = array_change_key_case($line, CASE_LOWER);
                $standardColumns = ['nama', 'alamat', 'telepon', 'email', 'jabatan', 'no_surat'];
                $penerimaData = collect($normalizedLine)->only($standardColumns)->toArray();
                
                if (isset($penerimaData['nama']) && !empty($penerimaData['nama'])) {
                    $penerima = Penerima::create($penerimaData);
                    $metadata = collect($normalizedLine)->except($standardColumns);

                    foreach ($metadata as $key => $value) {
                        if ($key && $value !== null) {
                            $keyName = Str::snake($key, '_');
                            $penerima->metadata()->create([
                                'key_name' => $keyName,
                                'value' => $value,
                            ]);
                        }
                    }
                }
            }
            DB::commit();

            return response()->json(['message' => 'Data penerima berhasil divalidasi dan diimpor!'], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan saat memproses file.', 'error' => $e->getMessage()], 500);
        }
    }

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
            'metadata' => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();
            $standardData = collect($validated)->except('metadata')->toArray();
            $penerima->update($standardData);
            $penerima->metadata()->delete();
            if (!empty($validated['metadata'])) {
                foreach ($validated['metadata'] as $meta) {
                    if (!empty($meta['key_name']) && isset($meta['value'])) {
                         $penerima->metadata()->create([
                            'key_name' => Str::snake($meta['key_name'], '_'),
                            'value' => $meta['value'],
                        ]);
                    }
                }
            }
            DB::commit();
            return response()->json([
                'message' => 'Data penerima berhasil diperbarui.', 
                'data' => $penerima->fresh()->load('metadata')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal memperbarui data.', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Penerima $penerima)
    {
        $penerima->delete();
        return response()->json(['message' => 'Data penerima berhasil dihapus.']);
    }

    public function destroyBatch(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:penerima,id',
        ]);

        Penerima::whereIn('id', $validated['ids'])->delete();

        return response()->json(['message' => count($validated['ids']) . ' data berhasil dihapus.']);
    }
}
