<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'get',
    '/post' => 'post',
    '/put' => 'put',
    '/delete' => 'delete'
);

// Define allowed roles for each route
$allowedRoles = array(
    '/get' => array('user'),
    '/post' => array('user'),
    '/put' => array('admin'),
    '/delete' => array('admin')
);

// Check if user has permission to access the route
foreach ($routes as $route => $method) {
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], $route) !== false) {
        if (!in_array($_SESSION['user_role'], $allowedRoles[$route])) {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden access'));
            exit;
        }
    }
}

// Process request
if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/get') !== false) {
    get();
} elseif (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/post') !== false) {
    post();
} elseif (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/put') !== false) {
    put();
} elseif (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/delete') !== false) {
    delete();
}

// Functions
function get() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM الزراعون");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($rows);
}

function post() {
    global $pdo;
    // Validate input
    if (!isset($input['name']) || !isset($input['email'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    
    // Prepare SQL query
    $stmt = $pdo->prepare("INSERT INTO الزراعون (name, email) VALUES (:name, :email)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    
    // Execute query
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Resource created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to create resource'));
    }
}

function put() {
    global $pdo;
    // Validate input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['email'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $id = htmlspecialchars($input['id']);
    $name = htmlspecialchars($input['name']);
    $email = htmlspecialchars($input['email']);
    
    // Prepare SQL query
    $stmt = $pdo->prepare("UPDATE الزراعون SET name = :name, email = :email WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    
    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Resource updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to update resource'));
    }
}

function delete() {
    global $pdo;
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid input'));
        exit;
    }
    
    // Sanitize input
    $id = htmlspecialchars($input['id']);
    
    // Prepare SQL query
    $stmt = $pdo->prepare("DELETE FROM الزراعون WHERE id = :id");
    $stmt->bindParam(':id', $id);
    
    // Execute query
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Resource deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to delete resource'));
    }
}

?>