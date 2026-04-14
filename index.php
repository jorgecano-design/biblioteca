<?php
// Incluir funciones
include 'funciones.php';

// Inicializar datos si es la primera vez
inicializarDatos();

// Obtener listado de libros
$libros = leerJSON(LIBROS_FILE);

// Obtener préstamos activos
$prestamos_activos = obtenerTodosPrestamosActivos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Mini Biblioteca - Sistema de Préstamos</title>
    <!-- 
        ============================================
        INSTRUCCIONES CSS:
        ============================================
        Puedes añadir estilos para:
        - Barra de navegación
        - Tarjetas de libros
        - Tabla de préstamos activos
        - Botones de acción (Prestar, Devolver)
        - Indicador de disponibilidad (verde/rojo)
        - Mensajes de éxito/error
    -->
</head>
<body>
    <header>
        <h1>📚 Mini Biblioteca</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="prestar.php">Nuevo Préstamo</a>
            <a href="historial.php">Historial</a>
            <a href="multas.php">Consultar Multas</a>
        </nav>
    </header>
    
    <main>
        <!-- ============================================
             SECCIÓN: LIBROS DISPONIBLES
        ============================================ -->
        <section>
            <h2>📖 Catálogo de Libros</h2>
            
            <?php if (empty($libros)): ?>
                <p>No hay libros en el catálogo.</p>
            <?php else: ?>
                <div class="libros-grid">
                    <?php foreach ($libros as $libro): ?>
                        <div class="libro-card">
                            <h3><?php echo htmlspecialchars($libro['titulo']); ?></h3>
                            <p><strong>Autor:</strong> <?php echo htmlspecialchars($libro['autor']); ?></p>
                            <p><strong>Género:</strong> <?php echo htmlspecialchars($libro['genero']); ?></p>
                            <p><strong>Año:</strong> <?php echo $libro['año']; ?></p>
                            <p><strong>ISBN:</strong> <?php echo $libro['isbn']; ?></p>
                            <p>
                                <strong>Disponibilidad:</strong> 
                                <?php if ($libro['ejemplares_disponibles'] > 0): ?>
                                    <span style="color: green;">✅ <?php echo $libro['ejemplares_disponibles']; ?> ejemplares disponibles</span>
                                    <a href="prestar.php?libro_id=<?php echo $libro['id']; ?>">Prestar</a>
                                <?php else: ?>
                                    <span style="color: red;">❌ No disponible</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- ============================================
             SECCIÓN: PRÉSTAMOS ACTIVOS
        ============================================ -->
        <section>
            <h2>⏳ Préstamos Activos</h2>
            
            <?php if (empty($prestamos_activos)): ?>
                <p>No hay préstamos activos en este momento.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Libro</th>
                            <th>Usuario</th>
                            <th>Fecha Préstamo</th>
                            <th>Fecha Devolución Esperada</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamos_activos as $prestamo): ?>
                            <?php 
                            $libro = obtenerLibroPorId($prestamo['libro_id']);
                            $usuario = obtenerUsuarioPorId($prestamo['usuario_id']);
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                <td><?php echo formatearFecha($prestamo['fecha_prestamo']); ?></td>
                                <td><?php echo formatearFecha($prestamo['fecha_devolucion_esperada']); ?></td>
                                <td>
                                    <a href="devolver.php?id=<?php echo $prestamo['id']; ?>">Devolver</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
    
    <footer>
        <p>Mini Biblioteca - Sistema de Préstamos</p>
    </footer>
</body>
</html>