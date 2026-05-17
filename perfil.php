<?php
session_start();

if (!isset($_SESSION['correo'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Bienvenido/a <?php echo htmlspecialchars($_SESSION['nombre']); ?></h2>
        <p class="descripcion">Este es tu perfil.</p>

        <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <p><strong>Cédula:</strong> <?php echo htmlspecialchars($_SESSION['cedula']); ?></p>
            <p><strong>Correo:</strong> <?php echo htmlspecialchars($_SESSION['correo']); ?></p>
        </div>

        <hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;">

        <h3>Actualizar Datos</h3>
        <form action="actualizar_perfil.php" method="POST">
            <div class="grupo">
                <label for="NuevoNombre">Nuevo Nombre</label>
                <input type="text" id="NuevoNombre" name="NuevoNombre" value="<?php echo htmlspecialchars($_SESSION['nombre']); ?>" required>
            </div>

            <div class="grupo">
                <label for="NuevoCorreo">Nuevo Correo</label>
                <input type="email" id="NuevoCorreo" name="NuevoCorreo" value="<?php echo htmlspecialchars($_SESSION['correo']); ?>" required>
            </div>

            <button type="submit">Guardar Cambios</button>
        </form>

        <br>
        <a href="cambiar_password.php" style="display: block; text-align: center; margin-bottom: 15px; color: #9e5f57; text-decoration: none; font-weight: bold;">Cambiar mi contraseña</a>

        <a href="logout.php"><button style="background-color: #555;">Cerrar Sesión</button></a>
    </div>
</body>
</html>