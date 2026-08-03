<?php

// Import database connection settings
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data from JSON payload or POST request
$input = json_decode(file_get_contents('php://input'), true);
if (empty($input)) {
    $input = $_POST;
}

// Define table name and columns
$table_name = 'مرفق';
$columns = array('id', 'name', 'description');

// Define validation rules
$validation_rules = array(
    'name' => array('required' => true, 'max_length' => 255),
    'description' => array('max_length' => 1000)
);

// Validate input data
foreach ($validation_rules as $field => $rules) {
    if (isset($input[$field])) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        if (isset($rules['max_length']) && strlen($input[$field]) > $rules['max_length']) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
    }
}

// Sanitize input data
foreach ($columns as $field) {
    if (isset($input[$field])) {
        $input[$field] = htmlspecialchars($input[$field]);
    }
}

// Handle CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Retrieve all records
        $stmt = $pdo->prepare("SELECT * FROM $table_name");
        $stmt->execute();
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($records);
        break;
    case 'POST':
        // Insert new record
        $stmt = $pdo->prepare("INSERT INTO $table_name (name, description) VALUES (:name, :description)");
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':description', $input['description']);
        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(array('message' => 'Record created successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to create record'));
        }
        break;
    case 'PUT':
        // Update existing record
        if (!isset($input['id']) || !ctype_digit($input['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        $stmt = $pdo->prepare("UPDATE $table_name SET name = :name, description = :description WHERE id = :id");
        $stmt->bindParam(':id', $input['id']);
        $stmt->bindParam(':name', $input['name']);
        $stmt->bindParam(':description', $input['description']);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Record updated successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to update record'));
        }
        break;
    case 'DELETE':
        // Delete existing record
        if (!isset($input['id']) || !ctype_digit($input['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
        if ($_SESSION['user_role'] != 'admin') {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden'));
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM $table_name WHERE id = :id");
        $stmt->bindParam(':id', $input['id']);
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(array('message' => 'Record deleted successfully'));
        } else {
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to delete record'));
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
        break;
}

// Set response headers
header('Content-Type: application/json');