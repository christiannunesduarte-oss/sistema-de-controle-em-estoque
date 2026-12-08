
<?php
require_once(__DIR__ . "/../../sistema/verificar_permissao.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <h1>Lista de Produtos</h1>

    <form action="index_produtos.php" method="GET">

        <input type="text" name="busca"
        placeholder="Pesquisar por ID ou nome"
        value="<?php if (isset($_GET['busca'])) echo htmlspecialchars($_GET['busca']); ?>">

        <input type="submit" value="Pesquisar">

        <a href="index_produtos.php">Limpar pesquisa</a>

    </form>

    <br>

    <?php if (verificarPermissao("produtos", "cadastrar")) { ?>

    <a href="view/formCad_produtos.php">Cadastrar Produto</a>
    <?php } ?>

    <br><br>

    <table>

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Quantidade</th>
            <th>Quantidade mínima</th>
            <th>Quantidade máxima</th>
            <th>Data de cadastro</th>
            <th>Ações</th>
        </tr>

        <?php if (count($grupo) > 0) { ?>

            <?php foreach ($grupo as $produto) { ?>

                <tr>
                    <td><?php echo $produto['idproduto']; ?></td>
                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                    <td><?php echo htmlspecialchars($produto['descricao']); ?></td>
                    <td><?php echo $produto['qtde']; ?></td>
                    <td><?php echo $produto['qtde_minima']; ?></td>
                    <td><?php echo $produto['qtde_maxima']; ?></td>
                    <td><?php echo $produto['data_cadastro']; ?></td>

                    <td>

                        <?php if (verificarPermissao("produtos", "editar")) { ?>

                            <a class="acao" href="index_produtos.php?editar=<?php echo $produto['idproduto']; ?>">Editar</a>

                        <?php } ?>

                        <?php if (verificarPermissao("produtos", "excluir")) { ?>

                            | <a class="acao excluir"
                            href="index_produtos.php?excluir=<?php echo $produto['idproduto']; ?>"
                            onclick="return confirm('Deseja excluir este produto?')">Excluir</a>

                        <?php } ?>

                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="8">Nenhum produto encontrado.</td>
            </tr>

        <?php } ?>

    </table>

</body>
</html>
