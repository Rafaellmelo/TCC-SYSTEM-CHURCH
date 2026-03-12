<?php

namespace App\Http\Controllers;

use App\Models\Membro;
use App\Models\Financeiro;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalMembros = Membro::where('user_id', $userId)->count();
        $totalHomens = Membro::where('user_id', $userId)->where('sexo', 'Masculino')->count();
        $totalMulheres = Membro::where('user_id', $userId)->where('sexo', 'Feminino')->count();
        $totalBatizados = Membro::where('user_id', $userId)->where('batismo', 'Sim')->count();

        // ➕ Novo: total de NÃO batizados
        $totalNaoBatizados = $totalMembros - $totalBatizados;

        $financeiro = Financeiro::where('user_id', $userId)->get();
        $totalRegistrosFinanceiro = $financeiro->count();

        $saldo = $financeiro->sum(function ($f) {
            return ($f->dizimo + $f->oferta + $f->outros_ganhos + $f->eventos_lucro)
                - ($f->agua + $f->luz + $f->internet + $f->outras_despesas + $f->eventos_gastos);
        });

        return view('dashboard', compact(
            'totalMembros',
            'totalHomens',
            'totalMulheres',
            'totalBatizados',
            'totalNaoBatizados', // <- Enviando para a view
            'saldo',
            'totalRegistrosFinanceiro'
        ));
    }
}
