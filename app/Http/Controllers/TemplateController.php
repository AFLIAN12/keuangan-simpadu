<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller; // <-- BARIS INI DITAMBAHKAN
use App\Models\TemplateSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    /**
     * Menampilkan daftar semua template surat.
     */
    public function index()
    {
        return response()->json(TemplateSurat::latest()->get());
    }

    /**
     * Menyimpan template surat baru yang di-upload.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'file' => 'required|file|mimes:doc,docx|max:5120', // Maksimum 5MB
        ]);

        $file = $request->file('file');
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Simpan file ke storage/app/public/templates
        $path = $file->storeAs('templates', $fileName, 'public');

        $template = TemplateSurat::create([
            'nama_template' => $request->nama_template,
            'keterangan' => $request->keterangan,
            'file_path' => $path,
            'tipe' => 'word',
        ]);

        return response()->json([
            'message' => 'Template berhasil di-upload.',
            'data' => $template
        ], 201);
    }

    /**
     * Menampilkan detail satu template surat.
     */
    public function show(TemplateSurat $template)
    {
        return response()->json($template);
    }

    /**
     * Memperbarui data template surat (nama & keterangan).
     */
    public function update(Request $request, TemplateSurat $template)
    {
        $validated = $request->validate([
            'nama_template' => 'sometimes|required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $template->update($validated);

        return response()->json([
            'message' => 'Template berhasil diperbarui.',
            'data' => $template
        ]);
    }

    /**
     * Menghapus template surat (record database & file fisik).
     */
    public function destroy(TemplateSurat $template)
    {
        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($template->file_path)) {
            Storage::disk('public')->delete($template->file_path);
        }

        // Hapus record dari database
        $template->delete();

        return response()->json(['message' => 'Template berhasil dihapus.'], 200);
    }
}
