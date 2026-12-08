
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");

if (!verificarPermissao("produtos", "editar")) {
    die("Acesso negado! Você não pode editar produtos.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Editar Produto</h1>

    <form action="index_produtos.php" method="POST">
        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idProduto" value="<?php echo $produto['idproduto']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
        <br><br>

        <label>Descricao:</label><br>
        <input type="text" name="descricao" value="<?php echo htmlspecialchars($produto['descricao']); ?>" required>
        <br><br>

        <label>Quantidade:</label><br>
        <input type="number" name="qtde" value="<?php echo $produto['qtde']; ?>" required>
        <br><br>

        <label>Quantidade minima:</label><br>
        <input type="number" name="qtde_minima" value="<?php echo $produto['qtde_minima']; ?>" required>
        <br><br>

        <label>Quantidade maxima:</label><br>
        <input type="number" name="qtde_maxima" value="<?php echo $produto['qtde_maxima']; ?>" required>
        <br><br>

        <label>Data de cadastro:</label><br>
        <input type="date" name="data_cadastro" value="<?php echo $produto['data_cadastro']; ?>" required>
        <br><br>

        <input type="submit" value="Salvar Alterações">
    </form>

    <br>
    <a href="index_produtos.php">Voltar</a>

</body>
</html>
