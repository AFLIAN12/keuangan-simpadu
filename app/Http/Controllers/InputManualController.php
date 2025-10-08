<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Penerima; // Menggunakan model Penerima
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class InputManualController extends Controller
{
    /**
     * Catatan: Method index() ini fungsinya sama dengan di PenerimaController.
     * Keduanya mengambil data dari sumber yang sama (tabel penerima).
     * Anda bisa memilih untuk menggunakan salah satu endpoint saja di frontend.
     */
    public function index()
    {
        $data = Penerima::with('metadata')->latest()->paginate(15);
        return response()->json($data);
    }

    /**
     * Menyimpan data baru dari input manual ke tabel PENERIMA.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'required|exists:template_surat,id',
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'jabatan' => 'nullable|string|max:150',
            'no_surat' => 'nullable|string|max:100',
            'metadata' => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();

            // Buat data penerima baru di tabel 'penerima'
            $penerima = Penerima::create([
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'] ?? null,
                'telepon' => $validated['telepon'] ?? null,
                'email' => $validated['email'] ?? null,
                'jabatan' => $validated['jabatan'] ?? null,
                'no_surat' => $validated['no_surat'] ?? null,
            ]);

            // Proses dan simpan metadata jika ada
            if (!empty($validated['metadata'])) {
                foreach ($validated['metadata'] as $meta) {
                    if (!empty($meta['key']) && !empty($meta['value'])) {
                        $keyName = Str::snake($meta['key'], '_');
                        $penerima->metadata()->create([
                            'key_name' => $keyName,
                            'value' => $meta['value']
                        ]);
                    }
                }
            }
            
            DB::commit();

            return response()->json([
                'message' => 'Data manual berhasil disimpan.',
                'data' => $penerima->load('metadata')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menyimpan data.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Menampilkan detail satu data penerima.
     * Menggunakan Route-Model Binding dengan model Penerima.
     */
    public function show(Penerima $penerima)
    {
        return response()->json($penerima->load('metadata'));
    }

    /**
     * Memperbarui data penerima.
     * Menggunakan Route-Model Binding dengan model Penerima.
     */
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

    /**
     * Menghapus data penerima.
     * Menggunakan Route-Model Binding dengan model Penerima.
     */
    public function destroy(Penerima $penerima)
    {
        $penerima->delete();
        return response()->json(['message' => 'Data penerima berhasil dihapus.']);
    }
}

