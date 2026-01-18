<!DOCTYPE html>
<html lang="es">
    <head>
        <title>login</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>LOGIN</h1>

        <form action="../controladores/login_C.php" method="post">
            <p><label for="1">Usuario: </label><input id="1" type="text" name="usuario" placeholder="ingresar" autofocus></p>
            <p><label for="2">Contraseña: </label><input id="2" type="password" name="contraseña" placeholder="ingresar"></p>
            <button type="submit"><b>ENVIAR</b></button>
        </form>
    <?php
    session_start();

    if (!isset($_SESSION['est'])) {
        $_SESSION['est'] = false;
    }

    if(!empty($_SESSION['error'])) {
        echo "<h3 style = 'color:red'>ERRORES</h3><ul>";
        foreach($_SESSION['error'] as $e) {
            echo "<li>".$e."</li>";
        }
        echo "</ul>";
        unset($_SESSION['error']);
        unset($_SESSION['estado']);
    } 
    
    if($_SESSION['est'] && !empty($_SESSION['datos'])) {
        echo "<h3 style = 'color:green'>RESULTADOS</h3><ul>";
        foreach($_SESSION['datos'] as $datos) {
            if (is_array($datos)) {
                foreach($datos as $d) {
                    echo "<li>".$d."</li>";
                }
            } else  {
                echo "<li>".$datos."</li>";
            }
        }
        echo "</ul>";
        unset($_SESSION['error']);
        unset($_SESSION['datos']);
    }

    ?>


    </body>
</html>