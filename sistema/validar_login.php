
<?php

session_start();

require_once(__DIR__ . "/../usuario/model/model_usuario.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST["login"];
    $senha = $_POST["senha"];

    $banco = abrirBanco();

    $sql = "SELECT * FROM usuario WHERE login = ?";

    $stmt = $banco->prepare($sql);
    $stmt->bind_param("s", $login);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario["senha"])) {

            session_regenerate_id(true);

            $_SESSION["idusuario"] = $usuario["idusuario"];
            $_SESSION["nome"] = $usuario["nome"];
            $_SESSION["idperfil"] = $usuario["idperfil"];

            header("Location: ../index.php");
            exit;

        } else {

            echo "Login ou senha incorretos.";

        }

    } else {

        echo "Login ou senha incorretos.";

    }

    $stmt->close();
    $banco->close();

} else {

header("Location: ../index.php");    
exit;

}

?>
<br>
<a href="../login.php">Voltar ao login</a>