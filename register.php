<?php
// Incluye el archivo de conexión
include 'conexion.php';

$mensaje = ""; // Variable para mostrar mensajes al usuario

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recoger datos del formulario
    $correo = $_POST['correo'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    $confirmar_contraseña = $_POST['confirmar_contraseña'] ?? '';

    // 2. Validación y Saneamiento
    if (empty($correo) || empty($contraseña) || empty($confirmar_contraseña)) {
        $mensaje = "<p class='error'>Todos los campos son obligatorios.</p>";
    } elseif ($contraseña !== $confirmar_contraseña) {
        $mensaje = "<p class='error'>Las contraseñas no coinciden.</p>";
    } else {
        // MUY IMPORTANTE: Hashear la contraseña por seguridad
        $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);

        // Sanear el correo para evitar inyección SQL (aunque usaremos prepared statements)
        $correo_saneado = $conn->real_escape_string($correo);

        // 3. Preparar la consulta (usando Prepared Statements para mayor seguridad)
        // CAMBIO AQUÍ: Usamos 'contrasena_hash' (sin ñ) para que coincida con la BD estándar
        $stmt = $conn->prepare("INSERT INTO usuarios (correo, contraseña_hash) VALUES (?, ?)");
        
        // La 's' indica que ambos son strings
        $stmt->bind_param("ss", $correo_saneado, $contraseña_hash);

        // 4. Ejecutar la consulta
        if ($stmt->execute()) {
            $mensaje = "<p class='success'>¡Registro exitoso! Ya puedes iniciar sesión.</p>";
            // Opcional: Redirigir al login después de un registro exitoso
            // header("Location: login.php");
            // exit();
        } else {
            $mensaje = "<p class='error'>Error al registrar el usuario: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
    
    // 5. Cerrar la conexión (solo si el script terminará aquí, lo quitaremos del final del script para usarlo en login.php)
    // $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <!-- Asegúrate que esta ruta sea correcta para tu CSS -->
    <link rel="stylesheet" href="estilosrg.css"> 
</head>
<body>
    <div class="register-container">
        <!-- Mostrar mensajes de éxito o error aquí -->
        <?php echo $mensaje; ?> 
        
        <!-- IMPORTANTE: El action debe apuntar a sí mismo, y el method debe ser POST -->
        <form class="register-form" action="register.php" method="POST">
            <div class="email">
                <!-- Los atributos 'name' son necesarios para que PHP lea los datos -->
                <input type="email" id="correo" name="correo" placeholder="Ingrese su correo" required>
            </div>
            
            <div class="contraseña">
                <input type="password" id="contraseña" name="contraseña" placeholder="Crear contraseña" required>
            </div>

            <div class="confirmar_contraseña">
                <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" placeholder="Confirmar contraseña" required>
            </div>

            <!-- El botón de submit DEBE ser el que tiene type="submit" para enviar el formulario -->
            <button type="submit" class="btn primary-btn">Registrarse</button> 
            
            <!-- El botón "Iniciar Sesión" debe ser un enlace para navegar -->
            <a href="login.php" class="link-btn">
                <button type="button" class="btn secondary-btn">Iniciar Sesión</button>
            </a>
        </form>
    </div>
</body>
</html>