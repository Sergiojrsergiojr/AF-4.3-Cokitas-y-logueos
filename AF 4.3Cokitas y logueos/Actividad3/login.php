<?php
session_start();
// Verificar si se ha enviado el formulario
if (isset($_POST['usuario']) && isset($_POST['password'])) 
    {
    $username = $_POST['usuario'];
    $password = $_POST['password'];

    // Aquí deberías validar las credenciales (esto es solo un ejemplo simple)
    if ($username === 'admin' && $password === '1234') 
        {
            // Guardar el nombre de usuario y contraseña en una sesión
            $_SESSION['usuario'] = $username;
            $_SESSION["password"] = $password;
            // Redirigir al usuario a panel.php
            header("Location: panel.php");
            exit();
        } 
    else 
        {
            echo "Credenciales inválidas.";
        }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form method="POST">
        <p>Usuario: </p><input type="text" name="usuario" placeholder="usuario" required>
        <p>Contraseña: </p><input type="text" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</body>

</html>