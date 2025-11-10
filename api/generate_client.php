<?php
/**
 * API para generar un cliente con datos aleatorios
 */
header('Content-Type: application/json; charset=utf-8');

require_once '../config/config.php';
require_once '../src/Database.php';

// Solo aceptar solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido. Use POST.'
    ]);
    exit;
}

/**
 * Función para generar un nombre aleatorio
 */
function generarNombreAleatorio() {
    $nombres = [
        'Juan', 'María', 'Carlos', 'Ana', 'Luis', 'Carmen', 'José',
        'Laura', 'Miguel', 'Sofia', 'Pedro', 'Elena', 'Diego', 'Lucía',
        'Javier', 'Isabel', 'Manuel', 'Patricia', 'Antonio', 'Marta'
    ];
    return $nombres[array_rand($nombres)];
}

/**
 * Función para generar un apellido aleatorio
 */
function generarApellidoAleatorio() {
    $apellidos = [
        'García', 'Rodríguez', 'Martínez', 'López', 'González', 'Pérez',
        'Sánchez', 'Ramírez', 'Torres', 'Flores', 'Rivera', 'Gómez',
        'Díaz', 'Cruz', 'Morales', 'Reyes', 'Gutiérrez', 'Ortiz', 'Mendoza', 'Silva'
    ];
    return $apellidos[array_rand($apellidos)];
}

/**
 * Función para generar un DNI aleatorio
 */
function generarDNIAleatorio() {
    // Generar 8 dígitos aleatorios
    return str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
}

/**
 * Función para generar un teléfono aleatorio
 */
function generarTelefonoAleatorio() {
    // Formato peruano: 9 dígitos empezando con 9
    return '9' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT);
}

/**
 * Función para generar un estado aleatorio
 */
function generarEstadoAleatorio() {
    // 80% activo, 20% inactivo
    return rand(1, 10) <= 8 ? 1 : 0;
}

try {
    $db = new Database();
    
    // Generar datos aleatorios
    $nombre = generarNombreAleatorio();
    $apellido = generarApellidoAleatorio();
    $dni = generarDNIAleatorio();
    $telefono = generarTelefonoAleatorio();
    $estado = generarEstadoAleatorio();
    
    // Verificar si el DNI ya existe (intentar hasta 5 veces)
    $intentos = 0;
    $maxIntentos = 5;
    $dniUnico = false;
    
    while (!$dniUnico && $intentos < $maxIntentos) {
        $sqlCheck = "SELECT COUNT(*) as total FROM clientes WHERE dni = ?";
        $result = $db->query($sqlCheck, [$dni]);
        
        if ($result[0]['total'] == 0) {
            $dniUnico = true;
        } else {
            $dni = generarDNIAleatorio();
            $intentos++;
        }
    }
    
    if (!$dniUnico) {
        throw new Exception('No se pudo generar un DNI único después de varios intentos');
    }
    
    // Insertar el nuevo cliente
    $sql = "INSERT INTO clientes (nombre, apellido, dni, telefono, estado) 
            VALUES (?, ?, ?, ?, ?)";
    
    $params = [$nombre, $apellido, $dni, $telefono, $estado];
    $resultado = $db->execute($sql, $params);
    
    if ($resultado) {
        $id = $db->lastInsertId();
        
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => "Cliente generado exitosamente: {$nombre} {$apellido}",
            'data' => [
                'id' => $id,
                'nombre' => $nombre,
                'apellido' => $apellido,
                'dni' => $dni,
                'telefono' => $telefono,
                'estado' => $estado
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        throw new Exception('No se pudo insertar el cliente');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
