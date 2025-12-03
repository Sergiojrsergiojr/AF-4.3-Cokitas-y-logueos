<?php
//mostrar el valor de la variable de sesión 'fruta' establecida en pagina1.php
session_start();
echo "El valor de la variable de sesión 'fruta' es: " . $_SESSION['fruta'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina 2</title>
</head>
<body>
    
</body>
</html>