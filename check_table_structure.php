<?php
require_once 'api/config.php';

try {
    $conn = getDBConnection();
    $stmt = $conn->query('DESCRIBE alumno');
    $rows = $stmt->fetchAll();
    
    echo "Estructura de tabla 'alumno':\n";
    echo "================================\n";
    foreach($rows as $row) {
        echo $row['Field'] . " - " . $row['Type'] . " - " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
    }
    
    echo "\n\nTotal de alumnos sin grupo:\n";
    $countStmt = $conn->query("SELECT COUNT(*) FROM alumno WHERE grupo_id IS NULL");
    $count = $countStmt->fetchColumn();
    echo "Alumnos sin grupo: $count\n";
    
    echo "\nTotal de alumnos con grupo:\n";
    $countWithGroup = $conn->query("SELECT COUNT(*) FROM alumno WHERE grupo_id IS NOT NULL");
    $countWG = $countWithGroup->fetchColumn();
    echo "Alumnos con grupo: $countWG\n";
    
    echo "\nTotal de alumnos en base de datos:\n";
    $totalStmt = $conn->query("SELECT COUNT(*) FROM alumno");
    $total = $totalStmt->fetchColumn();
    echo "Total alumnos: $total\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
