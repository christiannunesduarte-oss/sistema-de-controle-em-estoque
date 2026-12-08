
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
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
    $idperfil = $_POST["idperfil"];

    $sql = "INSERT INTO usuario
    (nome, CPF, matricula, email, celular, login, senha, idperfil)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $banco->prepare($sql);
    $stmt->bind_param(
        "sssssssi",
        $nome,
        $CPF,
        $matricula,
        $email,
        $celular,
        $login,
        $senha,
        $idperfil
    );

    $stmt->execute();

    $stmt->close();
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
    $idperfil = $_POST["idperfil"];

    if (!empty($_POST["senha"])) {

        $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

        $sql = "UPDATE usuario SET
        nome=?, CPF=?, matricula=?, email=?,
        celular=?, login=?, senha=?, idperfil=?
        WHERE idusuario=?";

        $stmt = $banco->prepare($sql);
        $stmt->bind_param(
            "sssssssii",
            $nome, $CPF, $matricula, $email,
            $celular, $login, $senha, $idperfil, $id
        );

    } else {

        $sql = "UPDATE usuario SET
        nome=?, CPF=?, matricula=?, email=?,
        celular=?, login=?, idperfil=?
        WHERE idusuario=?";

        $stmt = $banco->prepare($sql);
        $stmt->bind_param(
            "ssssssii",
            $nome, $CPF, $matricula, $email,
            $celular, $login, $idperfil, $id
        );
    }

    $stmt->execute();

    $stmt->close();
    $banco->close();
}


function excluirUsuario($id) {

    $banco = abrirBanco();

    $stmt = $banco->prepare(
        "DELETE FROM usuario WHERE idusuario=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->close();
    $banco->close();
}


function selectAllUsuario() {

    $banco = abrirBanco();

    $grupo = array();

    $sql = "SELECT usuario.*, perfil.nome AS nomePerfil
    FROM usuario
    INNER JOIN perfil ON usuario.idperfil = perfil.idperfil
    ORDER BY usuario.nome";

    $resultado = $banco->query($sql);

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $banco->close();

    return $grupo;
}


function pesquisarUsuario($pesquisa) {

    $banco = abrirBanco();

    $pesquisa = "%" . $pesquisa . "%";

    $sql = "SELECT usuario.*, perfil.nome AS nomePerfil
    FROM usuario
    INNER JOIN perfil ON usuario.idperfil = perfil.idperfil
    WHERE usuario.nome LIKE ?
    OR usuario.CPF LIKE ?
    OR usuario.matricula LIKE ?
    ORDER BY usuario.nome";

    $stmt = $banco->prepare($sql);
    $stmt->bind_param("sss", $pesquisa, $pesquisa, $pesquisa);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $grupo = array();

    while ($row = $resultado->fetch_assoc()) {
        $grupo[] = $row;
    }

    $stmt->close();
    $banco->close();

    return $grupo;
}


function selectIdUsuario($id) {

    $banco = abrirBanco();

    $stmt = $banco->prepare(
        "SELECT * FROM usuario WHERE idusuario=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    $stmt->close();
    $banco->close();

    return $usuario;
}

?>
