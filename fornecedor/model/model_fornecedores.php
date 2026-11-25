
<?php

// ABRIR BANCO
function abrirBancoFornecedor() {

    $conexao = new mysqli("localhost", "root", "", "estoque");

    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }

    return $conexao;
}


// INSERIR FORNECEDOR
function inserirFornecedor() {

    $banco = abrirBancoFornecedor();

    $nome = $banco->real_escape_string($_POST["nome"]);
    $email = $banco->real_escape_string($_POST["email"]);
    $Telefone = $_POST["Telefone"];
    $CNPJ = $_POST["CNPJ"];
    $IE = $_POST["IE"];
    $URL = $banco->real_escape_string($_POST["URL"]);

    $sql = "INSERT INTO fornecedor
    (nome, email, Telefone, CNPJ, IE, URL)
    VALUES
    ('$nome', '$email', '$Telefone', '$CNPJ', '$IE', '$URL')";

    $banco->query($sql);

    $banco->close();
}


// ALTERAR FORNECEDOR
function alterarFornecedor() {

    $banco = abrirBancoFornecedor();

    $idFornecedor = $_POST["idFornecedor"];
    $nome = $banco->real_escape_string($_POST["nome"]);
    $email = $banco->real_escape_string($_POST["email"]);
    $Telefone = $_POST["Telefone"];
    $CNPJ = $_POST["CNPJ"];
    $IE = $_POST["IE"];
    $URL = $banco->real_escape_string($_POST["URL"]);

    $sql = "UPDATE fornecedor SET
    nome='$nome',
    email='$email',
    Telefone='$Telefone',
    CNPJ='$CNPJ',
    IE='$IE',
    URL='$URL'
    WHERE idFornecedor='$idFornecedor'";

    $banco->query($sql);

    $banco->close();
}


// EXCLUIR FORNECEDOR
function excluirFornecedor($idFornecedor) {

    $banco = abrirBancoFornecedor();

    $sql = "DELETE FROM fornecedor WHERE idFornecedor='$idFornecedor'";

    $banco->query($sql);

    $banco->close();
}


// LISTAR FORNECEDORES
function selectAllFornecedor() {

    $banco = abrirBancoFornecedor();

    $grupo = array();

    $sql = "SELECT * FROM fornecedor";

    $resultado = $banco->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


// PESQUISAR FORNECEDORES
function pesquisarFornecedor($pesquisa) {

    $banco = abrirBancoFornecedor();

    $pesquisa = $banco->real_escape_string($pesquisa);

    $sql = "SELECT * FROM fornecedor
    WHERE idFornecedor LIKE '%$pesquisa%'
    OR nome LIKE '%$pesquisa%'";

    $resultado = $banco->query($sql);

    $grupo = array();

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


// BUSCAR FORNECEDOR PELO ID
function selectIdFornecedor($idFornecedor) {

    $banco = abrirBancoFornecedor();

    $sql = "SELECT * FROM fornecedor WHERE idFornecedor='$idFornecedor'";

    $resultado = $banco->query($sql);

    $fornecedor = $resultado->fetch_assoc();

    $banco->close();

    return $fornecedor;
}

?>
