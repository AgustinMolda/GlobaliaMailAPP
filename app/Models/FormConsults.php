<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormConsults extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombreCompleto',
        'nombreEmpresa',
        'whatsappNumero',
        'email',
        'tipoServicio',
        'consulta',
    ];


    
}
