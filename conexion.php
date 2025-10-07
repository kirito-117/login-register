<?php
// Configuración de la base de datos
// **IMPORTANTE:** Estos son los valores por defecto de XAMPP/WAMP. 
// Si configuraste una contraseña, DEBES cambiar $contrasena.

$servidor = "localhost";
$usuario = "root"; // Usuario por defecto en XAMPP/WAMP (sin comillas)
$contraseña = ""; // Contraseña por defecto en XAMPP/WAMP es VACÍA (sin comillas)
$base_de_datos = "tu_bd_usuarios"; 

// 1. Crear conexión
$conn = new mysqli($servidor, $usuario, $contraseña, $base_de_datos);

// 2. Verificar la conexión
if ($conn->connect_error) {
    // Si la conexión falla, detiene la ejecución y muestra el error
    // Esto te ayudará a ver si hay un error de contraseña/usuario
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}

$conn->set_charset("utf8");


?>
