
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fornecedores</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Lista de Fornecedores</h1>

    <form action="index_fornecedores.php" method="GET">

        <input type="text" name="busca"
        placeholder="Pesquisar por ID ou nome"
        value="<?php if (isset($_GET['busca'])) echo htmlspecialchars($_GET['busca']); ?>">

        <input type="submit" value="Pesquisar">

        <a href="index_fornecedores.php">Limpar pesquisa</a>

    </form>

    <br>

    <?php if (verificarPermissao("fornecedor", "cadastrar")) { ?>
        <a href="view/formCad_fornecedores.php">Cadastrar Fornecedor</a>
    <?php } ?>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>CNPJ</th>
            <th>IE</th>
            <th>URL</th>
            <th>Ações</th>
        </tr>

        <?php if (count($grupo) > 0) { ?>

            <?php foreach ($grupo as $fornecedor) { ?>

                <tr>
                    <td><?php echo $fornecedor['idFornecedor']; ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['nome']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['email']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['Telefone']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['CNPJ']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['IE']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['URL']); ?></td>

                    <td>
                        <?php if (verificarPermissao("fornecedor", "editar")) { ?>
                            <a href="index_fornecedores.php?editar=<?php echo $fornecedor['idFornecedor']; ?>">Editar</a>
                        <?php } ?>

                        <?php if (verificarPermissao("fornecedor", "excluir")) { ?>
                            <a href="index_fornecedores.php?excluir=<?php echo $fornecedor['idFornecedor']; ?>"
                               onclick="return confirm('Deseja excluir este fornecedor?')">Excluir</a>
                        <?php } ?>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="8">Nenhum fornecedor encontrado.</td>
            </tr>

        <?php } ?>

    </table>

</body>
</html>
