<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Pesquisa de Membros</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Relatório de Pesquisa de Membros</h2>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Idade</th>
                <th>Sexo</th>
                <th>Batismo</th>
                <th>Função</th>
                <th>Telefone</th>
                <th>Data de Nascimento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($membros as $membro)
                <tr>
                    <td>{{ $membro->nome }}</td>
                    <td>{{ \Carbon\Carbon::parse($membro->data_nascimento)->age }}</td>
                    <td>{{ $membro->sexo }}</td>
                    <td>{{ $membro->batismo }}</td>
                    <td>{{ $membro->funcao }}</td>
                    <td>{{ $membro->telefone }}</td>
                    <td>{{ \Carbon\Carbon::parse($membro->data_nascimento)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
