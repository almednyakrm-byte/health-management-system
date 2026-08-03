<?php

// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    $action = $_POST['action'];

    // Check if the user is trying to register
    if ($action == 'register') {
        // Check if the required fields are present
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Check if the username and email are not empty
            if (!empty($username) && !empty($email)) {
                // Check if the password is at least 8 characters long
                if (strlen($password) >= 8) {
                    // Check if the username and email are valid
                    if (preg_match('/^[a-zA-Z0-9]+$/', $username) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        // Prepare the SQL query to check if the username or email already exists
                        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
                        $stmt->bindParam(':username', $username);
                        $stmt->bindParam(':email', $email);
                        $stmt->execute();
                        $result = $stmt->fetch();

                        // If the username or email already exists, return an error message
                        if ($result) {
                            $response = array(
                                'status' => 'error',
                                'message' => 'Username or email already exists'
                            );
                            echo json_encode($response);
                            exit;
                        }

                        // Hash the password using password_hash()
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                        // Prepare the SQL query to insert the new user
                        $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
                        $stmt->bindParam(':username', $username);
                        $stmt->bindParam(':email', $email);
                        $stmt->bindParam(':password', $hashed_password);
                        $stmt->execute();

                        // Return a success message with the new user's details
                        $user_id = $db->lastInsertId();
                        $username = $_POST['username'];
                        $response = array(
                            'status' => 'registered',
                            'user_id' => $user_id,
                            'username' => $username
                        );
                        echo json_encode($response);
                        exit;
                    } else {
                        // If the username or email is invalid, return an error message
                        $response = array(
                            'status' => 'error',
                            'message' => 'Invalid username or email'
                        );
                        echo json_encode($response);
                        exit;
                    }
                } else {
                    // If the password is too short, return an error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Password must be at least 8 characters long'
                    );
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username or email is empty, return an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Username and email are required'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the required fields are not present, return an error message
            $response = array(
                'status' => 'error',
                'message' => 'Required fields are missing'
            );
            echo json_encode($response);
            exit;
        }
    }

    // Check if the user is trying to login
    elseif ($action == 'login') {
        // Check if the required fields are present
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Check if the username is not empty
            if (!empty($username)) {
                // Prepare the SQL query to check if the username exists
                $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
                $stmt->bindParam(':username', $username);
                $stmt->execute();
                $result = $stmt->fetch();

                // If the username does not exist, return an error message
                if (!$result) {
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid username or password'
                    );
                    echo json_encode($response);
                    exit;
                }

                // Hash the password using password_hash()
                $hashed_password = $result['password'];

                // Check if the password is correct using password_verify()
                if (password_verify($password, $hashed_password)) {
                    // Return a success message with the user's details
                    $user_id = $result['id'];
                    $username = $result['username'];
                    $response = array(
                        'status' => 'logged_in',
                        'user_id' => $user_id,
                        'username' => $username
                    );
                    echo json_encode($response);
                    exit;
                } else {
                    // If the password is incorrect, return an error message
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid username or password'
                    );
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username is empty, return an error message
                $response = array(
                    'status' => 'error',
                    'message' => 'Username is required'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the required fields are not present, return an error message
            $response = array(
                'status' => 'error',
                'message' => 'Required fields are missing'
            );
            echo json_encode($response);
            exit;
        }
    }

    // If the action is not recognized, return an error message
    else {
        $response = array(
            'status' => 'error',
            'message' => 'Invalid action'
        );
        echo json_encode($response);
        exit;
    }
}

// If the user is not logged in, return a JSON response with their status
$response = array(
    'status' => 'logged_out'
);
echo json_encode($response);

// If the user is trying to logout, destroy the session and return a success message
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
    exit;
}