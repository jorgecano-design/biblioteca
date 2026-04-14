<?php
include 'funciones.php';
inicializarDatos();

// ============================================
// PROCESAR FORMULARIO DE PRÉSTAMO
// ============================================
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $libro_id = $_POST['libro_id'] ?? 0;
    $usuario_id = $_POST['usuario_id'] ?? 0;
    
    // Validar que el libro exista y esté disponible
    $libro = obtenerLibroPorId($libro_id);
    if (!$libro) {
        $error = 'El libro no existe.';
    } elseif ($libro['ejemplares_disponibles'] <= 0) {
        $error = 'No hay ejemplares disponibles de este libro.';
    }
    
    // Validar usuario
    $usuario = obtenerUsuarioPorId($usuario_id);
    if (!$usuario) {
        $error = 'El usuario no existe.';
    } elseif ($usuario['multa_actual'] > 0) {
        $error = 'El usuario tiene una multa pendiente. No puede pedir prestado.';
    }
    
    // Si no hay errores, registrar préstamo
    if (empty($error)) {
        // Fechas: préstamo hoy, devolución esperada en 14 días
        $fecha_prestamo = date('Y-m-d');
        $fecha_devolucion = date('Y-m-d', strtotime('+14 days'));
        
        // Registrar préstamo
        $prestamo_id = registrarPrestamo($libro_id, $usuario_id, $fecha_prestamo, $fecha_devolucion);
        
        // Reducir disponibilidad del libro
        $nueva_disponibilidad = $libro['ejemplares_disponibles'] - 1;
        actualizarLibro($libro_id, ['ejemplares_disponibles' => $nueva_disponibilidad]);
        
        $mensaje = "Préstamo registrado con éxito. Fecha de devolución: " . formatearFecha($fecha_devolucion);
    }
}

// ============================================
// OBTENER LISTAS PARA LOS SELECTORES
// ============================================
$libros = leerJSON(LIBROS_FILE);
$usuarios = leerJSON(USUARIOS_FILE);

// Si viene por GET con libro_id seleccionado, lo preseleccionamos
$libro_seleccionado = $_GET['libro_id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Préstamo - Biblioteca</title>
</head>
<body>
    <header>
        <h1>📚 Nuevo Préstamo</h1>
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
        
        <form action="prestar.php" method="POST">
            <div>
                <label for="libro_id">Seleccionar libro:</label>
                <select name="libro_id" id="libro_id" required>
                    <option value="">-- Elige un libro --</option>
                    <?php foreach ($libros as $libro): ?>
                        <option value="<?php echo $libro['id']; ?>" 
                            <?php echo ($libro_seleccionado == $libro['id']) ? 'selected' : ''; ?>
                            <?php echo ($libro['ejemplares_disponibles'] <= 0) ? 'disabled' : ''; ?>>
                            <?php echo htmlspecialchars($libro['titulo']); ?> 
                            (<?php echo $libro['ejemplares_disponibles']; ?> disponibles)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="usuario_id">Seleccionar usuario:</label>
                <select name="usuario_id" id="usuario_id" required>
                    <option value="">-- Elige un usuario --</option>
                    <?php foreach ($usuarios as $usuario): ?>
                        <option value="<?php echo $usuario['id']; ?>">
                            <?php echo htmlspecialchars($usuario['nombre']); ?> 
                            (Email: <?php echo $usuario['email']; ?>)
                            <?php if ($usuario['multa_actual'] > 0): ?>
                                - Multa: $<?php echo $usuario['multa_actual']; ?>
                            <?php endif; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit">Registrar Préstamo</button>
        </form>
        
        <div>
            <h3>📌 Reglas de préstamo:</h3>
            <ul>
                <li>El préstamo tiene una duración de 14 días.</li>
                <li>La multa por día de retraso es de $5.</li>
                <li>Los usuarios con multas pendientes no pueden pedir prestado.</li>
            </ul>
        </div>
    </main>
</body>
</html>