<?php
include 'funciones.php';
inicializarDatos();

$mensaje = '';
$error = '';

// ============================================
// OBTENER ID DEL PRÉSTAMO A DEVOLVER
// ============================================
$prestamo_id = $_GET['id'] ?? 0;

if (!$prestamo_id) {
    header('Location: index.php');
    exit;
}

// Buscar el préstamo
$prestamos = leerJSON(PRESTAMOS_FILE);
$prestamo = null;
foreach ($prestamos as $p) {
    if ($p['id'] == $prestamo_id && !$p['devuelto']) {
        $prestamo = $p;
        break;
    }
}

if (!$prestamo) {
    $error = 'Préstamo no encontrado o ya fue devuelto.';
} else {
    $libro = obtenerLibroPorId($prestamo['libro_id']);
    $usuario = obtenerUsuarioPorId($prestamo['usuario_id']);
}

// ============================================
// PROCESAR DEVOLUCIÓN (confirmación)
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmar'])) {
    $fecha_devolucion = date('Y-m-d');
    $multa = devolverLibro($prestamo_id, $fecha_devolucion);
    
    if ($multa > 0) {
        $mensaje = "Libro devuelto con retraso. Multa generada: $$multa. Se ha agregado a la cuenta del usuario.";
    } else {
        $mensaje = "Libro devuelto en fecha. ¡Gracias!";
    }
    
    // Redirigir después de unos segundos (o simplemente mostrar mensaje)
    header('refresh:3;url=index.php');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devolver Libro - Biblioteca</title>
</head>
<body>
    <header>
        <h1>📚 Devolver Libro</h1>
        <nav>
            <a href="index.php">← Volver al inicio</a>
        </nav>
    </header>
    
    <main>
        <?php if ($mensaje): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0;">
                ✅ <?php echo $mensaje; ?>
            </div>
            <p>Redirigiendo al inicio...</p>
        <?php elseif ($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0;">
                ❌ <?php echo $error; ?>
            </div>
            <a href="index.php">Volver al inicio</a>
        <?php else: ?>
            <div>
                <h3>Confirmar devolución</h3>
                <p><strong>Libro:</strong> <?php echo htmlspecialchars($libro['titulo']); ?></p>
                <p><strong>Usuario:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
                <p><strong>Fecha préstamo:</strong> <?php echo formatearFecha($prestamo['fecha_prestamo']); ?></p>
                <p><strong>Fecha devolución esperada:</strong> <?php echo formatearFecha($prestamo['fecha_devolucion_esperada']); ?></p>
                <p><strong>Fecha actual:</strong> <?php echo date('d/m/Y'); ?></p>
                
                <?php
                // Calcular si hay retraso
                $esperada = new DateTime($prestamo['fecha_devolucion_esperada']);
                $hoy = new DateTime();
                if ($hoy > $esperada) {
                    $dias = $hoy->diff($esperada)->days;
                    $multa_calculada = $dias * 5;
                    echo "<p style='color: red;'>⚠️ Hay un retraso de $días días. Se generará una multa de $$multa_calculada.</p>";
                } else {
                    echo "<p style='color: green;'>✅ El libro se devuelve a tiempo. Sin multa.</p>";
                }
                ?>
                
                <form action="devolver.php?id=<?php echo $prestamo_id; ?>" method="POST">
                    <button type="submit" name="confirmar">Confirmar devolución</button>
                    <a href="index.php">Cancelar</a>
                </form>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>