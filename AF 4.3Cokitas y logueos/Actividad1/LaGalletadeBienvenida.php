<?php
// Comprobamos si se envió el formulario
if (isset($_POST['nombre'])) 
    {
        $nombre = $_POST['nombre'];

        // Guardamos cookie durante 1 hora (3600 segundos)
        setcookie("usuario", $nombre, time() + 3600);
    }

// Si existe la cookie, saludamos directamente
if (isset($_COOKIE['usuario'])) 
    {
        $nombreGuardado = $_COOKIE['usuario'];
        echo "¡Hola de nuevo, $nombreGuardado!";
        exit(); // No mostramos el formulario
       
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actividad 1</title>
</head>
<body>

<h2>Introduce tu nombre</h2>
<form method="POST">
    <input type="text" name="nombre" required>
    <button type="submit">Enviar</button>
</form>

</body>
</html>
