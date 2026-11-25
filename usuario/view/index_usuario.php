
<!DOCTYPE html>
<html>
<head>
    <title>Usuários</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Usuários cadastrados</h1>

    <a href="view/formulario_usuario.php">Cadastrar novo usuário</a>

    <br><br>

    <form method="POST" action="index_usuario.php">

        <input type="text" name="pesquisa" placeholder="Pesquisar usuário">

        <input type="submit" name="pesquisar" value="Pesquisar">

    </form>

    <br>

    <table class="tabela-usuarios">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Matrícula</th>
            <th>E-mail</th>
            <th>Celular</th>
            <th>Login</th>
            <th>Senha</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($grupo as $usuario) { ?>

        <tr>
            <td><?php echo $usuario["idusuario"]; ?></td>
            <td><?php echo $usuario["nome"]; ?></td>
            <td><?php echo $usuario["CPF"]; ?></td>
            <td><?php echo $usuario["matricula"]; ?></td>
            <td><?php echo $usuario["email"]; ?></td>
            <td><?php echo $usuario["celular"]; ?></td>
            <td><?php echo $usuario["login"]; ?></td>
            <td><?php echo $usuario["senha"]; ?></td>

            <td>

                <form method="POST" action="index_usuario.php" class="form-acao">
                    <input type="hidden" name="acao" value="editar">
                    <input type="hidden" name="id" value="<?php echo $usuario["idusuario"]; ?>">
                    <input type="submit" value="Editar">
                </form>

                <form method="POST" action="index_usuario.php" class="form-acao">
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="id" value="<?php echo $usuario["idusuario"]; ?>">
                    <input type="submit" value="Excluir">
                </form>

            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>
