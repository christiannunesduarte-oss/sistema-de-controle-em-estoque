<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuário</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>

    <h1>Editar Usuário</h1>

    <form method="POST" action="index_usuario.php">

        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idusuario"
        value="<?php echo $usuario["idusuario"]; ?>">

        Nome:
        <input type="text" name="nome"
        value="<?php echo $usuario["nome"]; ?>">
        <br><br>

        CPF:
        <input type="text" name="CPF"
        value="<?php echo $usuario["CPF"]; ?>">
        <br><br>

        Matrícula:
        <input type="text" name="matricula"
        value="<?php echo $usuario["matricula"]; ?>">
        <br><br>

        E-mail:
        <input type="email" name="email"
        value="<?php echo $usuario["email"]; ?>">
        <br><br>

        Celular:
        <input type="text" name="celular"
        value="<?php echo $usuario["celular"]; ?>">
        <br><br>

        Login:
        <input type="text" name="login"
        value="<?php echo $usuario["login"]; ?>">
        <br><br>

        Senha:
        <input type="text" name="senha"
        value="<?php echo $usuario["senha"]; ?>">
        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <br>

    <a href="index_usuario.php">Voltar</a>

</body>
</html>