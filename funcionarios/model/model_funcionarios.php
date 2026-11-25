
<?php

// ABRIR BANCO
function abrirBancoFuncionario() {

    $conexao = new mysqli("localhost", "root", "", "estoque");

    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }

    return $conexao;
}


// INSERIR FUNCIONÁRIO
function inserirFuncionario() {

    $banco = abrirBancoFuncionario();

    $nome = $banco->real_escape_string($_POST["nome"]);
    $celular = $banco->real_escape_string($_POST["celular"]);
    $RG = $banco->real_escape_string($_POST["RG"]);
    $email = $banco->real_escape_string($_POST["email"]);
    $CPF = $banco->real_escape_string($_POST["CPF"]);

    $sql = "INSERT INTO funcionario
    (nome, celular, RG, email, CPF)
    VALUES
    ('$nome', '$celular', '$RG', '$email', '$CPF')";

    $banco->query($sql);

    $banco->close();
}


// ALTERAR FUNCIONÁRIO
function alterarFuncionario() {

    $banco = abrirBancoFuncionario();

    $idfuncionario = $_POST["idfuncionario"];
    $nome = $banco->real_escape_string($_POST["nome"]);
    $celular = $banco->real_escape_string($_POST["celular"]);
    $RG = $banco->real_escape_string($_POST["RG"]);
    $email = $banco->real_escape_string($_POST["email"]);
    $CPF = $banco->real_escape_string($_POST["CPF"]);

    $sql = "UPDATE funcionario SET
    nome='$nome',
    celular='$celular',
    RG='$RG',
    email='$email',
    CPF='$CPF'
    WHERE idfuncionario='$idfuncionario'";

    $banco->query($sql);

    $banco->close();
}


// EXCLUIR FUNCIONÁRIO
function excluirFuncionario($idfuncionario) {

    $banco = abrirBancoFuncionario();

    $sql = "DELETE FROM funcionario
    WHERE idfuncionario='$idfuncionario'";

    $banco->query($sql);

    $banco->close();
}


// LISTAR FUNCIONÁRIOS
function selectAllFuncionario() {

    $banco = abrirBancoFuncionario();

    $grupo = array();

    $sql = "SELECT * FROM funcionario";

    $resultado = $banco->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


// PESQUISAR FUNCIONÁRIOS
function pesquisarFuncionario($pesquisa) {

    $banco = abrirBancoFuncionario();

    $pesquisa = $banco->real_escape_string($pesquisa);

    $sql = "SELECT * FROM funcionario
    WHERE idfuncionario LIKE '%$pesquisa%'
    OR nome LIKE '%$pesquisa%'";

    $resultado = $banco->query($sql);

    $grupo = array();

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


// BUSCAR FUNCIONÁRIO PELO ID
function selectIdFuncionario($idfuncionario) {

    $banco = abrirBancoFuncionario();

    $sql = "SELECT * FROM funcionario
    WHERE idfuncionario='$idfuncionario'";

    $resultado = $banco->query($sql);

    $funcionario = $resultado->fetch_assoc();

    $banco->close();

    return $funcionario;
}

?>
