<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório Financeiro Filtrado</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Relatório Financeiro - Dados Filtrados</h2>
    <table>
        <thead>
            <tr>
                <th>Ano</th>
                <th>Mês</th>
                <th>Dízimo</th>
                <th>Oferta</th>
                <th>Água</th>
                <th>Luz</th>
                <th>Internet</th>
                <th>Outras Despesas</th>
                <th>Outros Ganhos</th>
                <th>Lucro Eventos</th>
                <th>Gastos Eventos</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registros as $r)
                <tr>
                    <td>{{ $r->ano }}</td>
                    <td>{{ $r->mes }}</td>
                    <td>R$ {{ number_format($r->dizimo, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->oferta, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->agua, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->luz, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->internet, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->outras_despesas, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->outros_ganhos, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->eventos_lucro, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->eventos_gastos, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($r->getSaldo(), 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
