<?php
require_once 'api/config.php';

try {
    $conn = getDBConnection();
    
    echo "=== CONSOLIDANDO GRUPOS DUPLICADOS ===\n\n";
    
    // Obtener todos los grupos agrupados por nombre
    $stmt = $conn->query("SELECT nombre, COUNT(*) as count FROM grupo GROUP BY nombre HAVING count > 1 ORDER BY nombre");
    $gruposDuplicados = $stmt->fetchAll();
    
    echo "Grupos duplicados encontrados: " . count($gruposDuplicados) . "\n\n";
    
    foreach ($gruposDuplicados as $grupo) {
        echo "Procesando grupo '{$grupo['nombre']}':\n";
        
        // Obtener todos los IDs de este grupo
        $stmtIds = $conn->prepare("SELECT id, nombre FROM grupo WHERE nombre = ? ORDER BY id");
        $stmtIds->execute([$grupo['nombre']]);
        $ids = $stmtIds->fetchAll();
        
        // El primero será el grupo "maestro"
        $groupIdMaestro = $ids[0]['id'];
        echo "  Grupo maestro: ID $groupIdMaestro\n";
        
        // Los demás serán grupos que se van a eliminar
        for ($i = 1; $i < count($ids); $i++) {
            $groupIdDuplicado = $ids[$i]['id'];
            
            // Contar alumnos en el grupo duplicado
            $countStmt = $conn->prepare("SELECT COUNT(*) FROM alumno WHERE grupo_id = ?");
            $countStmt->execute([$groupIdDuplicado]);
            $countAlumnos = $countStmt->fetchColumn();
            
            echo "  Grupo duplicado: ID $groupIdDuplicado ($countAlumnos alumnos)\n";
            
            if ($countAlumnos > 0) {
                // Reasignar alumnos al grupo maestro
                $updateStmt = $conn->prepare("UPDATE alumno SET grupo_id = ? WHERE grupo_id = ?");
                $updateStmt->execute([$groupIdMaestro, $groupIdDuplicado]);
                echo "    ✓ Reasignados $countAlumnos alumnos al grupo maestro\n";
            }
            
            // Actualizar referencias en alumno_materia
            try {
                $updateAMStmt = $conn->prepare("UPDATE alumno_materia SET grupo_id = ? WHERE grupo_id = ?");
                $updateAMStmt->execute([$groupIdMaestro, $groupIdDuplicado]);
                $countAM = $updateAMStmt->rowCount();
                if ($countAM > 0) {
                    echo "    ✓ Actualizadas $countAM referencias en alumno_materia\n";
                }
            } catch (Exception $e) {
                echo "    ⚠ No se pudieron actualizar referencias en alumno_materia: " . $e->getMessage() . "\n";
            }
            
            // Actualizar referencias en maestro_materia_horario
            try {
                $updateMMHStmt = $conn->prepare("UPDATE maestro_materia_horario SET grupo_id = ? WHERE grupo_id = ?");
                $updateMMHStmt->execute([$groupIdMaestro, $groupIdDuplicado]);
                $countMMH = $updateMMHStmt->rowCount();
                if ($countMMH > 0) {
                    echo "    ✓ Actualizadas $countMMH referencias en maestro_materia_horario\n";
                }
            } catch (Exception $e) {
                echo "    ⚠ No se pudieron actualizar referencias en maestro_materia_horario: " . $e->getMessage() . "\n";
            }
            
            // Eliminar el grupo duplicado
            $deleteStmt = $conn->prepare("DELETE FROM grupo WHERE id = ?");
            $deleteStmt->execute([$groupIdDuplicado]);
            echo "    ✓ Grupo duplicado eliminado\n";
        }
        
        echo "\n";
    }
    
    echo "=== RESUMEN FINAL ===\n\n";
    
    // Mostrar distribución final
    $distribucionStmt = $conn->query("
        SELECT g.nombre, COUNT(a.id) as total_alumnos
        FROM grupo g
        LEFT JOIN alumno a ON a.grupo_id = g.id
        WHERE g.nombre IN ('1A', '1B', '1C', '1D', '1E', '1F', '2A', '2B', '2C', '2D', '2E', '2F')
        GROUP BY g.id, g.nombre
        ORDER BY g.nombre
    ");
    $distribucion = $distribucionStmt->fetchAll();
    
    echo "Distribución de alumnos por grupo:\n";
    foreach ($distribucion as $row) {
        echo "  {$row['nombre']}: {$row['total_alumnos']} alumnos\n";
    }
    
    echo "\n✓ CONSOLIDACIÓN COMPLETADA EXITOSAMENTE\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
    exit(1);
}
?>
