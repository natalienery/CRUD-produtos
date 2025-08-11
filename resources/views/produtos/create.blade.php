<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Produto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 8px; }
        button { background:rgba(76, 147, 175, 0.56); color: white; padding: 10px 15px; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Cadastrar Novo Produto</h1>

    <form action="/produtos" method="POST">
    @csrf

    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px;">Nome*:</label>
        <input type="text" name="nome" required style="width: 100%; padding: 8px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px;">Preço (R$)*:</label>
        <input type="number" step="0.01" name="preco" required style="width: 100%; padding: 8px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px;">Descrição:</label>
        <textarea name="descricao" rows="3" style="width: 100%; padding: 8px;"></textarea>
    </div>

    <button type="submit" style="background: #4CAF50; color: white; padding: 10px 15px; border: none; cursor: pointer;">
        Salvar
    </button>
</form>

    <a href="/produtos" style="display: inline-block; margin-top: 20px;">← Voltar</a>
</body>
</html>