<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Transportadora</title>
<link rel="stylesheet" href="../css/style.css"></head>

<body>

    <h1>Editar Transportadora</h1>

    <form action="index_transportadora.php" method="POST">

        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idTransportadora"
        value="<?php echo $transportadora['idTransportadora']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo $transportadora['Nome']; ?>" required><br><br>

        <label>CNPJ:</label><br>
        <input type="text" name="cnpj" value="<?php echo $transportadora['CNPJ']; ?>" required><br><br>

        <label>Inscrição Estadual (IE):</label><br>
        <input type="text" name="ie" value="<?php echo $transportadora['IE']; ?>" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" value="<?php echo $transportadora['Endereco']; ?>" required><br><br>

        <label>Cidade:</label><br>
        <input type="text" name="cidade" value="<?php echo $transportadora['Cidade']; ?>" required><br><br>

        <label>Estado (UF):</label><br>
        <input type="text" name="estado" maxlength="2" value="<?php echo $transportadora['Estado']; ?>" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="<?php echo $transportadora['Email']; ?>" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" value="<?php echo $transportadora['Telefone']; ?>" required><br><br>

        <input type="submit" value="Salvar Alterações">

    </form>

    <a href="index_transportadora.php">Voltar</a>

</body>
</html>