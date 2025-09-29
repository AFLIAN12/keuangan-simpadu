<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogExport extends Model
{
    protected $table = 'log_export';
    protected $fillable = ['penerima_id', 'template_id', 'file_path'];

    public function penerima()
    {
        return $this->belongsTo(Penerima::class, 'penerima_id');
    }

    public function template()
    {
        return $this->belongsTo(TemplateSurat::class, 'template_id');
    }
}

