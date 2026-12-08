
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

if (!verificarPermissao("transportadora", "cadastrar")) {
    die("Acesso negado! Você não pode cadastrar transportadoras.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Transportadora</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Cadastrar Transportadora</h1>

    <form action="index_transportadora.php" method="POST">

        <input type="hidden" name="acao" value="inserir">

        <label>Nome:</label><br>
        <input type="text" name="nome" maxlength="50" required><br><br>

        <label>CNPJ:</label><br>
        <input type="text" name="cnpj" maxlength="20" required><br><br>

        <label>Inscrição Estadual (IE):</label><br>
        <input type="text" name="ie" maxlength="20" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" maxlength="50" required><br><br>

        <label>Cidade:</label><br>
        <input type="text" name="cidade" maxlength="30" required><br><br>

        <label>Estado (UF):</label><br>
        <input type="text" name="estado" maxlength="2" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" maxlength="100" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" maxlength="15" required><br><br>

        <input type="submit" value="Cadastrar">

    </form>

    <br>

    <a href="index_transportadora.php">Voltar</a>

</body>
</html>
