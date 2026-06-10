<?php
require_once 'api/config.php';

try {
    $conn = getDBConnection();
    
    echo "Grupos disponibles:\n";
    echo "===================\n";
    
    $stmt = $conn->query("SELECT id, nombre FROM grupo ORDER BY nombre ASC");
    $grupos = $stmt->fetchAll();
    
    foreach ($grupos as $grupo) {
        $groupId = $grupo['id'];
        
        // Contar alumnos en este grupo
        $countStmt = $conn->prepare("SELECT COUNT(*) FROM alumno WHERE grupo_id = ?");
        $countStmt->execute([$groupId]);
        $count = $countStmt->fetchColumn();
        
        echo "[ID: {$grupo['id']}] {$grupo['nombre']}: $count alumnos\n";
    }
    
    echo "\n\nDetalles de alumnos en cada grupo (primeros 5):\n";
    echo "=============================================\n";
    
    foreach ($grupos as $grupo) {
        $groupId = $grupo['id'];
        
        $stmt = $conn->prepare("
            SELECT a.id, a.nombres, a.apellidos, a.grupo_id, g.nombre AS grupo_nombre
            FROM alumno a
            LEFT JOIN grupo g ON g.id = a.grupo_id
            WHERE a.grupo_id = ?
            LIMIT 5
        ");
        $stmt->execute([$groupId]);
        $alumnos = $stmt->fetchAll();
        
        echo "\n{$grupo['nombre']} ({$groupId}):\n";
        foreach ($alumnos as $alumno) {
            echo "  - {$alumno['nombres']} {$alumno['apellidos']} (grupo_id: {$alumno['grupo_id']})\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
