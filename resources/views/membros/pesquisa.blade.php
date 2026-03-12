@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Pesquisar Membros</h2>

    <form action="{{ route('membros.resultadoPesquisa') }}" method="GET" class="row g-3 mt-2">

        <div class="col-md-4">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" value="{{ request('nome') }}"  pattern="[A-Za-zÀ-ÖØ-öø-ÿ\s]+" title="Apenas letras e espaços" maxlength="100">
            @error('nome')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-2">
            <label class="form-label">Sexo</label>
            <select name="sexo" class="form-select">
                <option value="">Todos</option>
                <option value="Masculino" {{ request('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="Feminino"  {{ request('sexo') == 'Feminino'  ? 'selected' : '' }}>Feminino</option>
            </select>
            @error('sexo')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-2">
            <label class="form-label">Batismo</label>
            <select name="batismo" class="form-select">
                <option value="">Todos</option>
                <option value="Sim" {{ request('batismo') == 'Sim' ? 'selected' : '' }}>Sim</option>
                <option value="Nao" {{ request('batismo') == 'Nao' ? 'selected' : '' }}>Não</option>
            </select>
            @error('batismo')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Função</label>
            <input type="text" name="funcao" class="form-control" value="{{ request('funcao') }}" pattern="[A-Za-zÀ-ÖØ-öø-ÿ\s]+" title="Apenas letras e espaços">
            @error('funcao')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label">Telefone</label>
            <input type="text" name="telefone" class="form-control" maxlength="11" value="{{ request('telefone') }}" pattern="[0-9]{11}" title="Digite apenas números, com 11 dígitos"  oninvalid="this.setCustomValidity('Digite apenas números, com  11 dígitos')" oninput="this.setCustomValidity('')">
            @error('telefone')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-2">
            <label class="form-label">Idade mínima</label>
            <input type="number" min="0" name="idade_min" class="form-control" value="{{ request('idade_min') }}">
            @error('idade_min')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-2">
            <label class="form-label">Idade máxima</label>
            <input type="number" min="0" name="idade_max" class="form-control" value="{{ request('idade_max') }}">
            @error('idade_max')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-2">
            <label class="form-label">Data nascimento (de)</label>
            <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
            @error('data_inicio')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-2">
            <label class="form-label">Data nascimento (até)</label>
            <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
            @error('data_fim')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Pesquisar</button>
            <a href="{{ route('membros.formPesquisa') }}" class="btn btn-warning" id="limpar-filtros" data-url="{{ route('membros.formPesquisa') }}">Limpar filtros</a>
            <a href="{{ route('membros.index') }}" class="btn btn-secondary">Voltar</a>
        </div>
    </form>
</div>
@endsection
