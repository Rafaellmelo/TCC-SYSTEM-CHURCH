@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Controle Financeiro</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3 text-end">
        <a href="{{ route('financeiro.create') }}" class="btn btn-primary">Adicionar Registro</a>
    </div>
    <a href="{{ route('financeiro.pdfGeral') }}" class="btn btn-danger mb-3">Gerar PDF Geral</a>
    <a href="{{ route('financeiro.formPesquisa') }}" class="btn btn-primary mb-3">Pesquisar Registros</a>


    @if($registros->isEmpty())
        <p>Nenhum registro encontrado.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Ano</th>
                    <th>Mês</th>
                    <th>Dízimo</th>
                    <th>Oferta</th>
                    <th>Outros Ganhos</th>
                    <th>Total Entradas</th>
                    <th>Despesas</th>
                    <th>Saldo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registros as $registro)
                <tr>
                    <td>{{ $registro->ano }}</td>
                    <td>{{ $registro->mes }}</td>
                    <td>R$ {{ number_format($registro->dizimo, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($registro->oferta, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($registro->outros_ganhos + $registro->eventos_lucro, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($registro->dizimo + $registro->oferta + $registro->outros_ganhos + $registro->eventos_lucro, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($registro->agua + $registro->luz + $registro->internet + $registro->outras_despesas + $registro->eventos_gastos, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($registro->getSaldo(), 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('financeiro.edit', $registro->id_registro) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('financeiro.destroy', $registro->id_registro) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este registro?')">Excluir</button>
                        </form>
                        <a href="{{ route('financeiro.show', $registro->id_registro) }}" class="btn btn-sm btn-info">Detalhes</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
