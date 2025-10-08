<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InputManualMetadata extends Model
{
    use HasFactory;

    protected $table = 'input_manual_metadata';

    protected $fillable = [
        'input_manual_id',
        'key_name',
        'value',
    ];

    /**
     * Relasi ke input_manual (satu metadata milik satu input manual)
     */
    public function inputManual(): BelongsTo
    {
        return $this->belongsTo(InputManual::class, 'input_manual_id');
    }
}