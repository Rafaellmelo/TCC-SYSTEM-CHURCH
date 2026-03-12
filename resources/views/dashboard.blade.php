@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Dashboard</h2>

    {{-- Linha dos cards de membros --}}
    <div class="row g-4">

        <div class="col-md-2 col-sm-6">
            <div class="card text-center shadow-sm border-primary">
                <div class="card-body">
                    <h6 class="card-title text-primary">Total de Membros</h6>
                    <h2>{{ $totalMembros ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card text-center shadow-sm border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">Homens</h6>
                    <h2>{{ $totalHomens ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card text-center shadow-sm border-danger">
                <div class="card-body">
                    <h6 class="card-title text-danger">Mulheres</h6>
                    <h2>{{ $totalMulheres ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-success">
                <div class="card-body">
                    <h6 class="card-title text-success">Batizados</h6>
                    <h2>{{ $totalBatizados ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card text-center shadow-sm border-warning">
                <div class="card-body">
                    <h6 class="card-title text-warning">Não Batizados</h6>
                    <h2>{{ $totalNaoBatizados ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Linha dos cards financeiros --}}
    <div class="row g-4 mt-3">

        <div class="col-md-4">
            <div class="card text-center shadow-sm border-secondary h-100">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Registros Financeiros</h5>
                    <h2>{{ $totalRegistrosFinanceiro ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card text-center shadow-sm border-warning h-100">
                <div class="card-body">
                    <h5 class="card-title text-warning">Saldo Financeiro Total</h5>
                    <h2 class="{{ ($saldo ?? 0) < 0 ? 'text-danger' : 'text-success' }}">
                        R$ {{ number_format($saldo ?? 0, 2, ',', '.') }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="{{ route('membros.index') }}" class="btn btn-outline-primary me-2">Ver Membros</a>
        <a href="{{ route('financeiro.index') }}" class="btn btn-outline-success">Ver Financeiro</a>
    </div>
</div>
@endsection
