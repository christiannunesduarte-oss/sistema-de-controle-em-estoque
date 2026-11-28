<?php

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transportadoras</title>
<link rel="stylesheet" href="../css/style.css"></head>

<body>

    <h1>Cadastro de Transportadoras</h1>
    <form action="index_transportadora.php" method="GET">

    <input type="text" name="busca"
    placeholder="Pesquisar por ID ou nome"
    value="<?php if (isset($_GET['busca'])) echo $_GET['busca']; ?>">

    <input type="submit" value="Pesquisar">

    <a href="index_transportadora.php">Limpar pesquisa</a>

</form>

<br>

    <a href="../transportadora/index_transportadora.php?cadastrar=1">Nova Transportadora</a>
    <br><br>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CNPJ</th>
            <th>IE</th>
            <th>Endereço</th>
            <th>Cidade</th>
            <th>Estado</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>

        <?php while ($transportadora = mysqli_fetch_array($transportadoras)) { ?>

        <tr>
            <td><?php echo $transportadora['idTransportadora']; ?></td>
            <td><?php echo $transportadora['Nome']; ?></td>
            <td><?php echo $transportadora['CNPJ']; ?></td>
            <td><?php echo $transportadora['IE']; ?></td>
            <td><?php echo $transportadora['Endereco']; ?></td>
            <td><?php echo $transportadora['Cidade']; ?></td>
            <td><?php echo $transportadora['Estado']; ?></td>
            <td><?php echo $transportadora['Email']; ?></td>
            <td><?php echo $transportadora['Telefone']; ?></td>

            <td>
                <a href="/projeto_16_11_Estoque/transportadora/index_transportadora.php?editar=<?php echo $transportadora['idTransportadora']; ?>">Editar</a>


                |

                <a href="/projeto_16_11_Estoque/transportadora/index_transportadora.php?excluir=<?php echo $transportadora['idTransportadora']; ?>" onclick="return confirm('Deseja excluir esta transportadora?')">Excluir</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>