<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Licencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_software',
        'codigo_licencia',
        'referencia_compra',
        'fabricante',
        'tipo_licencia',
        'estado',
        'fecha_vencimiento',
    ];
}