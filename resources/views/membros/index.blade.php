@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Lista de Membros</h2>
        <a href="{{ route('membros.create') }}" class="btn btn-primary">Novo Membro</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('membros.pdf') }}" class="btn btn-primary mb-3">Gerar PDF</a>
   <a href="{{ route('membros.formPesquisa') }}" class="btn btn-info mb-3">Pesquisar Membros</a>




    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Data de Nascimento</th>
                <th>Idade</th>
                <th>Sexo</th>
                <th>Telefone</th>
                <th>Batismo</th>
                <th>Função</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($membros as $membro)
                <tr>
                    <td>{{ $membro->id }}</td>
                    <td>{{ $membro->nome }}</td>
                    <td>{{ \Carbon\Carbon::parse($membro->data_nascimento)->format('d/m/Y') }}</td>
                    <td>{{ $membro->idade }}</td>
                    <td>{{ $membro->sexo }}</td>
                    <td><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $membro->telefone) }}" target="_blank">
    <i class="bi bi-whatsapp"></i> {{ $membro->telefone }}
</a>
</td>
                    <td>{{ $membro->batismo }}</td>
                    <td>{{ $membro->funcao }}</td>
                    <td>
                        <a href="{{ route('membros.edit', $membro->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('membros.destroy', $membro->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Deseja realmente excluir este membro?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Nenhum membro cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
