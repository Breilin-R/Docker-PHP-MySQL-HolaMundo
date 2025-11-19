<?php
// Configuración de la conexión a la base de datos (usando nombres de servicio de Docker Compose)
$servername = "db"; // El nombre del servicio de MySQL en docker-compose.yml
$username = "user";
$password = "password";
$database = "mydatabase";

// Intentar conectar a MySQL
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    // Si la conexión falla, se detiene y muestra el error
    die("<h1>¡ERROR! Falló la Conexión a la Base de Datos:</h1><p>" . $conn->connect_error . "</p>");
}

// Si la conexión es exitosa
echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Docker Compose - Hola Mundo MySQL</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f4f4f9; color: #333; text-align: center; padding-top: 50px; }
        .container { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); display: inline-block; }
        h1 { color: #2ecc71; margin-bottom: 20px; }
        p { font-size: 1.1em; }
        .success { color: #2980b9; font-weight: bold; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>✅ ¡Hola Mundo! Conexión Exitosa con MySQL</h1>
        <p>La aplicación PHP se conectó correctamente a la base de datos.</p>
        <p class='success'>
            Versión del Servidor MySQL: " . $conn->server_info . "
        </p>
        <p>Esta es una prueba de la integración de servicios a través de Docker Compose.</p>
    </div>
</body>
</html>";

// Cerrar la conexión
$conn->close();

?>