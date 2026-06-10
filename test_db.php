<?php
require_once __DIR__ . '/api/config.php';

// Intentar obtener conexión usando la función existente
try {
    $conn = getDBConnection();
    echo json_encode(['success' => true, 'message' => 'Conexión a la base de datos exitosa']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

?>
