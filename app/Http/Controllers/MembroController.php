<?php

namespace App\Http\Controllers;

use App\Models\Membro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
class MembroController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Listar todos os membros do usuário logado
    public function index()
    {
        $membros = Membro::where('user_id', Auth::id())->get();
        return view('membros.index', compact('membros'));
    }

    // Mostrar formulário de criação
    public function create()
    {
        return view('membros.create');
    }

    // Salvar novo membro
    public function store(Request $request)
{
    $request->validate([
        'nome' => 'required|string|max:100',
        'data_nascimento' => 'required|date',
        'sexo' => 'required|in:Masculino,Feminino',
        'telefone' => 'required|string|size:11',
        'batismo' => 'required|in:Sim,Nao',
        'funcao' => 'nullable|string|max:100',
    ], [
        'nome.required' => 'O nome é obrigatório.',
        'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
        'data_nascimento.required' => 'A data de nascimento é obrigatória.',
        'data_nascimento.date' => 'A data de nascimento precisa ser uma data válida.',
        'sexo.required' => 'O sexo é obrigatório.',
        'sexo.in' => 'O sexo precisa ser Masculino ou Feminino.',
        'telefone.required' => 'O telefone é obrigatório.',
        'telefone.size' => 'O telefone deve ter exatamente 11 números.',
        'batismo.required' => 'O campo batismo é obrigatório.',
        'batismo.in' => 'O batismo precisa ser Sim ou Nao.',
        'funcao.max' => 'A função não pode ter mais de 100 caracteres.',
    ]);

    Membro::create([
        'nome' => $request->nome,
        'data_nascimento' => $request->data_nascimento,
        'sexo' => $request->sexo,
        'telefone' => $request->telefone,
        'batismo' => $request->batismo,
        'funcao' => $request->funcao ?? 'Visitante',
        'user_id' => Auth::id(),
    ]);

    return redirect()->route('membros.index')->with('success', 'Membro cadastrado com sucesso!');
}


    // Mostrar formulário de edição
    public function edit($id)
    {
        $membro = Membro::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('membros.edit', compact('membro'));
    }

    // Atualizar membro
    public function update(Request $request, $id)
    {
        $membro = Membro::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

       $request->validate([
        'nome' => 'required|string|max:100',
        'data_nascimento' => 'required|date',
        'sexo' => 'required|in:Masculino,Feminino',
        'telefone' => 'required|string|size:11',
        'batismo' => 'required|in:Sim,Nao',
        'funcao' => 'nullable|string|max:100',
    ], [
        'nome.required' => 'O nome é obrigatório.',
        'nome.max' => 'O nome não pode ter mais de 100 caracteres.',
        'data_nascimento.required' => 'A data de nascimento é obrigatória.',
        'data_nascimento.date' => 'A data de nascimento precisa ser uma data válida.',
        'sexo.required' => 'O sexo é obrigatório.',
        'sexo.in' => 'O sexo precisa ser Masculino ou Feminino.',
        'telefone.required' => 'O telefone é obrigatório.',
        'telefone.size' => 'O telefone deve ter exatamente 11 números.',
        'batismo.required' => 'O campo batismo é obrigatório.',
        'batismo.in' => 'O batismo precisa ser Sim ou Nao.',
        'funcao.max' => 'A função não pode ter mais de 100 caracteres.',
    ]);

        $membro->update($request->all());

        return redirect()->route('membros.index')->with('success', 'Membro atualizado com sucesso!');
    }

    // Excluir membro
    public function destroy($id)
    {
        $membro = Membro::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $membro->delete();

        return redirect()->route('membros.index')->with('success', 'Membro excluído com sucesso!');
    }

    public function gerarPDF()
{
   
    $userId = Auth::id();
    $membros = Membro::where('user_id', $userId)->get();
    $pdf = PDF::loadView('membros.pdf', compact('membros'));

    return $pdf->download('membros.pdf'); // ou use ->stream() para abrir no navegador
}

public function formPesquisa()
{
    return view('membros.pesquisa');
}



