<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateSurat extends Model
{
    protected $table = 'template_surat';
    protected $fillable = ['nama_template', 'file_path'];

    public function logs()
    {
        return $this->hasMany(LogExport::class, 'template_id');
    }
}

