<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Membro extends Model
{
    use HasFactory;

    protected $table = 'membros';

    protected $fillable = [
        'nome',
        'data_nascimento',
        'sexo',
        'telefone',
        'batismo',
        'funcao',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getIdadeAttribute()
{
    return Carbon::parse($this->data_nascimento)->age;
}



}
