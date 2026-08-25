<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sucesso!</title>
</head>
<body>

    <h2>Produto Cadastrado com Sucesso!</h2>

    
    <p><strong>Nome:</strong> {{ $produto->nome }}</p>
    <p><strong>Descrição:</strong> {{ $produto->descricao }}</p>
    <p><strong>Preço:</strong> R$ {{ $produto->preco }}</p>
    <p><strong>Quantidade:</strong> {{ $produto->quantidade }}</p>

    <br>
    <a href="/produtos/criar">Cadastrar outro produto</a>

</body>
</html>