<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

if (isset($_GET['id']) && !is_string($_GET['id'])) {
    http_response_code(404);
    echo json_encode(['error' => 'not found']);
    
    exit;
}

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




// POST: Create a new product
if ($method === 'POST' || $method === 'PUT') {


    // Check if the product exists
if ($method === 'PUT') {

    $id = $_GET['id'] ?? null;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");

    $stmt->execute([$id]);

    if ($stmt->fetch() === false) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        exit;
    }
}

    $data = json_decode(file_get_contents('php://input'),true );

    if (!is_array($data)) {
    $data = [];
}

// Validate product data
$errors = [];

$name = $data['name'] ?? null;
$price = $data['price'] ?? null;
$stock = array_key_exists('stock', $data ?? [])
    ? $data['stock'] : 0;

if (!is_string($name) || strlen(trim($name)) < 1 || mb_strlen($name) > 100) {$errors['name'] = 'Invalid name';}

if ((!is_int($price) && !is_float($price)) || $price < 0 || !is_finite((float)$price)) {
    $errors['price'] = 'Invalid price';}

if (!is_int($stock) || $stock < 0) {$errors['stock'] = 'Invalid stock';}

if (!empty($errors)) {
    http_response_code(422);

    echo json_encode(['error' => 'validation','fields' => $errors]);

    exit;
}


// PUT: Update a product
if ($method === 'PUT') {

    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?");

    $stmt->execute([$name, $price, $stock, $id]);

    http_response_code(200);
    echo json_encode(['id' => (int) $id,'name' => $name,'price' => $price,'stock' => $stock]);
    exit;
}

    $stmt = $pdo->prepare("INSERT INTO products (name,price,stock)  VALUES (?,?,?)" );
    $stmt->execute([$name, $price, $stock]);
    $id = (int) $pdo->lastInsertId();

    http_response_code(201);
    echo json_encode(['id' => $id,'name' => $name,'price' => $price,'stock' => $stock ]);
    exit;
}


// DELETE: Delete a product
if ($method === 'DELETE') {

    $id = $_GET['id'] ?? null;

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
        exit;
    }

    http_response_code(200);
    echo json_encode(['deleted' => true]);
    exit;
}



http_response_code(501);
echo json_encode(['error' => 'not implemented']);
