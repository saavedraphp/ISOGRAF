<?php
/**
 * Página principal - Lista de clientes
 */
require_once 'config/config.php';
require_once 'src/Database.php';

// Inicializar la base de datos
$db = new Database();
$clientes = [];
$error = null;

try {
    // Consultar todos los clientes ordenados por fecha de creación
    $sql = "SELECT id, nombre, apellido, dni, telefono, estado, 
                   FORMAT(fecha_creacion, 'dd/MM/yyyy HH:mm:ss') as fecha_creacion,
                   FORMAT(fecha_edicion, 'dd/MM/yyyy HH:mm:ss') as fecha_edicion
            FROM clientes 
            ORDER BY fecha_creacion DESC";
    
    $clientes = $db->query($sql);
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo APP_NAME; ?></h1>
            <p class="subtitle">Demo con PHP puro y SQL Server</p>
        </header>

        <div class="actions">
            <button id="btnGenerar" class="btn btn-primary">
                ➕ Generar Cliente Aleatorio
            </button>
            <button id="btnRecargar" class="btn btn-secondary" onclick="location.reload()">
                🔄 Recargar Lista
            </button>
        </div>

        <div id="mensaje" class="mensaje"></div>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Fecha Creación</th>
                            <th>Fecha Edición</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($clientes)): ?>
                            <tr>
                                <td colspan="8" class="text-center">No hay clientes registrados</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['apellido']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['dni']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $cliente['estado'] ? 'activo' : 'inactivo'; ?>">
                                            <?php echo $cliente['estado'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($cliente['fecha_creacion']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['fecha_edicion']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="stats">
                <p>Total de clientes: <strong><?php echo count($clientes); ?></strong></p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Función para generar un cliente aleatorio
        document.getElementById('btnGenerar').addEventListener('click', function() {
            const btn = this;
            btn.disabled = true;
            btn.textContent = '⏳ Generando...';

            fetch('api/generate_client.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const mensajeDiv = document.getElementById('mensaje');
                
                if (data.success) {
                    mensajeDiv.className = 'mensaje mensaje-success';
                    mensajeDiv.textContent = '✓ ' + data.message;
                    
                    // Recargar la página después de 1 segundo
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    mensajeDiv.className = 'mensaje mensaje-error';
                    mensajeDiv.textContent = '✗ Error: ' + data.message;
                    btn.disabled = false;
                    btn.textContent = '➕ Generar Cliente Aleatorio';
                }
            })
            .catch(error => {
                const mensajeDiv = document.getElementById('mensaje');
                mensajeDiv.className = 'mensaje mensaje-error';
                mensajeDiv.textContent = '✗ Error de conexión: ' + error.message;
                btn.disabled = false;
                btn.textContent = '➕ Generar Cliente Aleatorio';
            });
        });
    </script>
</body>
</html>
