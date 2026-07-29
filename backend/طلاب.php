<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get user role
$user_role = $_SESSION['user_role'];

// Check if user is admin
$is_admin = $user_role == 'admin';

// Get input data
$input_data = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (empty($input_data)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Define database table name
$table_name = 'طلاب';

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin for edit/deletion
    if ($is_admin) {
        // Get all records
        $stmt = $pdo->prepare("SELECT * FROM $table_name");
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($records);
    } else {
        // Get user's records
        $stmt = $pdo->prepare("SELECT * FROM $table_name WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $_SESSION['user_id']);
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($records);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate input data
    if (!isset($input_data['name']) || !isset($input_data['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $name = filter_var($input_data['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);

    // Insert record
    $stmt = $pdo->prepare("INSERT INTO $table_name (name, email, user_id) VALUES (:name, :email, :user_id)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(['message' => 'Record created successfully']);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin for edit
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input_data['id']) || !isset($input_data['name']) || !isset($input_data['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input_data['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input_data['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);

    // Update record
    $stmt = $pdo->prepare("UPDATE $table_name SET name = :name, email = :email WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(['message' => 'Record updated successfully']);
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin for deletion
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($input_data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input_data['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete record
    $stmt = $pdo->prepare("DELETE FROM $table_name WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(['message' => 'Record deleted successfully']);
}

// Set response headers
header('Content-Type: application/json');