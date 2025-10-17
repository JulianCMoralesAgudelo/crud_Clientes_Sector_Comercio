<?php
require_once 'db.php';

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre'] ?? '');
  $correo = trim($_POST['correo'] ?? '');
  $telefono = trim($_POST['telefono'] ?? '');

  if ($nombre !== '' && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $stmt = $conn->prepare("INSERT INTO clientes (nombre, correo, telefono) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $nombre, $correo, $telefono);
    if ($stmt->execute()) {
      header('Location: index.php');
      exit;
    } else {
      $mensaje = 'Error al insertar: ' . $conn->error;
    }
  } else {
    $mensaje = 'Nombre y correo válido son obligatorios.';
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Cliente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    form { max-width: 480px; }
    label { display: block; margin-top: 10px; }
    input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
    button, a { margin-top: 12px; display: inline-block; padding: 8px 12px; text-decoration: none; }
    .error { color: #b00; margin-top: 8px; }
  </style>
</head>
<body>
  <h1>Agregar cliente</h1>
  <a href="index.php">← Volver</a>

  <?php if ($mensaje): ?>
    <div class="error"><?php echo htmlspecialchars($mensaje); ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Nombre
      <input type="text" name="nombre" required>
    </label>
    <label>Correo
      <input type="email" name="correo" required>
    </label>
    <label>Teléfono
      <input type="text" name="telefono">
    </label>
    <button type="submit">Guardar</button>
  </form>
</body>
</html>
