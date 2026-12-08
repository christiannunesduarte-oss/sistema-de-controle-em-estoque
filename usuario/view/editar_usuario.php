
<?php

$banco = abrirBanco();

$sql = "SELECT * FROM perfil ORDER BY nome";
$resultado = $banco->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Editar Usuário</h1>

    <form method="POST" action="index_usuario.php">

        <input type="hidden" name="acao" value="alterar">

        <input type="hidden" name="idusuario"
        value="<?php echo $usuario["idusuario"]; ?>">

        Nome:
        <input type="text" name="nome"
        value="<?php echo $usuario["nome"]; ?>" required>
        <br><br>

        CPF:
        <input type="text" name="CPF"
        value="<?php echo $usuario["CPF"]; ?>" required>
        <br><br>

        Matrícula:
        <input type="text" name="matricula"
        value="<?php echo $usuario["matricula"]; ?>" required>
        <br><br>

        E-mail:
        <input type="email" name="email"
        value="<?php echo $usuario["email"]; ?>" required>
        <br><br>

        Celular:
        <input type="text" name="celular"
        value="<?php echo $usuario["celular"]; ?>" required>
        <br><br>

        Login:
        <input type="text" name="login"
        value="<?php echo $usuario["login"]; ?>" required>
        <br><br>

        Nova senha:
        <input type="password" name="senha"
        minlength="8" placeholder="Deixe vazio para manter a senha atual">
        <br><br>

        Perfil:
        <select name="idperfil" required>

            <?php while ($perfil = $resultado->fetch_assoc()) { ?>

                <option value="<?php echo $perfil['idperfil']; ?>"
                    <?php if ($usuario['idperfil'] == $perfil['idperfil']) echo "selected"; ?>>

                    <?php echo $perfil['nome']; ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <input type="submit" value="Salvar alterações">

    </form>

    <br>

    <a href="index_usuario.php">Voltar</a>

</body>
</html>

<?php
$banco->close();
?>
