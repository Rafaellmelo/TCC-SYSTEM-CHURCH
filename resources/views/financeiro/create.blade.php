@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Adicionar Registro Financeiro</h2>

    <form action="{{ route('financeiro.store') }}" method="POST" class="mt-3">
        @csrf

        {{-- Ano e Mês --}}
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="ano" class="form-label">Ano</label>
                <input type="number" name="ano" id="ano"
                    class="form-control @error('ano') is-invalid @enderror"
                    value="{{ old('ano') }}" required>

                @error('ano')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label for="mes" class="form-label">Mês</label>
                <select name="mes" id="mes"
                    class="form-select @error('mes') is-invalid @enderror" required>
                    <option value="">Selecione...</option>
                    @foreach(['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'] as $mes)
                        <option value="{{ $mes }}" {{ old('mes') == $mes ? 'selected' : '' }}>
                            {{ $mes }}
                        </option>
                    @endforeach
                </select>

                @error('mes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Entradas --}}
        <h5 class="mt-4">Entradas</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Dízimo</label>
                <input type="number" step="0.01" name="dizimo"
                    class="form-control @error('dizimo') is-invalid @enderror"
                    value="{{ old('dizimo', 0) }}">

                @error('dizimo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Oferta</label>
                <input type="number" step="0.01" name="oferta"
                    class="form-control @error('oferta') is-invalid @enderror"
                    value="{{ old('oferta', 0) }}">

                @error('oferta')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Outros Ganhos</label>
                <input type="number" step="0.01" name="outros_ganhos"
                    class="form-control @error('outros_ganhos') is-invalid @enderror"
                    value="{{ old('outros_ganhos', 0) }}">

                @error('outros_ganhos')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Eventos --}}
        <h5 class="mt-4">Eventos</h5>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Lucro</label>
                <input type="number" step="0.01" name="eventos_lucro"
                    class="form-control @error('eventos_lucro') is-invalid @enderror"
                    value="{{ old('eventos_lucro', 0) }}">

                @error('eventos_lucro')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Gastos</label>
                <input type="number" step="0.01" name="eventos_gastos"
                    class="form-control @error('eventos_gastos') is-invalid @enderror"
                    value="{{ old('eventos_gastos', 0) }}">

                @error('eventos_gastos')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Despesas Fixas --}}
        <h5 class="mt-4">Despesas Fixas</h5>
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Água</label>
                <input type="number" step="0.01" name="agua"
                    class="form-control @error('agua') is-invalid @enderror"
                    value="{{ old('agua', 0) }}">

                @error('agua')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Luz</label>
                <input type="number" step="0.01" name="luz"
                    class="form-control @error('luz') is-invalid @enderror"
                    value="{{ old('luz', 0) }}">

                @error('luz')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Internet</label>
                <input type="number" step="0.01" name="internet"
                    class="form-control @error('internet') is-invalid @enderror"
                    value="{{ old('internet', 0) }}">

                @error('internet')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">Outras Despesas</label>
                <input type="number" step="0.01" name="outras_despesas"
                    class="form-control @error('outras_despesas') is-invalid @enderror"
                    value="{{ old('outras_despesas', 0) }}">

                @error('outras_despesas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-success mt-3">Salvar</button>
        <a href="{{ route('financeiro.index') }}" class="btn btn-secondary mt-3">Voltar</a>
    </form>
</div>
@endsection
