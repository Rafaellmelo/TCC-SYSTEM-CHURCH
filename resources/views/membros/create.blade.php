@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Cadastrar Novo Membro</h2>
    <form action="{{ route('membros.store') }}" method="POST" class="mt-3">
        @csrf

        <!-- Nome -->
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required maxlength="100" pattern="[A-Za-zÀ-ÖØ-öø-ÿ\s]+" title="Apenas letras e espaços">
            @if($errors->has('nome'))
                <div class="text-danger mt-1">{{ $errors->first('nome') }}</div>
            @endif
        </div>

        <!-- Data de Nascimento -->
        <div class="mb-3">
            <label class="form-label">Data de Nascimento</label>
            <input type="date" name="data_nascimento" class="form-control" value="{{ old('data_nascimento') }}" required>
            @if($errors->has('data_nascimento'))
                <div class="text-danger mt-1">{{ $errors->first('data_nascimento') }}</div>
            @endif
        </div>

        <!-- Sexo -->
        <div class="mb-3">
            <label class="form-label">Sexo</label>
            <select name="sexo" class="form-select" required>
                <option value="">Selecione...</option>
                <option value="Masculino" {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="Feminino" {{ old('sexo') == 'Feminino' ? 'selected' : '' }}>Feminino</option>
            </select>
            @if($errors->has('sexo'))
                <div class="text-danger mt-1">{{ $errors->first('sexo') }}</div>
            @endif
        </div>

        <!-- Telefone -->
        <div class="mb-3">
            <label class="form-label">Telefone</label>
            <input type="tel" name="telefone" class="form-control" value="{{ old('telefone') }}" maxlength="11" required pattern="[0-9]{11}" title="Digite apenas números, com 11 dígitos"  oninvalid="this.setCustomValidity('Digite apenas números, com  11 dígitos')" oninput="this.setCustomValidity('')">
            @if($errors->has('telefone'))
                <div class="text-danger mt-1">{{ $errors->first('telefone') }}</div>
            @endif
        </div>

        <!-- Batismo -->
        <div class="mb-3">
            <label class="form-label">Batismo</label>
            <select name="batismo" class="form-select" required>
                <option value="">Selecione...</option>
                <option value="Sim" {{ old('batismo') == 'Sim' ? 'selected' : '' }}>Sim</option>
                <option value="Nao" {{ old('batismo') == 'Nao' ? 'selected' : '' }}>Não</option>
            </select>
            @if($errors->has('batismo'))
                <div class="text-danger mt-1">{{ $errors->first('batismo') }}</div>
            @endif
        </div>

        <!-- Função -->
        <div class="mb-3">
            <label class="form-label">Função</label>
            <input type="text" name="funcao" class="form-control" value="{{ old('funcao', 'Visitante') }}" maxlength="100" required>
            @if($errors->has('funcao'))
                <div class="text-danger mt-1">{{ $errors->first('funcao') }}</div>
            @endif
        </div>

        <!-- Botões -->
        <button type="submit" class="btn btn-success">Salvar</button>
        <a href="{{ route('membros.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
</div>
@endsection
