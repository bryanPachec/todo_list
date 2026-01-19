<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TareaDataExten extends Model
{
    use HasFactory;

    protected $table = 'tarea_dataexten';

    protected $fillable = [
        'tarea_data_id',
        'titulo',
        'descripcion',
        'aux1',
    ];

    public function tarea()
    {
        return $this->belongsTo(TareaData::class, 'tarea_data_id');
    }
}
