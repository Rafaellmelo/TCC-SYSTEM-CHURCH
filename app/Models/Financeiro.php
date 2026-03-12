<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financeiro extends Model
{
    use HasFactory;

    protected $table = 'financeiro';
    protected $primaryKey = 'id_registro';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'user_id',
        'ano',
        'mes',
        'dizimo',
        'oferta',
        'agua',
        'luz',
        'internet',
        'outras_despesas',
        'outros_ganhos',
        'eventos_lucro',
        'eventos_gastos'
    ];

    // Relacionamento: um registro pertence a um usuário
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getSaldo()
    {
        return 
            ($this->dizimo +
             $this->oferta +
             $this->outros_ganhos +
             $this->eventos_lucro)
            -
            ($this->agua +
             $this->luz +
             $this->internet +
             $this->outras_despesas +
             $this->eventos_gastos);
    }
}
