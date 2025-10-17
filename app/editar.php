<?php
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre'] ?? '');
  $correo = trim($_POST['correo'] ?? '');
  $telefono = trim($_POST['telefono'] ?? '');

  if ($nombre !== '' && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $stmt = $conn->prepare("UPDATE clientes SET nombre=?, correo=?, telefono=? WHERE id=?");
    $stmt->bind_param('sssi', $nombre, $correo, $telefono, $id);
    if ($stmt->execute()) {
      header('Location: index.php');
      exit;
    } else {
      $mensaje = 'Error al actualizar: ' . $conn->error;
    }
  } else {
    $mensaje = 'Nombre y correo válido son obligatorios.';
  }
}

// Cargar registro actual
$stmt = $conn->prepare("SELECT id, nombre, correo, telefono FROM clientes WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
if (!$cliente) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Cliente</title>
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
  <h1>Editar cliente</h1>
  <a href="index.php">← Volver</a>

  <?php if ($mensaje): ?>
    <div class="error"><?php echo htmlspecialchars($mensaje); ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Nombre
      <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
    </label>
    <label>Correo
      <input type="email" name="correo" value="<?php echo htmlspecialchars($cliente['correo']); ?>" required>
    </label>
    <label>Teléfono
      <input type="text" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
    </label>
    <button type="submit">Actualizar</button>
  </form>
</body>
</html>
