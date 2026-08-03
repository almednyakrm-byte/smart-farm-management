<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin or owner
    if ($userRole == 'admin' || $userID == $inputData['id']) {
        try {
            // Prepare SQL query
            $stmt = $pdo->prepare('SELECT * FROM المزارع WHERE id = :id');
            $stmt->bindParam(':id', $inputData['id']);
            $stmt->execute();
            $data = $stmt->fetch();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($data);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate input data
    if (!isset($inputData['name']) || !isset($inputData['location'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $name = trim($inputData['name']);
    $location = trim($inputData['location']);

    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('INSERT INTO المزارع (name, location, created_by) VALUES (:name, :location, :created_by)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':created_by', $userID);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Farm created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin or owner
    if ($userRole == 'admin' || $userID == $inputData['id']) {
        // Validate input data
        if (!isset($inputData['name']) || !isset($inputData['location'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }

        // Sanitize input data
        $name = trim($inputData['name']);
        $location = trim($inputData['location']);

        try {
            // Prepare SQL query
            $stmt = $pdo->prepare('UPDATE المزارع SET name = :name, location = :location, updated_by = :updated_by WHERE id = :id');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':location', $location);
            $stmt->bindParam(':updated_by', $userID);
            $stmt->bindParam(':id', $inputData['id']);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Farm updated successfully'));
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin or owner
    if ($userRole == 'admin' || $userID == $inputData['id']) {
        try {
            // Prepare SQL query
            $stmt = $pdo->prepare('DELETE FROM المزارع WHERE id = :id');
            $stmt->bindParam(':id', $inputData['id']);
            $stmt->execute();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Farm deleted successfully'));
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(array('error' => 'Internal Server Error'));
        }
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
}