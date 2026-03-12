<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes Financeiros</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 15px; }
        p { margin: 3px 0; }
    </style>
</head>
<body>
    <h2>Detalhes do Registro Financeiro</h2>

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
</body>
</html>
