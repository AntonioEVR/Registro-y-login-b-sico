<?php
session_start();

require_once "../modelos/funciones_RL.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    $_SESSION['error'][] = "Envío de datos inválido";
    header ("location: ../vistas/login_V.php");
    exit;
}


$_SESSION['est'] = false;

if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}


if (!isset($_SESSION['datos'])) {
    $_SESSION['datos'] = [];
}

$_SESSION['datos'] = $_SESSION['result'];

$usuario = sanear($_POST['usuario'] ?? '');
$contraseña = sanear($_POST['contraseña'] ?? '');


validar_L($usuario,$contraseña);

if (!empty($_SESSION['error'])) {
    $_SESSION['intentos']++;
    if ($_SESSION['intentos']>= 3) {
    unset($_SESSION['error']);
    header("location: ../vistas/bloqueo.php");
    exit;
    }
    header("location: ../vistas/login_V.php");
    exit;
}



if ( !$_SESSION['result'] || $_SESSION['result']['Usuario'] !== $usuario || $_SESSION['result']['Contraseña'] !== $contraseña) {
    $_SESSION['intentos']++;
    if ($_SESSION['intentos']>= 3) {
        unset($_SESSION['error']);
        header("location: ../vistas/bloqueo.php");
        exit;
    } else {
        $_SESSION['error'][] = "Credenciales incorrectas";
        header("location: ../vistas/login_V.php");
        exit;
    }
    
}

$_SESSION['est'] = true;
$_SESSION['intentos'] = 0;
header("location: ../vistas/login_V.php");
exit;


?>