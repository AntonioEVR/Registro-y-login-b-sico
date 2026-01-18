<!DOCTYPE html>
<html lang="es">
    <head>
        <title>registro</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>REGISTRO</h1>

        <form action="../controladores/registro_C.php" method="post">
        <p><label for="1">Usuario: </label><input id="1" type="text" name="usuario" placeholder="ingresar" maxlength="20" autofocus></p>
        <p><label for="2">Correo: </label><input id="3" type="email" name="correo" placeholder="ingresar" maxlength="50"></p>
        <p><label for="3">Contraseña: </label><input id="4" type="password" name="contraseña" placeholder="ingresar" maxlength="20"></p>
        <p><label for="4">Teléfono: </label><input id="4" type="tel" name="telefono" placeholder="ingresar" maxlength="9"></p>
        <select name="rol">
            <option value="" disabled selected>--ROL--</option>
            <option value="admin">Admin</option>
            <option value="invitado">Invitado</option>
            <option value="usuario">Usuario</option>
        </select>
        <p><button type="submit"><b>REGISTRAR</b></button></p>
        </form>

    <?php
    session_start();

    if (!empty($_SESSION['error'])) {
        echo "<h3 style = 'color:red'>ERRORES</h3><ul>";
        foreach($_SESSION['error'] as $e) {
            echo "<li>".$e."</li>";
        }
        echo "</ul>";
        unset($_SESSION['error']);
        unset($_SESSION['estado']);
    }

    if (!empty($_SESSION['estado'])) {
        echo "<h3 style = 'color:green'>Registro realizado correctamente</h3><ul>";
        foreach($_SESSION['estado'] as $est) {
            echo "<li>".$est."</li>";
        }
        echo "</ul>";
        unset($_SESSION['error']);
        unset($_SESSION['estado']);
    }
    ?>
    </body>   
</html>