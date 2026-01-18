<?php
session_start();

require_once "../modelos/funciones_RL.php";

if (!isset($_SESSION['error'])) {
    $_SESSION['error'] = [];
}

if (!isset($_SESSION['result'])) {
    $_SESSION['result'] = [];
}

if (!isset($_SESSION['estado'])) {
    $_SESSION['estado'] = [];
}


if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    $_SESSION['error'][] = "Envío de datos inválido";
    header ("location: ../vistas/registro_V.php");
    exit;
}


$_SESSION['result'] = [

'Usuario' => sanear($_POST['usuario']),
'Correo' => sanear($_POST['correo']),
'Contraseña' => sanear($_POST['contraseña']),
'Teléfono' => sanear($_POST['telefono']),
'Rol' => sanear($_POST['rol'] ?? '')
];

validar_R($_SESSION['result']);

if (!empty($_SESSION['error'])) {
    header("location: ../vistas/registro_V.php");
    exit;
} else {
    $_SESSION['estado'][] = "<a href = '../vistas/login_V.php'>Ir al login</a>";
    header ("location: ../vistas/registro_V.php");
    exit;
}





?>