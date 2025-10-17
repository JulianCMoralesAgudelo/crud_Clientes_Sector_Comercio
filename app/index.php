<?php
require_once 'db.php';

// Obtener clientes
$result = $conn->query("SELECT id, nombre, correo, telefono FROM clientes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>CRUD Clientes</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h1 { margin-bottom: 10px; }
    a.button { display: inline-block; padding: 8px 12px; text-decoration: none; border: 1px solid #333; border-radius: 6px; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f5f5f5; text-align: left; }
    .actions a { margin-right: 6px; }
    .footer { margin-top: 24px; font-size: 12px; color: #666; }
  </style>
</head>
<body>
  <h1>Clientes</h1>
  <a class="button" href="agregar.php">+ Agregar cliente</a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['correo']); ?></td>
            <td><?php echo htmlspecialchars($row['telefono']); ?></td>
            <td class="actions">
              <a href="editar.php?id=<?php echo $row['id']; ?>">Editar</a>
              <a href="eliminar.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Eliminar este cliente?');">Eliminar</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">No hay clientes aún.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="footer">
    <code>DB_HOST=<?php echo getenv('DB_HOST') ?: 'localhost'; ?></code>
  </div>
</body>
</html>
