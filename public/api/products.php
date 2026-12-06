<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {

    // GET: Single product
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);

        $product = $stmt->fetch();

        if ($product === false) {
            http_response_code(404);
            echo json_encode(['error' => 'not found']);
            exit;
        }

        http_response_code(200);
        echo json_encode($product);
        exit;
    }

    // GET: All products
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id");

    $stmt->execute();
    $products = $stmt->fetchAll();
    http_response_code(200);
    echo json_encode($products);
    exit;
}

http_response_code(501);
echo json_encode(['error' => 'not implemented']);
