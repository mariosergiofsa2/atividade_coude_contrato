<?php

session_start();

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if( $email === 'admin@gmail.com' && $senha ==='123456'){
        
        $tempo = 1800;

        setcookie("sessao_contrato", "ativa", time() + $tempo, "/");

        $_SESSION['logado'] = true;
        $_SESSION['inicio'] = time();
        
        header("Location: contrato.php");
        exit;

    } else{

    echo"Login inválido <br><br><a href='login.html'>Voltar</a>";
   
    }

}


?>