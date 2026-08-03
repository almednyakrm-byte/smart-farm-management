<?php
require_once 'db.php';

// Get the user role from the session
$userRole = $_SESSION['userRole'];

// Check if the user is logged in
if (!isset($_SESSION['loggedIn'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get the input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if the user is admin to allow edit and delete operations
    if ($userRole == 'admin') {
        $stmt = $pdo->prepare('SELECT * FROM products_agricultural');
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($products);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM products_agricultural WHERE user_id = :user_id');
        $stmt->bindParam(':user_id', $_SESSION['userId']);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($products);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate the input data
    if (!isset($inputData['name']) || !isset($inputData['description']) || !isset($inputData['price'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the input data
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);
    $price = filter_var($inputData['price'], FILTER_SANITIZE_NUMBER_FLOAT);

    // Insert the data into the database
    $stmt = $pdo->prepare('INSERT INTO products_agricultural (name, description, price, user_id) VALUES (:name, :description, :price, :user_id)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':user_id', $_SESSION['userId']);
    $stmt->execute();

    // Return the inserted product
    $stmt = $pdo->prepare('SELECT * FROM products_agricultural WHERE id = :id');
    $stmt->bindParam(':id', $pdo->lastInsertId());
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode($product);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if the user is admin to allow edit operations
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate the input data
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description']) || !isset($inputData['price'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);
    $price = filter_var($inputData['price'], FILTER_SANITIZE_NUMBER_FLOAT);

    // Update the data in the database
    $stmt = $pdo->prepare('UPDATE products_agricultural SET name = :name, description = :description, price = :price WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->execute();

    // Return the updated product
    $stmt = $pdo->prepare('SELECT * FROM products_agricultural WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($product);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if the user is admin to allow delete operations
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate the input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete the data from the database
    $stmt = $pdo->prepare('DELETE FROM products_agricultural WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return a success message
    http_response_code(204);
    echo json_encode(array('message' => 'Product deleted successfully'));
}