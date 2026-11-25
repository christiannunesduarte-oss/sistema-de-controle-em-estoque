<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Usuário</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

    <h1>Cadastrar Usuário</h1>
    <link rel="stylesheet" href="../css/style.css">

    <form method="POST" action="../index_usuario.php">

        <input type="hidden" name="acao" value="inserir">

        Nome:
        <input type="text" name="nome">
        <br><br>

        CPF:
        <input type="text" name="CPF">
        <br><br>

        Matrícula:
        <input type="text" name="matricula">
        <br><br>

        E-mail:
        <input type="email" name="email">
        <br><br>

        Celular:
        <input type="text" name="celular">
        <br><br>

        Login:
        <input type="text" name="login">
        <br><br>

        Senha:
        <input type="password" name="senha">
        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

    <br>

    <a href="../index_usuario.php">Voltar</a>

</body>
</html>