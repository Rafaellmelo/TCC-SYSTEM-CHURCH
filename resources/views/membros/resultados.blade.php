@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2>Resultados da Pesquisa</h2>

        <!-- 🔽 Botão de Gerar PDF -->
        <form action="{{ route('membros.gerarPDFPesquisa') }}" method="GET">
            @foreach(request()->all() as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <button type="submit" class="btn btn-danger">Gerar PDF</button>
        </form>
    </div>

    @if($membros->isEmpty())
        <p class="mt-3">Nenhum membro encontrado.</p>
    @else
        <table class="table table-bordered table-striped mt-3">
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
                @foreach($membros as $membro)
                <tr>    
                    <td>{{ $membro->id }}</td>
                    <td>{{ $membro->nome }}</td>
                    <td>{{ \Carbon\Carbon::parse($membro->data_nascimento)->format('d/m/Y') }}</td>
                    <td>{{ $membro->idade }}</td>
                    <td>{{ $membro->sexo }}</td>
                    <td><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $membro->telefone) }}" target="_blank">
                        <i class="bi bi-whatsapp"></i> {{ $membro->telefone }}
                    </a></td>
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
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('membros.formPesquisa') }}" class="btn btn-primary mt-3">Nova Pesquisa</a>
    <a href="{{ route('membros.index') }}" class="btn btn-secondary mt-3">Voltar</a>
</div>
@endsection
