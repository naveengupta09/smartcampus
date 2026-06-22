<?php
// Grievance Status API (JSON Endpoint)
header('Content-Type: application/json');
require_once __DIR__ . '/config/config.php';

$refCode = trim($_GET['ref_code'] ?? '');

if (empty($refCode)) {
    echo json_encode(['found' => false]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT `is_resolved`, `admin_remark` FROM `grievances` WHERE `ref_code` = ? LIMIT 1");
    $stmt->execute([$refCode]);
    $grievance = $stmt->fetch();

    if ($grievance) {
        echo json_encode([
            'found' => true,
            'is_resolved' => (bool)$grievance['is_resolved'],
            'admin_remark' => $grievance['admin_remark']
        ]);
    } else {
        echo json_encode(['found' => false]);
    }
} catch (Exception $e) {
    echo json_encode(['found' => false, 'error' => $e->getMessage()]);
}
exit;
