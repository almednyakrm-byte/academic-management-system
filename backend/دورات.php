<?php

require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get the user role
$user_role = $_SESSION['user_role'];

// Handle GET request
if ($method === 'GET') {
    // Validate the request
    $params = json_decode(file_get_contents('php://input'), true);
    if (!isset($params['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the ID
    $id = intval($params['id']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM دورات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch the result
    $result = $stmt->fetch();

    // Check if the result exists
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif ($method === 'POST') {
    // Validate the request
    $params = json_decode(file_get_contents('php://input'), true);
    if (!isset($params['name']) || !isset($params['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the input
    $name = trim($params['name']);
    $description = trim($params['description']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO دورات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Get the last inserted ID
    $id = $pdo->lastInsertId();

    // Return the created resource
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $id, 'name' => $name, 'description' => $description));
} elseif ($method === 'PUT') {
    // Validate the request
    $params = json_decode(file_get_contents('php://input'), true);
    if (!isset($params['id']) || !isset($params['name']) || !isset($params['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the input
    $id = intval($params['id']);
    $name = trim($params['name']);
    $description = trim($params['description']);

    // Check if the user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE دورات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Check if the update was successful
    if ($stmt->rowCount() === 1) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('id' => $id, 'name' => $name, 'description' => $description));
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif ($method === 'DELETE') {
    // Validate the request
    $params = json_decode(file_get_contents('php://input'), true);
    if (!isset($params['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the ID
    $id = intval($params['id']);

    // Check if the user is admin
    if ($user_role !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM دورات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Check if the delete was successful
    if ($stmt->rowCount() === 1) {
        http_response_code(204);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
}