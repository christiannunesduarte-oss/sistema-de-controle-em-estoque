
<?php

require_once(__DIR__ . "/verificar_login.php");

function verificarPermissao($modulo, $acao) {

    $banco = new mysqli("localhost", "root", "", "estoque");

    if ($banco->connect_error) {
        die("Erro na conexão com o banco de dados.");
    }

    if ($_SESSION["idperfil"] == 1) {
        $banco->close();
        return true;
    }

    $colunasPermitidas = [
        "consultar",
        "cadastrar",
        "editar",
        "excluir"
    ];

    if (!in_array($acao, $colunasPermitidas, true)) {
        $banco->close();
        return false;
    }

    $sql = "SELECT $acao FROM permissao
            WHERE idperfil = ? AND modulo = ?";

    $stmt = $banco->prepare($sql);
    $stmt->bind_param("is", $_SESSION["idperfil"], $modulo);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $permissao = $resultado->fetch_assoc();

    $stmt->close();
    $banco->close();

    return $permissao && $permissao[$acao] == 1;
}

?>
