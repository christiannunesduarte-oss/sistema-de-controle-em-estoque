
<!DOCTYPE html>
<html>
<head>
    <title>Editar Fornecedor</title>

    <link rel="stylesheet" href="../css/style.css"></head>

<body>

    <h1>Editar Fornecedor</h1>

    <form action="index_fornecedores.php" method="POST">
        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idFornecedor" value="<?php echo $fornecedor['idFornecedor']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo $fornecedor['nome']; ?>" maxlength="80" required>

        <br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="<?php echo $fornecedor['email']; ?>" maxlength="60" required>

        <br><br>

        <label>Telefone:</label><br>
        <input type="text" name="Telefone" value="<?php echo $fornecedor['Telefone']; ?>" maxlength="100" required>

        <br><br>

        <label>CNPJ:</label><br>
        <input type="text" name="CNPJ" value="<?php echo $fornecedor['CNPJ']; ?>" maxlength="20" required>

        <br><br>

        <label>Inscrição Estadual (IE):</label><br>
        <input type="text" name="IE" value="<?php echo $fornecedor['IE']; ?>" maxlength="30" required>

        <br><br>

        <label>URL:</label><br>
        <input type="text" name="URL" value="<?php echo $fornecedor['URL']; ?>" maxlength="90" required>

        <br><br>

        <input type="submit" value="Salvar Alterações">

    </form>

    <br>

<a href="index_fornecedores.php">Voltar</a>
</body>
</html>
