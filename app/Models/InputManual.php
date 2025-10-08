<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InputManual extends Model
{
    use HasFactory;

    protected $table = 'input_manual';

    protected $fillable = [
        'template_id',
        'nama',
        'alamat',
        'telepon',
        'email',
        'jabatan',
        'no_surat',
        'keterangan',
    ];

    /**
     * Relasi ke template (satu input manual milik satu template)
     */
    public function templateSurat(): BelongsTo
    {
        return $this->belongsTo(TemplateSurat::class, 'template_id');
    }

    /**
     * Relasi ke metadata (satu input manual bisa punya banyak metadata)
     */
    public function metadata(): HasMany
    {
        return $this->hasMany(InputManualMetadata::class, 'input_manual_id');
    }

    /**
     * Relasi ke surat (satu input manual bisa menghasilkan banyak surat)
     */
    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'input_manual_id');
    }
}