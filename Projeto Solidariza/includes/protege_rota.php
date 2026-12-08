<?php 

    if(session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    if(!isset($_SESSION['usuario'])) {
        header("location: login.php?erro=acesso_negado");
        exit;
    }

?>