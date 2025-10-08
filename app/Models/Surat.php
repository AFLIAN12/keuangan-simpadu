<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surat';

    protected $fillable = [
        'penerima_id',
        'input_manual_id',
        'template_id',
        'nomor_surat',
        'judul',
        'isi',
        'file_generated',
    ];

    /**
     * Relasi ke penerima (sumber data dari Excel)
     */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Penerima::class, 'penerima_id');
    }

    /**
     * Relasi ke input manual (sumber data dari form)
     */
    public function inputManual(): BelongsTo
    {
        return $this->belongsTo(InputManual::class, 'input_manual_id');
    }

    /**
     * Relasi ke template yang digunakan
     */
    public function templateSurat(): BelongsTo
    {
        return $this->belongsTo(TemplateSurat::class, 'template_id');
    }
}