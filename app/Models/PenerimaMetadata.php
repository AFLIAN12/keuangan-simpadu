<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenerimaMetadata extends Model
{
    use HasFactory;

    protected $table = 'penerima_metadata';

    protected $fillable = [
        'penerima_id',
        'key_name',
        'value',
    ];

    /**
     * Relasi ke penerima (satu metadata milik satu penerima)
     */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Penerima::class, 'penerima_id');
    }
}