<?php
require_once __DIR__ . '/../config/config.php';

try {
    $stmt = $pdo->query("DESCRIBE `settings`");
    $fields = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($fields);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
