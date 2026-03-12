@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Resultados da Pesquisa Financeira</h2>
    <a href="{{ route('financeiro.pdfPesquisa', request()->all()) }}" class="btn btn-danger">Gerar PDF</a>
    @if($registros->isEmpty())
        <p>Nenhum registro encontrado.</p>
    @else
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Ano</th>
                    <th>Mês</th>
                    <th>Dízimo</th>
                    <th>Oferta</th>
                    <th>Total Entradas</th>
                    <th>Total Saídas</th>
                    <th>Saldo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registros as $r)
                <tr>
                    <td>{{ $r->ano }}</td>
                    <td>{{ $r->mes }}</td>
                    <td>R$ {{ number_format($r->dizimo, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->oferta, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->dizimo + $r->oferta + $r->outros_ganhos + $r->eventos_lucro, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->agua + $r->luz + $r->internet + $r->outras_despesas + $r->eventos_gastos, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->getSaldo(), 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('financeiro.show', $r->id_registro) }}" class="btn btn-info btn-sm">Ver</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('financeiro.formPesquisa') }}" class="btn btn-primary mt-3">Nova Pesquisa</a>
    <a href="{{ route('financeiro.index') }}" class="btn btn-secondary mt-3">Voltar</a>
</div>
@endsection
