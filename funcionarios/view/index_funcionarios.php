
<!DOCTYPE html>
<html>
<head>
    <title>Funcionários</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Lista de Funcionários</h1>

    <form action="index_funcionarios.php" method="GET">

        <input type="text" name="busca"
        placeholder="Pesquisar por ID ou nome"
        value="<?php if (isset($_GET['busca'])) echo $_GET['busca']; ?>">

        <input type="submit" value="Pesquisar">

        <a href="index_funcionarios.php">Limpar pesquisa</a>

    </form>

    <br>

    <a href="view/formCad_funcionarios.html">Cadastrar Funcionário</a>

    <br><br>

    <table>

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Celular</th>
            <th>RG</th>
            <th>E-mail</th>
            <th>CPF</th>
            <th>Ações</th>
        </tr>

        <?php if (count($grupo) > 0) { ?>

            <?php foreach ($grupo as $funcionario) { ?>

                <tr>

                    <td><?php echo $funcionario['idfuncionario']; ?></td>
                    <td><?php echo $funcionario['nome']; ?></td>
                    <td><?php echo $funcionario['celular']; ?></td>
                    <td><?php echo $funcionario['RG']; ?></td>
                    <td><?php echo $funcionario['email']; ?></td>
                    <td><?php echo $funcionario['CPF']; ?></td>

                    <td>
                        <a class="acao" href="index_funcionarios.php?editar=<?php echo $funcionario['idfuncionario']; ?>">Editar</a>
                        |
                        <a class="acao excluir" href="index_funcionarios.php?excluir=<?php echo $funcionario['idfuncionario']; ?>">Excluir</a>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="7">Nenhum funcionário encontrado.</td>
            </tr>

        <?php } ?>

    </table>

</body>
</html>
