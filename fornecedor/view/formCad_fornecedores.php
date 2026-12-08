
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

if (!verificarPermissao("fornecedor", "cadastrar")) {
    die("Acesso negado! Você não pode cadastrar fornecedores.");
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Fornecedor</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <h1>Cadastro de Fornecedores</h1>

    <form action="/projeto_16_11_Estoque/fornecedor/index_fornecedores.php" method="POST">
        <input type="hidden" name="acao" value="inserir">

        <label>Nome do fornecedor:</label><br>
        <input type="text" name="nome" maxlength="80" required>

        <br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" maxlength="60" required>

        <br><br>

        <label>Telefone:</label><br>
        <input type="text" name="Telefone" maxlength="100" required>

        <br><br>

        <label>CNPJ:</label><br>
        <input type="text" name="CNPJ" maxlength="20" required>

        <br><br>

        <label>Inscricao Estadual (IE):</label><br>
        <input type="text" name="IE" maxlength="30" required>

        <br><br>

        <label>URL:</label><br>
        <input type="text" name="URL" maxlength="90" required>

        <br><br>

        <input type="submit" value="Cadastrar Fornecedor">

    </form>

    <br>

    <a href="/projeto_16_11_Estoque/fornecedor/index_fornecedores.php">Voltar</a>
</body>
</html>
