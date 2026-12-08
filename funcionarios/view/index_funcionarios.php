
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Funcionários</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Lista de Funcionários</h1>

    <form action="index_funcionarios.php" method="GET">

        <input type="text" name="busca"
        placeholder="Pesquisar por ID ou nome"
        value="<?php if (isset($_GET['busca'])) echo htmlspecialchars($_GET['busca']); ?>">

        <input type="submit" value="Pesquisar">

        <a href="index_funcionarios.php">Limpar pesquisa</a>

    </form>

    <br>

    <?php if (verificarPermissao("funcionarios", "cadastrar")) { ?>
        <a href="view/formCad_funcionarios.php">Cadastrar Funcionário</a>
    <?php } ?>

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
                    <td><?php echo htmlspecialchars($funcionario['nome']); ?></td>
                    <td><?php echo htmlspecialchars($funcionario['celular']); ?></td>
                    <td><?php echo htmlspecialchars($funcionario['RG']); ?></td>
                    <td><?php echo htmlspecialchars($funcionario['email']); ?></td>
                    <td><?php echo htmlspecialchars($funcionario['CPF']); ?></td>

                    <td>

                        <?php if (verificarPermissao("funcionarios", "editar")) { ?>
                            <a class="acao" href="index_funcionarios.php?editar=<?php echo $funcionario['idfuncionario']; ?>">Editar</a>
                        <?php } ?>

                        <?php if (verificarPermissao("funcionarios", "excluir")) { ?>
                            <a class="acao excluir"
                               href="index_funcionarios.php?excluir=<?php echo $funcionario['idfuncionario']; ?>"
                               onclick="return confirm('Deseja excluir este funcionário?')">Excluir</a>
                        <?php } ?>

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
