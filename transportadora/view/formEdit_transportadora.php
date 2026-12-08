
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

if (!verificarPermissao("transportadora", "editar")) {
    die("Acesso negado! Você não pode editar transportadoras.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Transportadora</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Editar Transportadora</h1>

    <form action="index_transportadora.php" method="POST">

        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idTransportadora"
        value="<?php echo $transportadora['idTransportadora']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($transportadora['Nome']); ?>" required><br><br>

        <label>CNPJ:</label><br>
        <input type="text" name="cnpj" value="<?php echo htmlspecialchars($transportadora['CNPJ']); ?>" required><br><br>

        <label>Inscrição Estadual (IE):</label><br>
        <input type="text" name="ie" value="<?php echo htmlspecialchars($transportadora['IE']); ?>" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" value="<?php echo htmlspecialchars($transportadora['Endereco']); ?>" required><br><br>

        <label>Cidade:</label><br>
        <input type="text" name="cidade" value="<?php echo htmlspecialchars($transportadora['Cidade']); ?>" required><br><br>

        <label>Estado (UF):</label><br>
        <input type="text" name="estado" maxlength="2" value="<?php echo htmlspecialchars($transportadora['Estado']); ?>" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($transportadora['Email']); ?>" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" value="<?php echo htmlspecialchars($transportadora['Telefone']); ?>" required><br><br>

        <input type="submit" value="Salvar Alterações">

    </form>

    <br>

    <a href="index_transportadora.php">Voltar</a>

</body>
</html>
