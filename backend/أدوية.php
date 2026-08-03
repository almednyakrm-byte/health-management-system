<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Validate and sanitize input data
if (empty($inputData)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input data']);
    exit;
}

// Define database table and columns
$tableName = 'أدوية';
$columns = ['id', 'name', 'description', 'price'];

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is logged in
    if (!$userID) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Prepare SELECT statement
    $stmt = $pdo->prepare("SELECT * FROM $tableName");
    $stmt->execute();

    // Fetch and return data
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!$userID) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate and sanitize input data
    $validatedData = [];
    foreach ($columns as $column) {
        if (isset($inputData[$column])) {
            $validatedData[$column] = filter_var($inputData[$column], FILTER_SANITIZE_STRING);
        }
    }

    // Prepare INSERT statement
    $stmt = $pdo->prepare("INSERT INTO $tableName (name, description, price) VALUES (:name, :description, :price)");
    $stmt->bindParam(':name', $validatedData['name']);
    $stmt->bindParam(':description', $validatedData['description']);
    $stmt->bindParam(':price', $validatedData['price']);

    // Execute INSERT statement
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Data inserted successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to insert data']);
        exit;
    }
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is logged in and has admin role
    if (!$userID || $userRole !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate and sanitize input data
    $validatedData = [];
    foreach ($columns as $column) {
        if (isset($inputData[$column])) {
            $validatedData[$column] = filter_var($inputData[$column], FILTER_SANITIZE_STRING);
        }
    }

    // Prepare UPDATE statement
    $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, description = :description, price = :price WHERE id = :id");
    $stmt->bindParam(':id', $validatedData['id']);
    $stmt->bindParam(':name', $validatedData['name']);
    $stmt->bindParam(':description', $validatedData['description']);
    $stmt->bindParam(':price', $validatedData['price']);

    // Execute UPDATE statement
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Data updated successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update data']);
        exit;
    }
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in and has admin role
    if (!$userID || $userRole !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate and sanitize input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare DELETE statement
    $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $inputData['id']);

    // Execute DELETE statement
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Data deleted successfully']);
        exit;
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete data']);
        exit;
    }
}