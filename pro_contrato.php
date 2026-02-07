<?php

session_start();

/* Proteção */
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

/* Armazena dados do contrato na sessão */
$_SESSION['contrato'] = $_POST;

header("Location: resultado.php");
exit;

?>