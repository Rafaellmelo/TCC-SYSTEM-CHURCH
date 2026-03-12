<!DOCTYPE html>
<html>
<head>
    <title>Membros</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Lista de Membros</h2>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Data de Nascimento</th>
                <th>Sexo</th>
                <th>Telefone</th>
                <th>Batismo</th>
                <th>Função</th>
            </tr>
        </thead>
        <tbody>
            @foreach($membros as $m)
            <tr>
                <td>{{ $m->nome }}</td>
                <td>{{ $m->data_nascimento }}</td>
                <td>{{ $m->sexo }}</td>
                <td>{{ $m->telefone }}</td>
                <td>{{ $m->batismo }}</td>
                <td>{{ $m->funcao }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
