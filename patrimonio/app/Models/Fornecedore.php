<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fornecedore extends Model {
    use HasFactory;
    protected $table = 'fornecedores';
    protected $fillable = [
        'nome',
        'contacto',
        'email',
        'endereco',
        'ponto_focal',
        'obs',
        'status'
    ];
    
    // Garante que status tenha valor padrão
    protected $attributes = [
        'status' => 'Active'
    ];
}
