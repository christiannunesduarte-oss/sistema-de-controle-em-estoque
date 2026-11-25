
<!DOCTYPE html>
<html>
<head>
    <title>Fornecedores</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Lista de Fornecedores</h1>

    <form action="index_fornecedores.php" method="GET">

        <input type="text" name="busca"
        placeholder="Pesquisar por ID ou nome"
        value="<?php if (isset($_GET['busca'])) echo $_GET['busca']; ?>">

        <input type="submit" value="Pesquisar">

        <a href="index_fornecedores.php">Limpar pesquisa</a>

    </form>

    <br>

    <a href="view/formCad_fornecedores.html">Cadastrar Fornecedor</a>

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
                    <td><?php echo $fornecedor['nome']; ?></td>
                    <td><?php echo $fornecedor['email']; ?></td>
                    <td><?php echo $fornecedor['Telefone']; ?></td>
                    <td><?php echo $fornecedor['CNPJ']; ?></td>
                    <td><?php echo $fornecedor['IE']; ?></td>
                    <td><?php echo $fornecedor['URL']; ?></td>

                    <td>
                        <a href="index_fornecedores.php?editar=<?php echo $fornecedor['idFornecedor']; ?>">Editar</a>
                        |
                        <a href="index_fornecedores.php?excluir=<?php echo $fornecedor['idFornecedor']; ?>">Excluir</a>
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
