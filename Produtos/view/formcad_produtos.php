
<?php

require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

if (!verificarPermissao("produtos", "cadastrar")) {
    die("Acesso negado! Você não pode cadastrar produtos.");
}

?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Cadastro de Produtos</h1>

    <form action="../index_produtos.php" method="POST">

        <input type="hidden" name="acao" value="inserir">

        <label>Nome do produto:</label><br>
        <input type="text" name="nome" maxlength="30" required>
        <br><br>

        <label>Descricao:</label><br>
        <input type="text" name="descricao" maxlength="100" required>
        <br><br>

        <label>Quantidade:</label><br>
        <input type="number" name="qtde" required>
        <br><br>

        <label>Quantidade minima:</label><br>
        <input type="number" name="qtde_minima" required>
        <br><br>

        <label>Quantidade maxima:</label><br>
        <input type="number" name="qtde_maxima" required>
        <br><br>

        <label>Data de cadastro:</label><br>
        <input type="date" name="data_cadastro" required>
        <br><br>

        <input type="submit" value="Cadastrar Produto">

    </form>

    <br>

    <a href="../index_produtos.php">Voltar</a>

</body>
</html>
