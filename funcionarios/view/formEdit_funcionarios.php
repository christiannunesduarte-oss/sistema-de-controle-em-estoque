
<!DOCTYPE html>
<html>
<head>
    <title>Editar Funcionário</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Editar Funcionário</h1>

    <form action="index_funcionarios.php" method="POST">

        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idfuncionario" value="<?php echo $funcionario['idfuncionario']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo $funcionario['nome']; ?>" maxlength="50" required>

        <br><br>

        <label>Celular:</label><br>
        <input type="text" name="celular" value="<?php echo $funcionario['celular']; ?>" maxlength="15" required>

        <br><br>

        <label>RG:</label><br>
        <input type="text" name="RG" value="<?php echo $funcionario['RG']; ?>" maxlength="15" required>

        <br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="<?php echo $funcionario['email']; ?>" maxlength="100" required>

        <br><br>

        <label>CPF:</label><br>
        <input type="text" name="CPF" value="<?php echo $funcionario['CPF']; ?>" maxlength="15" required>

        <br><br>

        <input type="submit" value="Salvar Alterações">

    </form>

    <br>

    <a href="index_funcionarios.php">Voltar</a>

</body>
</html>
