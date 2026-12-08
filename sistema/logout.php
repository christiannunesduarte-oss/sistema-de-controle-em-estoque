<?php
session_start();

$_SESSION = [];
session_destroy();

header("Location: /projeto_16_11_Estoque/login.php");
exit;
?>