<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerima extends Model
{
    protected $table = 'penerima';
    protected $fillable = ['nama', 'alamat', 'jabatan'];

    public function logs()
    {
        return $this->hasMany(LogExport::class, 'penerima_id');
    }
}

