<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penerima extends Model
{
    use HasFactory;

    protected $table = 'penerima';

    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
        'email',
        'jabatan',
        'no_surat',
    ];

    /**
     * Relasi ke metadata (satu penerima bisa punya banyak metadata)
     */
    public function metadata(): HasMany
    {
        return $this->hasMany(PenerimaMetadata::class, 'penerima_id');
    }

    /**
     * Relasi ke surat (satu penerima bisa punya banyak surat)
     */
    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'penerima_id');
    }
}