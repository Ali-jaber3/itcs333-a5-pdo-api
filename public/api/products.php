<?php
declare(strict_types=1);

/**
 * ITCS333 A5 starter — implement the products CRUD API per README contract.
 * Use db() from src/db.php and PREPARED STATEMENTS for all queries.
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

// TODO: implement GET (list + ?id=), POST, PUT ?id=, DELETE ?id=
// Return the correct HTTP status codes and JSON per the contract.



// GET: List all products
if ($method === 'GET') {

    $stmt = $pdo->prepare(
        "SELECT * FROM products ORDER BY id"
    );

    $stmt->execute();

    $products = $stmt->fetchAll();

    http_response_code(200);

    echo json_encode($products);

    exit;
}


http_response_code(501);
echo json_encode(['error' => 'not implemented']);

