<?php



if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


function verificar_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /WashtecFinal_v55/login.php");
        exit();
    }
}

function verificar_admin() {

    if (!isset($_SESSION['user_id'])) {
        header("Location: /WashtecFinal_v55/login.php");
        exit();
    }
    

    if ($_SESSION['user_type'] !== 'admin') {
        header("Location: /WashtecFinal_v55/Menu.php?erro=permissao");
        exit();
    }
}

function verificar_acesso_geral() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /WashtecFinal_v55/login.php"); 
        exit();
    }
    
  
    if ($_SESSION['user_type'] !== 'admin' && $_SESSION['user_type'] !== 'funcionario') {
        header("Location: /WashtecFinal_v55/Menu.php?erro=permissao");
        exit();
    }
}
?>
