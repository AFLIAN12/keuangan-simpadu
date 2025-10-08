<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplateSurat extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'template_surat'; // <-- BARIS INI AKAN MEMPERBAIKI ERROR

    protected $fillable = [
        'nama_template',
        'file_path',
        'tipe',
        'keterangan',
    ];

    /**
     * Relasi ke tabel input_manual (satu template bisa digunakan banyak input manual)
     */
    public function inputManuals(): HasMany
    {
        return $this->hasMany(InputManual::class, 'template_id');
    }

    /**
     * Relasi ke tabel surat (satu template bisa menghasilkan banyak surat)
     */
    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'template_id');
    }
}