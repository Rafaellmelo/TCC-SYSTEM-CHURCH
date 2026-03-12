@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Detalhes do Registro Financeiro</h2>
    <a href="{{ route('financeiro.pdfDetalhes', $registro->id_registro) }}" class="btn btn-danger mt-3">Gerar PDF</a>


    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Ano:</strong> {{ $registro->ano }}</p>
            <p><strong>Mês:</strong> {{ $registro->mes }}</p>
            <hr>
            <p><strong>Dízimo:</strong> R$ {{ number_format($registro->dizimo, 2, ',', '.') }}</p>
            <p><strong>Oferta:</strong> R$ {{ number_format($registro->oferta, 2, ',', '.') }}</p>
            <p><strong>Outros Ganhos:</strong> R$ {{ number_format($registro->outros_ganhos, 2, ',', '.') }}</p>
            <p><strong>Eventos (Lucro):</strong> R$ {{ number_format($registro->eventos_lucro, 2, ',', '.') }}</p>
            <hr>
            <p><strong>Água:</strong> R$ {{ number_format($registro->agua, 2, ',', '.') }}</p>
            <p><strong>Luz:</strong> R$ {{ number_format($registro->luz, 2, ',', '.') }}</p>
            <p><strong>Internet:</strong> R$ {{ number_format($registro->internet, 2, ',', '.') }}</p>
            <p><strong>Eventos (Gastos):</strong> R$ {{ number_format($registro->eventos_gastos, 2, ',', '.') }}</p>
            <p><strong>Outras Despesas:</strong> R$ {{ number_format($registro->outras_despesas, 2, ',', '.') }}</p>
            <p><strong>Saldo:</strong> R$ {{ number_format($registro->getSaldo(), 2, ',', '.') }}</p>
        </div>
    </div>

    <a href="{{ route('financeiro.index') }}" class="btn btn-secondary mt-3">Voltar</a>
</div>
@endsection
