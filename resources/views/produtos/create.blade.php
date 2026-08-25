<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
</head>
<body>

    <h2>Cadastrar Novo Produto</h2>

    <!-- O formulário envia para a rota 'produtos.store' usando o método POST -->
    <form action="{{ route('produtos.store') }}" method="POST">
        
        <!-- OBRIGATÓRIO NO LARAVEL: Proteção contra ataques CSRF -->
        @csrf

        <div>
            <label for="nome">Nome do Produto:</label><br>
            <input type="text" id="nome" name="nome" required>
        </div>
        <br>

        <div>
            <label for="descricao">Descrição:</label><br>
            <textarea id="descricao" name="descricao"></textarea>
        </div>
        <br>

        <div>
            <label for="preco">Preço:</label><br>
            <input type="number" step="0.01" id="preco" name="preco" required>
        </div>
        <br>

        <div>
            <label for="quantidade">Quantidade:</label><br>
            <input type="number" id="quantidade" name="quantidade" value="0">
        </div>
        <br>

        <button type="submit">Salvar Produto</button>
    </form>

</body>
</html>