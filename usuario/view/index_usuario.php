
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Usuários cadastrados</h1>

    <a href="index_usuario.php?cadastrar=1">Cadastrar novo usuário</a>

    <br><br>

    <form method="GET" action="index_usuario.php">

        <input type="text" name="busca"
        placeholder="Pesquisar por nome, CPF ou matrícula"
        value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>">

        <input type="submit" value="Pesquisar">

        <a href="index_usuario.php">Limpar pesquisa</a>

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
            <th>Perfil</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($grupo as $usuario) { ?>

        <tr>
            <td><?php echo $usuario["idusuario"]; ?></td>
            <td><?php echo htmlspecialchars($usuario["nome"]); ?></td>
            <td><?php echo htmlspecialchars($usuario["CPF"]); ?></td>
            <td><?php echo htmlspecialchars($usuario["matricula"]); ?></td>
            <td><?php echo htmlspecialchars($usuario["email"]); ?></td>
            <td><?php echo htmlspecialchars($usuario["celular"]); ?></td>
            <td><?php echo htmlspecialchars($usuario["login"]); ?></td>
            <td><?php echo htmlspecialchars($usuario["nomePerfil"]); ?></td>

            <td>

                <a href="index_usuario.php?editar=<?php echo $usuario['idusuario']; ?>">
                    Editar
                </a>

                <form method="POST" action="index_usuario.php" class="form-acao"
                onsubmit="return confirm('Deseja excluir este usuário?')">

                    <input type="hidden" name="acao" value="excluir">

                    <input type="hidden" name="id"
                    value="<?php echo $usuario["idusuario"]; ?>">

                    <input type="submit" value="Excluir">

                </form>

            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>
