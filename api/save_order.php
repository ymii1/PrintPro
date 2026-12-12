<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

// Catch the raw JSON stream from JavaScript
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON payload"]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO orders (project_name, category, quantity, total_price)
         VALUES (:project_name, :category, :quantity, :total_price)"
    );
    $stmt->execute([
        ':project_name' => $data['projectName'] ?? '',
        ':category'     => $data['category'] ?? '',
        ':quantity'     => (int) ($data['quantity'] ?? 0),
        ':total_price'  => $data['totalPrice'] ?? 0,
    ]);

    echo json_encode(["success" => true]);
} catch (\PDOException $e) {
    echo json_encode(["success" => false, "message" => "Query failed"]);
}
?>