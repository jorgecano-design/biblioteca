<?php
// ============================================
// FUNCIONES PARA MANEJAR LA BIBLIOTECA
// ============================================

// ============================================
// RUTAS DE LOS ARCHIVOS JSON
// ============================================
define('LIBROS_FILE', 'datos/libros.json');
define('USUARIOS_FILE', 'datos/usuarios.json');
define('PRESTAMOS_FILE', 'datos/prestamos.json');

// ============================================
// FUNCIÓN PARA LEER DATOS DE UN ARCHIVO JSON
// ============================================
function leerJSON($archivo) {
    // Si el archivo no existe, devolvemos un array vacío
    if (!file_exists($archivo)) {
        return [];
    }
    
    // Leemos el contenido del archivo
    $contenido = file_get_contents($archivo);
    
    // Convertimos de JSON a array PHP
    // true significa que queremos un array asociativo
    $datos = json_decode($contenido, true);
    
    // Si hubo error en el JSON o está vacío, devolvemos array vacío
    return is_array($datos) ? $datos : [];
}

// ============================================
// FUNCIÓN PARA GUARDAR DATOS EN UN ARCHIVO JSON
// ============================================
function guardarJSON($archivo, $datos) {
    // Convertimos el array PHP a JSON con formato legible
    $json = json_encode($datos, JSON_PRETTY_PRINT);
    
    // Guardamos en el archivo
    file_put_contents($archivo, $json);
}

// ============================================
// INICIALIZAR DATOS DE EJEMPLO (si están vacíos)
// ============================================
function inicializarDatos() {
    // ========================================
    // LIBROS DE EJEMPLO
    // ========================================
    $libros = leerJSON(LIBROS_FILE);
    if (empty($libros)) {
        $libros = [
            [
                'id' => 1,
                'titulo' => 'Cien años de soledad',
                'autor' => 'Gabriel García Márquez',
                'genero' => 'Realismo mágico',
                'isbn' => '978-84-376-0494-7',
                'año' => 1967,
                'ejemplares_total' => 3,   // Cantidad total de ejemplares
                'ejemplares_disponibles' => 3, // Cuántos están disponibles
                'imagen' => '' // Puede ser URL o dejar vacío
            ],
            [
                'id' => 2,
                'titulo' => 'El Principito',
                'autor' => 'Antoine de Saint-Exupéry',
                'genero' => 'Infantil/Filosófico',
                'isbn' => '978-84-376-0494-8',
                'año' => 1943,
                'ejemplares_total' => 5,
                'ejemplares_disponibles' => 5,
                'imagen' => ''
            ],
            [
                'id' => 3,
                'titulo' => '1984',
                'autor' => 'George Orwell',
                'genero' => 'Ciencia ficción',
                'isbn' => '978-84-376-0494-9',
                'año' => 1949,
                'ejemplares_total' => 4,
                'ejemplares_disponibles' => 4,
                'imagen' => ''
            ],
            [
                'id' => 4,
                'titulo' => 'Don Quijote de la Mancha',
                'autor' => 'Miguel de Cervantes',
                'genero' => 'Clásico',
                'isbn' => '978-84-376-0495-0',
                'año' => 1605,
                'ejemplares_total' => 2,
                'ejemplares_disponibles' => 2,
                'imagen' => ''
            ],
            [
                'id' => 5,
                'titulo' => 'Harry Potter y la piedra filosofal',
                'autor' => 'J.K. Rowling',
                'genero' => 'Fantasía',
                'isbn' => '978-84-376-0495-1',
                'año' => 1997,
                'ejemplares_total' => 6,
                'ejemplares_disponibles' => 6,
                'imagen' => ''
            ]
        ];
        guardarJSON(LIBROS_FILE, $libros);
    }
    
    // ========================================
    // USUARIOS DE EJEMPLO
    // ========================================
    $usuarios = leerJSON(USUARIOS_FILE);
    if (empty($usuarios)) {
        $usuarios = [
            [
                'id' => 1,
                'nombre' => 'Ana López',
                'email' => 'ana@email.com',
                'telefono' => '555-1234',
                'multa_actual' => 0,     // Multa acumulada en pesos
                'activo' => true
            ],
            [
                'id' => 2,
                'nombre' => 'Carlos Ruiz',
                'email' => 'carlos@email.com',
                'telefono' => '555-5678',
                'multa_actual' => 0,
                'activo' => true
            ],
            [
                'id' => 3,
                'nombre' => 'María González',
                'email' => 'maria@email.com',
                'telefono' => '555-9012',
                'multa_actual' => 0,
                'activo' => true
            ]
        ];
        guardarJSON(USUARIOS_FILE, $usuarios);
    }
    
    // ========================================
    // PRÉSTAMOS ACTIVOS (inicialmente vacíos)
    // ========================================
    $prestamos = leerJSON(PRESTAMOS_FILE);
    if (empty($prestamos)) {
        $prestamos = []; // Sin préstamos al inicio
        guardarJSON(PRESTAMOS_FILE, $prestamos);
    }
}

// ============================================
// OBTENER LIBRO POR ID
// ============================================
function obtenerLibroPorId($id) {
    $libros = leerJSON(LIBROS_FILE);
    foreach ($libros as $libro) {
        if ($libro['id'] == $id) {
            return $libro;
        }
    }
    return null;
}

// ============================================
// OBTENER USUARIO POR ID
// ============================================
function obtenerUsuarioPorId($id) {
    $usuarios = leerJSON(USUARIOS_FILE);
    foreach ($usuarios as $usuario) {
        if ($usuario['id'] == $id) {
            return $usuario;
        }
    }
    return null;
}

