<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TareaData extends Model
{
    use HasFactory;

    protected $table = 'tarea_data';

    protected $fillable = [
        'fecha_creacion',
        'fecha_vencimiento',
        'estado',
        'aux1',
    ];

    public function extensiones()
    {
        return $this->hasMany(TareaDataExten::class, 'tarea_data_id');
    }
}