public function resultadoPesquisa(Request $request)
{
    // validações
    $request->validate([
        'nome' => 'nullable|string|max:100',
        'sexo' => 'nullable|in:Masculino,Feminino',
        'batismo' => 'nullable|in:Sim,Nao',
        'funcao' => 'nullable|string|max:100',
        'telefone' => 'nullable|digits:11',
        'idade_min' => 'nullable|integer|min:0',
        'idade_max' => 'nullable|integer|min:0',
        'data_inicio' => 'nullable|date',
        'data_fim' => 'nullable|date',
    ]);

    $query = Membro::query()->where('user_id', Auth::id());

    // filtros simples
    if ($request->filled('nome')) {
        $query->where('nome', 'like', '%' . $request->nome . '%');
    }
    if ($request->filled('sexo')) {
        $query->where('sexo', $request->sexo);
    }
    if ($request->filled('batismo')) {
        $query->where('batismo', $request->batismo);
    }
    if ($request->filled('funcao')) {
        $query->where('funcao', 'like', '%' . $request->funcao . '%');
    }
    if ($request->filled('telefone')) {
        $query->where('telefone', 'like', '%' . $request->telefone . '%');
    }

    // filtro por data de nascimento
    if ($request->filled('data_inicio')) {
        $query->whereDate('data_nascimento', '>=', $request->data_inicio);
    }
    if ($request->filled('data_fim')) {
        $query->whereDate('data_nascimento', '<=', $request->data_fim);
    }

    // filtro por idade
    $idadeMin = $request->filled('idade_min') ? (int) $request->idade_min : null;
    $idadeMax = $request->filled('idade_max') ? (int) $request->idade_max : null;

    if (!is_null($idadeMin) && !is_null($idadeMax) && $idadeMin > $idadeMax) {
        [$idadeMin, $idadeMax] = [$idadeMax, $idadeMin];
    }

    if (!is_null($idadeMin)) {
        $dataMax = Carbon::now()->subYears($idadeMin)->endOfDay();
        $query->whereDate('data_nascimento', '<=', $dataMax);
    }

    if (!is_null($idadeMax)) {
        $dataMin = Carbon::now()->subYears($idadeMax)->startOfDay();
        $query->whereDate('data_nascimento', '>=', $dataMin);
    }

    $membros = $query->get();

    return view('membros.resultados', compact('membros'));
}


public function gerarPDFPesquisa(Request $request)
{
    $query = Membro::query();
    $query->where('user_id', Auth::id());

    // filtros idênticos ao método resultadoPesquisa
    if ($request->filled('nome')) {
        $query->where('nome', 'like', '%' . $request->nome . '%');
    }
    if ($request->filled('sexo')) {
        $query->where('sexo', $request->sexo);
    }
    if ($request->filled('batismo')) {
        $query->where('batismo', $request->batismo);
    }
    if ($request->filled('funcao')) {
        $query->where('funcao', 'like', '%' . $request->funcao . '%');
    }
    if ($request->filled('telefone')) {
        $query->where('telefone', 'like', '%' . $request->telefone . '%');
    }

    if ($request->filled('data_inicio')) {
        $query->whereDate('data_nascimento', '>=', $request->data_inicio);
    }
    if ($request->filled('data_fim')) {
        $query->whereDate('data_nascimento', '<=', $request->data_fim);
    }

    // filtro por idade
    $idadeMin = $request->filled('idade_min') ? (int)$request->idade_min : null;
    $idadeMax = $request->filled('idade_max') ? (int)$request->idade_max : null;

    if (!is_null($idadeMin) && !is_null($idadeMax) && $idadeMin > $idadeMax) {
        [$idadeMin, $idadeMax] = [$idadeMax, $idadeMin];
    }

    if (!is_null($idadeMin)) {
        $dataMax = Carbon::now()->subYears($idadeMin)->endOfDay();
        $query->whereDate('data_nascimento', '<=', $dataMax);
    }

    if (!is_null($idadeMax)) {
        $dataMin = Carbon::now()->subYears($idadeMax)->startOfDay();
        $query->whereDate('data_nascimento', '>=', $dataMin);
    }

    $membros = $query->get();

    // carrega a view do PDF (vamos criar já)
    $pdf = Pdf::loadView('membros.pdf_pesquisa', compact('membros'));

    return $pdf->download('relatorio_pesquisa_membros.pdf');
}



}
