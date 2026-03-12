@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Pesquisar Registros Financeiros</h2>

    <form action="{{ route('financeiro.resultadoPesquisa') }}" method="GET" class="row g-3 mt-2">

        {{-- Ano --}}
        <div class="col-md-2">
            <label class="form-label">Ano</label>
            <input type="number" name="ano" class="form-control" min="1900" max="2100"
                   value="{{ request('ano') }}">
            @error('ano')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Mês --}}
        <div class="col-md-3">
            <label class="form-label">Mês</label>
            <select name="mes" class="form-select">
                <option value="">Todos</option>
                @php
                    $meses = [
                        'Janeiro','Fevereiro','Março','Abril','Maio','Junho',
                        'Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'
                    ];
                @endphp

                @foreach ($meses as $m)
                    <option value="{{ $m }}" {{ request('mes') == $m ? 'selected' : '' }}>
                        {{ $m }}
                    </option>
                @endforeach
            </select>
            @error('mes')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- CAMPOS NUMÉRICOS --}}
        @php
            $campos = [
                'dizimo' => 'Dízimo',
                'oferta' => 'Oferta',
                'agua' => 'Água',
                'luz' => 'Luz',
                'internet' => 'Internet',
                'outras_despesas' => 'Outras Despesas',
                'outros_ganhos' => 'Outros Ganhos',
                'eventos_lucro' => 'Lucro de Eventos',
                'eventos_gastos' => 'Gastos com Eventos'
            ];
        @endphp

        @foreach ($campos as $campo => $label)
            <div class="col-md-3">
                <label class="form-label">{{ $label }} (mínimo)</label>
                <input type="number" step="0.01" min="0"
                       name="{{ $campo }}_min"
                       class="form-control"
                       value="{{ request($campo.'_min') }}">
                @error($campo . '_min')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">{{ $label }} (máximo)</label>
                <input type="number" step="0.01" min="0"
                       name="{{ $campo }}_max"
                       class="form-control"
                       value="{{ request($campo.'_max') }}">
                @error($campo . '_max')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Pesquisar</button>
            <a href="{{ route('financeiro.formPesquisa') }}" class="btn btn-warning">Limpar filtros</a>
            <a href="{{ route('financeiro.index') }}" class="btn btn-secondary">Voltar</a>
        </div>

    </form>
</div>
@endsection
