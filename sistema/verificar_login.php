<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["idusuario"])) {
    header("Location: http://localhost:8080/projeto_16_11_Estoque/login.php");
    exit;
}

?>