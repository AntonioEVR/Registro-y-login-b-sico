<?php


function sanear($dato) {
    return htmlspecialchars(trim($dato));
}

function validar_R($dato) {
            
    if (!isset($dato['Usuario']) || trim($dato['Usuario']) === "") {
    $_SESSION['error'][] = "Usuario inválido";
    }

            
    if (!isset($dato['Correo']) || trim($dato['Correo']) === "" || !filter_var($dato['Correo'],FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'][] = "Correo inválido";
    }

            
    if (!isset($dato['Contraseña']) || trim($dato['Contraseña']) === "") {
    $_SESSION['error'][] = "Contraseña inválida";
    }

            
    if (!isset($dato['Teléfono']) || trim($dato['Teléfono']) === "" || !is_numeric($dato['Teléfono'])) {
    $_SESSION['error'][] = "Teléfono inválido";
    }
     
    if (!isset($dato['Rol']) || trim($dato['Rol']) === "") {
    $_SESSION['error'][] = "Rol inválido";
    }
}                

function validar_L($usuario,$cont) {

    if (!isset($usuario) || $usuario === "") {
        $_SESSION['error'][] = "Usuario requerido";
    }

    if (!isset($cont) || $cont === "") {
        $_SESSION['error'][] = "Contraseña requerida";
    }
}
?>