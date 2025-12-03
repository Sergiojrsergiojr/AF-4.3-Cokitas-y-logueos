<?php
session_start(); 
    if(!isset($_SESSION['usuario']) && !isset($_SESSION['password'])) 
    {
        header("Location: login.php");
        exit();
    } 
    else
    { 
        echo "la variable creada es: " . $_SESSION['usuario'] . "<br>";
        echo "tu contraseña es: " . $_SESSION['password'] . "<br>";
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        // Destruir la sesión
        session_unset();
        session_destroy();
        // Redirigir al usuario a la página de login
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
</head>
<body>
    <h2>Verifica si la variable de sesio existe</h2>
    <form  method="post">
        <button type="submit">Cerrar sesion</button>
    </form>
</body>
</html>