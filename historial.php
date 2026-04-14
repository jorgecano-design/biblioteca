<?php
include 'funciones.php';
inicializarDatos();

// Obtener todos los préstamos (activos y devueltos)
$prestamos = leerJSON(PRESTAMOS_FILE);
// Ordenar por fecha de préstamo descendente
usort($prestamos, function($a, $b) {
    return strtotime($b['fecha_prestamo']) - strtotime($a['fecha_prestamo']);
});
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Préstamos - Biblioteca</title>
</head>
<body>
    <header>
        <h1>📜 Historial de Préstamos</h1>
        <nav>
            <a href="index.php">← Volver al inicio</a>
        </nav>
    </header>
    
    <main>
        <?php if (empty($prestamos)): ?>
            <p>No hay préstamos registrados.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Libro</th>
                        <th>Usuario</th>
                        <th>Fecha Préstamo</th>
                        <th>Fecha Esperada</th>
                        <th>Fecha Devolución</th>
                        <th>Estado</th>
                        <th>Multa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestamos as $prestamo): ?>
                        <?php 
                        $libro = obtenerLibroPorId($prestamo['libro_id']);
                        $usuario = obtenerUsuarioPorId($prestamo['usuario_id']);
                        $estado = $prestamo['devuelto'] ? 'Devuelto' : 'Activo';
                        $color = $prestamo['devuelto'] ? 'green' : 'orange';
                        ?>
                        <tr>
                            <td><?php echo $prestamo['id']; ?></td>
                            <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                            <td><?php echo formatearFecha($prestamo['fecha_prestamo']); ?></td>
                            <td><?php echo formatearFecha($prestamo['fecha_devolucion_esperada']); ?></td>
                            <td>
                                <?php echo $prestamo['fecha_devolucion_real'] ? formatearFecha($prestamo['fecha_devolucion_real']) : '—'; ?>
                            </td>
                            <td style="color: <?php echo $color; ?>;"><?php echo $estado; ?></td>
                            <td><?php echo $prestamo['multa'] > 0 ? '$' . $prestamo['multa'] : '—'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>