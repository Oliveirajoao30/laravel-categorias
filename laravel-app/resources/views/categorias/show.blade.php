<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes da Categoria</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
        }
        .card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .info-group {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .info-group:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .value {
            font-size: 18px;
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 5px 10px 0;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-warning {
            background-color: #ffc107;
            color: black;
        }
    </style>
</head>
<body>
    <h1>👁️ Detalhes da Categoria</h1>

    <div class="card">
        <div class="info-group">
            <div class="label">ID</div>
            <div class="value">{{ $categoria->id }}</div>
        </div>

        <div class="info-group">
            <div class="label">Nome</div>
            <div class="value">{{ $categoria->nome }}</div>
        </div>

        <div class="info-group">
            <div class="label">Descrição</div>
            <div class="value">{{ $categoria->descricao ?? 'Sem descrição' }}</div>
        </div>

        <div class="info-group">
            <div class="label">Data de Criação</div>
            <div class="value">{{ $categoria->created_at->format('d/m/Y H:i:s') }}</div>
        </div>

        <div class="info-group">
            <div class="label">Última Atualização</div>
            <div class="value">{{ $categoria->updated_at->format('d/m/Y H:i:s') }}</div>
        </div>

        <a href="{{ route('categorias.index') }}" class="btn btn-primary">⬅️ Voltar</a>
        <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-warning">✏️ Editar</a>
    </div>
</body>
</html>