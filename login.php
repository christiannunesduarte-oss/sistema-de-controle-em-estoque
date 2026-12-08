
<?php
session_start();

if (isset($_SESSION["idusuario"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Estoque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Login - Sistema de Estoque</h1>

    <form method="POST" action="sistema/validar_login.php">

        <label>Login:</label>
        <input type="text" name="login" required>

        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <br><br>

        <input type="submit" value="Entrar">

    </form>

</body>
</html>
