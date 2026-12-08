
<?php

$banco = abrirBanco();

$sql = "SELECT * FROM perfil ORDER BY nome";
$resultado = $banco->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
    <link rel="stylesheet" href="../css/style.css"></head>
<body>

    <h1>Cadastrar Usuário</h1>

    <form method="POST" action="index_usuario.php">

        <input type="hidden" name="acao" value="inserir">

        Nome:
        <input type="text" name="nome" required>
        <br><br>

        CPF:
        <input type="text" name="CPF" required>
        <br><br>

        Matrícula:
        <input type="text" name="matricula" required>
        <br><br>

        E-mail:
        <input type="email" name="email" required>
        <br><br>

        Celular:
        <input type="text" name="celular" required>
        <br><br>

        Login:
        <input type="text" name="login" required>
        <br><br>

        Senha:
        <input type="password" name="senha" minlength="8" required>
        <br><br>

        Perfil:
        <select name="idperfil" required>
            <option value="">Selecione um perfil</option>

            <?php while ($perfil = $resultado->fetch_assoc()) { ?>
                <option value="<?php echo $perfil['idperfil']; ?>">
                    <?php echo $perfil['nome']; ?>
                </option>
            <?php } ?>

        </select>

        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

    <br>

    <a href="index_usuario.php">Voltar</a>

</body>
</html>

<?php
$banco->close();
?>
