<?php
include 'funciones.php';
inicializarDatos();

$mensaje = '';
$error = '';

// ============================================
// PROCESAR PAGO DE MULTA
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['usuario_id'])) {
    $usuario_id = $_POST['usuario_id'];
    $usuario = obtenerUsuarioPorId($usuario_id);
    
    if ($usuario && $usuario['multa_actual'] > 0) {
        // Simular pago: poner multa a 0
        actualizarUsuario($usuario_id, ['multa_actual' => 0]);
        $mensaje = "Multa pagada con éxito. El usuario puede pedir prestado nuevamente.";
    } else {
        $error = "El usuario no tiene multas pendientes.";
    }
}

// ============================================
// LISTAR USUARIOS CON MULTAS
// ============================================
$usuarios = leerJSON(USUARIOS_FILE);
$usuarios_con_multa = [];
foreach ($usuarios as $usuario) {
    if ($usuario['multa_actual'] > 0) {
        $usuarios_con_multa[] = $usuario;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multas - Biblioteca</title>
</head>
<body>
    <header>
        <h1>💰 Consulta de Multas</h1>
        <nav>
            <a href="index.php">← Volver al inicio</a>
        </nav>
    </header>
    
    <main>
        <?php if ($mensaje): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0;">
                ✅ <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0;">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($usuarios_con_multa)): ?>
            <p>🎉 No hay usuarios con multas pendientes.</p>
        <?php else: ?>
            <h3>Usuarios con multas:</h3>
            <table border="1" cellpadding="8">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Multa actual</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios_con_multa as $usuario): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td><?php echo $usuario['email']; ?></td>
                            <td>$<?php echo $usuario['multa_actual']; ?></td>
                            <td>
                                <form action="multas.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                                    <button type="submit">Pagar multa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <div>
            <h3>📌 Política de multas:</h3>
            <ul>
                <li>Multa de $5 por día de retraso en la devolución.</li>
                <li>Los usuarios con multas pendientes no pueden solicitar nuevos préstamos.</li>
                <li>Al pagar la multa, el usuario queda habilitado nuevamente.</li>
            </ul>
        </div>
    </main>
</body>
</html>