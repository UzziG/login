<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Datos de prueba (en un entorno real, se usaría una base de datos)
    $usuarios = [
        "admin" => "admin123",
        "usuario1" => "contrasena456"
    ];

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (array_key_exists($username, $usuarios) && $usuarios[$username] === $password) {
        
        // Autenticación exitosa
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        
        echo "<!DOCTYPE html><html lang='es'><head><title>Éxito</title><link rel='stylesheet' href='style.css'></head><body><div class='login-container'><h2>¡Bienvenido, " . htmlspecialchars($username) . "!</h2><p>Has iniciado sesión con éxito.</p></div></body></html>";
        
    } else {
        // Credenciales incorrectas
        echo "<!DOCTYPE html><html lang='es'><head><title>Error</title><link rel='stylesheet' href='style.css'></head><body><div class='login-container'><h2>Error al iniciar sesión</h2><p>Usuario o contraseña incorrectos.</p><a href='index.html'>Volver al login</a></div></body></html>";
    }
} else {
    // Redirigir si se accede directamente a la URL
    header("Location: index.html");
    exit;
}
?>