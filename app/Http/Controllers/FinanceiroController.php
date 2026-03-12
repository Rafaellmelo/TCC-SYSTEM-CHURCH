<?php

namespace App\Http\Controllers;

use App\Models\Financeiro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
class FinanceiroController extends Controller
{
    // Lista todos os registros financeiros
    public function index()
    {
        $registros = Financeiro::where('user_id', Auth::id())->get();
        return view('financeiro.index', compact('registros'));
    }

    // Mostra o formulário de criação
    public function create()
    {
        return view('financeiro.create');
    }

    // Salva o registro no banco
    public function store(Request $request)
{
    $validated = $request->validate([
        'ano' => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
        'mes' => ['required', 'string'],

        'dizimo' => ['nullable', 'numeric', 'min:0'],
        'oferta' => ['nullable', 'numeric', 'min:0'],
        'agua' => ['nullable', 'numeric', 'min:0'],
        'luz' => ['nullable', 'numeric', 'min:0'],
        'internet' => ['nullable', 'numeric', 'min:0'],
        'outras_despesas' => ['nullable', 'numeric', 'min:0'],
        'outros_ganhos' => ['nullable', 'numeric', 'min:0'],
        'eventos_lucro' => ['nullable', 'numeric', 'min:0'],
        'eventos_gastos' => ['nullable', 'numeric', 'min:0'],
    ], [
        'ano.required' => 'O ano é obrigatório.',
        'ano.integer' => 'O ano deve ser um número inteiro.',
        'ano.min' => 'O ano não pode ser menor que 2000.',
        'ano.max' => 'O ano não pode ser maior que o ano atual.',

        'mes.required' => 'O mês é obrigatório.',

        'numeric' => 'O campo deve conter um valor numérico.',
        'min' => 'O valor não pode ser negativo.'
    ]);

    $validated['user_id'] = Auth::id();

    Financeiro::create($validated);

    return redirect()
        ->route('financeiro.index')
        ->with('success', 'Registro adicionado com sucesso!');
}


    // Mostra o formulário de edição
    public function edit($id)
    {
        $registro = Financeiro::findOrFail($id);
        return view('financeiro.edit', compact('registro'));
    }

    // Atualiza o registro
    public function update(Request $request, $id)
{
    $registro = Financeiro::findOrFail($id);

    $validated = $request->validate([
        'ano' => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
        'mes' => ['required', 'string'],

        'dizimo' => ['nullable', 'numeric', 'min:0'],
        'oferta' => ['nullable', 'numeric', 'min:0'],
        'agua' => ['nullable', 'numeric', 'min:0'],
        'luz' => ['nullable', 'numeric', 'min:0'],
        'internet' => ['nullable', 'numeric', 'min:0'],
        'outras_despesas' => ['nullable', 'numeric', 'min:0'],
        'outros_ganhos' => ['nullable', 'numeric', 'min:0'],
        'eventos_lucro' => ['nullable', 'numeric', 'min:0'],
        'eventos_gastos' => ['nullable', 'numeric', 'min:0'],
    ], [
        'ano.required' => 'O ano é obrigatório.',
        'ano.integer' => 'O ano deve ser um número inteiro.',
        'ano.min' => 'O ano não pode ser menor que 2000.',
        'ano.max' => 'O ano não pode ser maior que o ano atual.',

        'mes.required' => 'O mês é obrigatório.',

        'numeric' => 'O campo deve conter um valor numérico.',
        'min' => 'O valor não pode ser negativo.'
    ]);

    $registro->update($validated);

    return redirect()
        ->route('financeiro.index')
        ->with('success', 'Registro atualizado com sucesso!');
}


    // Exclui um registro
    public function destroy($id)
    {
        $registro = Financeiro::findOrFail($id);
        $registro->delete();

        return redirect()->route('financeiro.index')->with('success', 'Registro excluído com sucesso!');
    }

