<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root';
$db   = getenv('DB_NAME') ?: 'clientesdb';

$max_retries = 10;       // Número máximo de intentos
$wait_seconds = 3;       // Segundos entre intentos
$attempt = 0;
$conn = null;

while ($attempt < $max_retries) {
    try {
        $conn = @new mysqli($host, $user, $pass, $db);
        if ($conn && $conn->connect_errno === 0) {
            $conn->set_charset("utf8mb4");
            break; // ✅ Conexión exitosa
        }
    } catch (Exception $e) {
        // Ignorar errores durante el reintento
    }

    $attempt++;
    $error_msg = ($conn && $conn->connect_error) ? $conn->connect_error : "sin conexión";
    error_log("Intento $attempt: No se pudo conectar a MySQL ($error_msg). Reintentando en {$wait_seconds}s...");
    sleep($wait_seconds);
}

// Si después de todos los intentos no conecta:
if (!$conn || $conn->connect_errno) {
    http_response_code(503);
    echo "<h2 style='font-family: Arial; color:#b00;'>⚠️ Error temporal de conexión con la base de datos</h2>";
    echo "<p style='font-family: Arial;'>Por favor, intenta nuevamente en unos segundos.</p>";
    exit;
}
?>
