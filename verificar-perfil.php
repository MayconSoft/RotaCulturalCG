<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["perfil"] != "administrador") {
    echo "Você não tem permissão para acessar esta página.";
    exit;
}
?>