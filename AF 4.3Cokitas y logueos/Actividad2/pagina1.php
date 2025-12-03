<?php
//inicializa una variable de sesión llamada $SESSION['fruta'] con el valor "manzana"
session_start();
$_SESSION['fruta'] = "manzana";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina 1</title>
</head>

<body>
    <h1>Pagina 1</h1>
    <p>La variable de sesión 'fruta' ha sido establecida a: <?php echo $_SESSION['fruta']; ?></p>
    <a href="pagina2.php">Ir a Pagina 2</a>
</body>

</html>