// ============================================
// ACTUALIZAR LIBRO (cambiar disponibilidad)
// ============================================
function actualizarLibro($id, $nuevosDatos) {
    $libros = leerJSON(LIBROS_FILE);
    foreach ($libros as $i => $libro) {
        if ($libro['id'] == $id) {
            $libros[$i] = array_merge($libro, $nuevosDatos);
            break;
        }
    }
    guardarJSON(LIBROS_FILE, $libros);
}

// ============================================
// ACTUALIZAR USUARIO (para multas)
// ============================================
function actualizarUsuario($id, $nuevosDatos) {
    $usuarios = leerJSON(USUARIOS_FILE);
    foreach ($usuarios as $i => $usuario) {
        if ($usuario['id'] == $id) {
            $usuarios[$i] = array_merge($usuario, $nuevosDatos);
            break;
        }
    }
    guardarJSON(USUARIOS_FILE, $usuarios);
}

// ============================================
// REGISTRAR PRÉSTAMO
// ============================================
function registrarPrestamo($libro_id, $usuario_id, $fecha_prestamo, $fecha_devolucion_esperada) {
    $prestamos = leerJSON(PRESTAMOS_FILE);
    
    // Obtener el siguiente ID para el préstamo
    $nuevo_id = count($prestamos) + 1;
    
    // Crear registro de préstamo
    $prestamo = [
        'id' => $nuevo_id,
        'libro_id' => $libro_id,
        'usuario_id' => $usuario_id,
        'fecha_prestamo' => $fecha_prestamo,
        'fecha_devolucion_esperada' => $fecha_devolucion_esperada,
        'fecha_devolucion_real' => null,
        'devuelto' => false,
        'multa' => 0
    ];
    
    $prestamos[] = $prestamo;
    guardarJSON(PRESTAMOS_FILE, $prestamos);
    
    return $nuevo_id;
}

// ============================================
// DEVOLVER LIBRO Y CALCULAR MULTA
// ============================================
function devolverLibro($prestamo_id, $fecha_devolucion_real) {
    $prestamos = leerJSON(PRESTAMOS_FILE);
    $multa = 0;
    $encontrado = false;
    
    foreach ($prestamos as $i => $prestamo) {
        if ($prestamo['id'] == $prestamo_id && !$prestamo['devuelto']) {
            // Actualizar fecha de devolución real
            $prestamos[$i]['fecha_devolucion_real'] = $fecha_devolucion_real;
            $prestamos[$i]['devuelto'] = true;
            
            // Calcular multa (si se pasó de la fecha esperada)
            $esperada = new DateTime($prestamo['fecha_devolucion_esperada']);
            $real = new DateTime($fecha_devolucion_real);
            
            if ($real > $esperada) {
                $dias_retraso = $real->diff($esperada)->days;
                $multa = $dias_retraso * 5; // $5 por día de retraso
                $prestamos[$i]['multa'] = $multa;
                
                // Aplicar multa al usuario
                $usuario = obtenerUsuarioPorId($prestamo['usuario_id']);
                $nueva_multa = $usuario['multa_actual'] + $multa;
                actualizarUsuario($prestamo['usuario_id'], ['multa_actual' => $nueva_multa]);
            }
            
            // Incrementar disponibilidad del libro
            $libro = obtenerLibroPorId($prestamo['libro_id']);
            $nuevos_ejemplares = $libro['ejemplares_disponibles'] + 1;
            actualizarLibro($prestamo['libro_id'], ['ejemplares_disponibles' => $nuevos_ejemplares]);
            
            $encontrado = true;
            break;
        }
    }
    
    if ($encontrado) {
        guardarJSON(PRESTAMOS_FILE, $prestamos);
    }
    
    return $multa;
}

// ============================================
// OBTENER PRÉSTAMOS ACTIVOS DE UN USUARIO
// ============================================
function obtenerPrestamosActivosPorUsuario($usuario_id) {
    $prestamos = leerJSON(PRESTAMOS_FILE);
    $activos = [];
    foreach ($prestamos as $prestamo) {
        if ($prestamo['usuario_id'] == $usuario_id && !$prestamo['devuelto']) {
            $activos[] = $prestamo;
        }
    }
    return $activos;
}

// ============================================
// OBTENER TODOS LOS PRÉSTAMOS ACTIVOS
// ============================================
function obtenerTodosPrestamosActivos() {
    $prestamos = leerJSON(PRESTAMOS_FILE);
    $activos = [];
    foreach ($prestamos as $prestamo) {
        if (!$prestamo['devuelto']) {
            $activos[] = $prestamo;
        }
    }
    return $activos;
}

// ============================================
// OBTENER PRÉSTAMOS POR LIBRO
// ============================================
function obtenerPrestamosPorLibro($libro_id) {
    $prestamos = leerJSON(PRESTAMOS_FILE);
    $resultado = [];
    foreach ($prestamos as $prestamo) {
        if ($prestamo['libro_id'] == $libro_id) {
            $resultado[] = $prestamo;
        }
    }
    return $resultado;
}

// ============================================
// VERIFICAR SI UN LIBRO ESTÁ DISPONIBLE
// ============================================
function libroDisponible($libro_id) {
    $libro = obtenerLibroPorId($libro_id);
    if (!$libro) return false;
    return $libro['ejemplares_disponibles'] > 0;
}

// ============================================
// FORMATEAR FECHA PARA MOSTRAR
// ============================================
function formatearFecha($fecha) {
    $date = new DateTime($fecha);
    return $date->format('d/m/Y');
}
?>