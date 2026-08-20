<?php
/**
 * API для получения категорий фестиваля
 */

require_once '../includes/config.php';
header('Content-Type: application/json');

$festivalId = $_GET['festival_id'] ?? null;

if (!$festivalId) {
    http_response_code(400);
    echo json_encode(['error' => 'Festival ID required']);
    exit;
}

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare("SELECT id, name, age_group, style, duration_limit FROM categories WHERE festival_id = ?");
    $stmt->execute([$festivalId]);
    $categories = $stmt->fetchAll();
    
    echo json_encode($categories);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>
