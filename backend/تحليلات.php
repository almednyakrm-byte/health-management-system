<?php

require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'];
$authenticated = $_SESSION['authenticated'];

// Check if user is authenticated and has admin role for edits/deletions
if (!$authenticated || ($userRole != 'admin' && $_SERVER['REQUEST_METHOD'] == 'PUT' || $_SERVER['REQUEST_METHOD'] == 'DELETE')) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request to retrieve all records
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Prepare SQL query to retrieve all records
        $stmt = $pdo->prepare('SELECT * FROM تحليلات');
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($records);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle POST request to create a new record
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validate input data
        if (!isset($inputData['field1']) || !isset($inputData['field2'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $field1 = htmlspecialchars($inputData['field1']);
        $field2 = htmlspecialchars($inputData['field2']);
        
        // Prepare SQL query to insert a new record
        $stmt = $pdo->prepare('INSERT INTO تحليلات (field1, field2) VALUES (:field1, :field2)');
        $stmt->bindParam(':field1', $field1);
        $stmt->bindParam(':field2', $field2);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle PUT request to update an existing record
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    try {
        // Validate input data
        if (!isset($inputData['id']) || !isset($inputData['field1']) || !isset($inputData['field2'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $id = htmlspecialchars($inputData['id']);
        $field1 = htmlspecialchars($inputData['field1']);
        $field2 = htmlspecialchars($inputData['field2']);
        
        // Prepare SQL query to update an existing record
        $stmt = $pdo->prepare('UPDATE تحليلات SET field1 = :field1, field2 = :field2 WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':field1', $field1);
        $stmt->bindParam(':field2', $field2);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Handle DELETE request to delete an existing record
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    try {
        // Validate input data
        if (!isset($inputData['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $id = htmlspecialchars($inputData['id']);
        
        // Prepare SQL query to delete an existing record
        $stmt = $pdo->prepare('DELETE FROM تحليلات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Return HTTP response with application/json Content-Type header
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Record deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Database error'));
    }
}

// Return HTTP response with application/json Content-Type header if no matching request method
http_response_code(405);
header('Content-Type: application/json');
echo json_encode(array('error' => 'Method not allowed'));