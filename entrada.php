<?php

session_start();
if (!isset($_SESSION['usuario_id'])) {
   header("Location: login.php");
   exit();
 }


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="estilolg.css"> 
    <style>
        .bienvenida {
            text-align: center;
            padding: 50px;
            color: white; 
            font-size: 24px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="bienvenida">
            <h1>¡Bienvenido a tu cuenta!</h1>
            <p>Has iniciado sesión correctamente. Aquí iría el contenido principal de tu aplicación.</p>
            <!-- Puedes añadir un botón para cerrar sesión aquí -->
        </div>
    </div>
</body>
</html>