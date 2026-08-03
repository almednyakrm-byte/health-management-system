<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate and sanitize input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Prepare SQL query
$stmt = $pdo->prepare('
    SET NAMES utf8mb4;
    SET CHARACTER SET utf8mb4;
');

// Handle GET request
if (isset($inputData['id'])) {
    // Retrieve a single record by ID
    $stmt = $pdo->prepare('
        SELECT * FROM تسجيل WHERE id = :id
    ');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($record) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($record);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Record not found']);
    }
} elseif (isset($inputData['name']) && isset($inputData['description'])) {
    // Retrieve all records
    $stmt = $pdo->prepare('
        SELECT * FROM تسجيل
    ');
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
} else {
    // Handle POST request
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Insert new record
    $stmt = $pdo->prepare('
        INSERT INTO تسجيل (name, description) VALUES (:name, :description)
    ');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Record created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create record']);
    }
}

// Handle PUT request
if (isset($inputData['id']) && isset($inputData['name']) && isset($inputData['description'])) {
    // Update existing record
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $pdo->prepare('
        UPDATE تسجيل SET name = :name, description = :description WHERE id = :id
    ');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Record updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update record']);
    }
}

// Handle DELETE request
if (isset($inputData['id'])) {
    // Delete existing record
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    $stmt = $pdo->prepare('
        DELETE FROM تسجيل WHERE id = :id
    ');
    $stmt->bindParam(':id', $inputData['id']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Record deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete record']);
    }
}