    public function show($id)
{
    $registro = Financeiro::findOrFail($id);
    return view('financeiro.show', compact('registro'));
}

public function gerarPDFGeral()
{
    $registros = Financeiro::where('user_id', Auth::id())->get();
    $pdf = Pdf::loadView('financeiro.pdf_geral', compact('registros'));
    return $pdf->download('relatorio_financeiro_geral.pdf');
}

public function gerarPDFDetalhes($id)
{
    $registro = Financeiro::findOrFail($id);
    $pdf = Pdf::loadView('financeiro.pdf_detalhes', compact('registro'));
    return $pdf->download('detalhes_financeiro.pdf');
}

// Mostra o formulário de pesquisa
public function formPesquisa()
{
    return view('financeiro.pesquisa');
}

// Mostra os resultados filtrados
public function resultadoPesquisa(Request $request)
{
    $query = Financeiro::where('user_id', Auth::id());

    // Regras de validação
    $request->validate([
        'ano' => 'nullable|integer|min:1900|max:2100',
        'mes' => 'nullable|string|in:Janeiro,Fevereiro,Março,Abril,Maio,Junho,Julho,Agosto,Setembro,Outubro,Novembro,Dezembro',

        // Campos numéricos normais (nunca negativos)
        'dizimo_min' => 'nullable|numeric|min:0',
        'dizimo_max' => 'nullable|numeric|min:0',
        'oferta_min' => 'nullable|numeric|min:0',
        'oferta_max' => 'nullable|numeric|min:0',
        'agua_min' => 'nullable|numeric|min:0',
        'agua_max' => 'nullable|numeric|min:0',
        'luz_min' => 'nullable|numeric|min:0',
        'luz_max' => 'nullable|numeric|min:0',
        'internet_min' => 'nullable|numeric|min:0',
        'internet_max' => 'nullable|numeric|min:0',
        'outras_despesas_min' => 'nullable|numeric|min:0',
        'outras_despesas_max' => 'nullable|numeric|min:0',
        'outros_ganhos_min' => 'nullable|numeric|min:0',
        'outros_ganhos_max' => 'nullable|numeric|min:0',
        'eventos_lucro_min' => 'nullable|numeric|min:0',
        'eventos_lucro_max' => 'nullable|numeric|min:0',
        'eventos_gastos_min' => 'nullable|numeric|min:0',
        'eventos_gastos_max' => 'nullable|numeric|min:0',
    ], [
        'ano.integer' => 'O ano deve ser um número inteiro.',
        'ano.min' => 'O ano não pode ser menor que 1900.',
        'ano.max' => 'O ano não pode ser maior que 2100.',
        'mes.in' => 'Selecione um mês válido.',
        'numeric' => 'O campo deve conter um valor numérico.',
        'min' => 'O valor não pode ser negativo.',
    ]);

    // Filtro ano
    if ($request->filled('ano')) {
        $query->where('ano', $request->ano);
    }

    // Filtro mês
    if ($request->filled('mes')) {
        $query->where('mes', $request->mes);
    }

    // Lista dos campos numéricos
    $campos = [
        'dizimo', 'oferta', 'agua', 'luz', 'internet',
        'outras_despesas', 'outros_ganhos', 'eventos_lucro', 'eventos_gastos'
    ];

    // Aplicação dos filtros min/max
    foreach ($campos as $campo) {
        if ($request->filled("{$campo}_min")) {
            $query->where($campo, '>=', $request->input("{$campo}_min"));
        }
        if ($request->filled("{$campo}_max")) {
            $query->where($campo, '<=', $request->input("{$campo}_max"));
        }
    }

    $registros = $query->get();

    return view('financeiro.resultados', compact('registros'));
}




public function gerarPDFPesquisa(Request $request)
{
    $query = Financeiro::where('user_id', Auth::id());

    if ($request->filled('ano')) {
        $query->where('ano', $request->ano);
    }

    if ($request->filled('mes')) {
        $query->where('mes', $request->mes);
    }

    // Aqui você pode adicionar outros filtros conforme sua tela tiver (ex: por tipo de despesa, etc.)

    $registros = $query->get();

    if ($registros->isEmpty()) {
        return redirect()->back()->with('error', 'Nenhum dado encontrado para gerar o relatório.');
    }

    $pdf = Pdf::loadView('financeiro.pdf_pesquisa', compact('registros'));
    return $pdf->download('relatorio_financeiro_pesquisa.pdf');
}

}
