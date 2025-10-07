<?php
// Iniciar la sesión para poder almacenar datos del usuario
session_start();

// Incluye el archivo de conexión
include 'conexion.php';

$mensaje = ""; // Variable para mostrar mensajes al usuario

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recoger datos del formulario
    $correo = $_POST['correo'] ?? '';
    $contraseña_ingresada = $_POST['contrasena'] ?? '';

    // 2. Validación y Preparación
    if (empty($correo) || empty($contraseña_ingresada)) {
        $mensaje = "<p class='error'>Introduce tu correo y contraseña.</p>";
    } else {
        // Sanear el correo
        $correo_saneado = $conn->real_escape_string($correo);

        // 3. Buscar el usuario en la base de datos
        // NOTA: Sólo seleccionamos el hash de la contraseña
        $stmt = $conn->prepare("SELECT id, correo, contrasena_hash FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo_saneado);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
            $hash_almacenado = $usuario['contrasena_hash'];

            // 4. Verificar la contraseña ingresada contra el hash
            if (password_verify($contraseña_ingresada, $hash_almacenado)) {
                // Contraseña correcta: Iniciar sesión
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $usuario['id'];
                $_SESSION['correo'] = $usuario['correo'];

                // Redirigir al usuario a la página de bienvenida (welcon.php)
                header("Location: welcon.php");
                exit();
            } else {
                // Contraseña incorrecta
                $mensaje = "<p class='error'>Contraseña incorrecta.</p>";
            }
        } else {
            // Usuario no encontrado
            $mensaje = "<p class='error'>Correo no registrado.</p>";
        }

        $stmt->close();
    }
    
    // 5. Cerrar la conexión
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Asegúrate que esta ruta sea correcta para tu CSS -->
    <link rel="stylesheet" href="estilolg.css"> 
</head>
<body>
    <div class="login-container">
        <h2>Introduce tu correo</h2>
        <!-- Mostrar mensajes de error/éxito aquí -->
        <?php echo $mensaje; ?>

        <!-- IMPORTANTE: El action debe apuntar a sí mismo, y el method debe ser POST -->
        <form class="login-form" action="login.php" method="POST">
            <div class="correo">
                <!-- El atributo 'name' es necesario para que PHP lea los datos -->
                <input type="email" id="correo" name="correo" placeholder="Correo" required>
            </div>
            
            <div class="contraseña">
                <!-- El atributo 'name' debe coincidir con el que buscas en PHP -->
                <input type="password" id="contraseña" name="contraseña" placeholder="Contraseña" required>
            </div>

            <!-- El botón de submit DEBE ser el que tiene type="submit" para enviar el formulario -->
            <button type="submit" class="btn primer-btn">Iniciar Sesión</button>
            
            <!-- El botón "Registrarse" debe ser un enlace para navegar -->
            <a href="register.php" class="link-btn"> 
                 <button type="button" class="btn segundo-btn">Registrarse</button> 
            </a>

            <!-- Botón de Google, mantenido como adorno o futuro desarrollo -->
            <button type="button" class="btn google-btn">
                <span class="google-icon">Google</span> 
            </button>
        </form>
    </div>
</body>
</html>
