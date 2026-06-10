<?php
$hosts = ['127.0.0.1', 'localhost'];
foreach ($hosts as $h) {
    echo "Testing $h\n";
    try {
        $pdo = new PDO(
            "mysql:host=$h;dbname=anton272_escuela_secundaria_tecnica_21;charset=utf8mb4",
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        echo "OK " . get_class($pdo) . "\n";
    } catch (PDOException $e) {
        echo "ERROR " . $e->getMessage() . "\n";
    }
}
