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

// Define table name
$tableName = 'دفع';

// GET all records
if (isset($inputData['action']) && $inputData['action'] == 'get_all') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM $tableName");
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($records);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif (isset($inputData['action']) && $inputData['action'] == 'get_one') {
    // GET one record by ID
    try {
        $stmt = $pdo->prepare("SELECT * FROM $tableName WHERE id = :id");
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
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif (isset($inputData['action']) && $inputData['action'] == 'create') {
    // CREATE new record
    try {
        $stmt = $pdo->prepare("INSERT INTO $tableName (name, amount, user_id) VALUES (:name, :amount, :user_id)");
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':amount', $inputData['amount']);
        $stmt->bindParam(':user_id', $userID);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif (isset($inputData['action']) && $inputData['action'] == 'update') {
    // UPDATE existing record
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    try {
        $stmt = $pdo->prepare("UPDATE $tableName SET name = :name, amount = :amount WHERE id = :id");
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':amount', $inputData['amount']);
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif (isset($inputData['action']) && $inputData['action'] == 'delete') {
    // DELETE existing record
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    try {
        $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid action']);
}