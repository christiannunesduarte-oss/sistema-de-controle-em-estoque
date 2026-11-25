<?php

function abrirBanco() {

    $conexao = new mysqli("localhost", "root", "", "estoque");

    if ($conexao->connect_error) {
        die("Erro na conexão: " . $conexao->connect_error);
    }

    return $conexao;
}


function inserirUsuario() {

    $banco = abrirBanco();

    $nome = $_POST["nome"];
    $CPF = $_POST["CPF"];
    $matricula = $_POST["matricula"];
    $email = $_POST["email"];
    $celular = $_POST["celular"];
    $login = $_POST["login"];
    $senha = $_POST["senha"];

    $sql = "INSERT INTO usuario (nome, CPF, matricula, email, celular, login, senha)
    VALUES ('$nome', '$CPF', '$matricula', '$email', '$celular', '$login', '$senha')";

    $banco->query($sql);

    $banco->close();
}


function alterarUsuario() {

    $banco = abrirBanco();

    $id = $_POST["idusuario"];
    $nome = $_POST["nome"];
    $CPF = $_POST["CPF"];
    $matricula = $_POST["matricula"];
    $email = $_POST["email"];
    $celular = $_POST["celular"];
    $login = $_POST["login"];
    $senha = $_POST["senha"];

    $sql = "UPDATE usuario SET
    nome='$nome',
    CPF='$CPF',
    matricula='$matricula',
    email='$email',
    celular='$celular',
    login='$login',
    senha='$senha'
    WHERE idusuario='$id'";

    $banco->query($sql);

    $banco->close();
}


function excluirUsuario($id) {

    $banco = abrirBanco();

    $sql = "DELETE FROM usuario WHERE idusuario='$id'";

    $banco->query($sql);

    $banco->close();
}


function selectAllUsuario() {

    $banco = abrirBanco();

    $grupo = array();

    $sql = "SELECT * FROM usuario ORDER BY nome";

    $resultado = $banco->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


function pesquisarUsuario($pesquisa) {

    $banco = abrirBanco();

    $sql = "SELECT * FROM usuario
    WHERE nome LIKE '%$pesquisa%'
    OR CPF LIKE '%$pesquisa%'
    OR matricula LIKE '%$pesquisa%'
    ORDER BY nome";

    $resultado = $banco->query($sql);

    $grupo = array();

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


function selectIdUsuario($id) {

    $banco = abrirBanco();

    $sql = "SELECT * FROM usuario WHERE idusuario='$id'";

    $resultado = $banco->query($sql);

    $usuario = $resultado->fetch_assoc();

    $banco->close();

    return $usuario;
}

?>