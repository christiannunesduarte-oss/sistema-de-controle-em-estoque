
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

if (!verificarPermissao("funcionarios", "cadastrar")) {
    die("Acesso negado! Você não pode cadastrar funcionários.");
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Funcionário</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <h1>Cadastro de Funcionários</h1>

    <form action="../index_funcionarios.php" method="POST">

        <input type="hidden" name="acao" value="inserir">

        <label>Nome:</label><br>
        <input type="text" name="nome" maxlength="50" required>

        <br><br>

        <label>Celular:</label><br>
        <input type="text" name="celular" maxlength="15" required>

        <br><br>

        <label>RG:</label><br>
        <input type="text" name="RG" maxlength="15" required>

        <br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" maxlength="100" required>

        <br><br>

        <label>CPF:</label><br>
        <input type="text" name="CPF" maxlength="15" required>

        <br><br>

        <input type="submit" value="Cadastrar Funcionário">

    </form>

    <br>

    <a href="../index_funcionarios.php">Voltar</a>

</body>
</html>
