<?php

// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'User is already logged in']);
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        // If the required fields are missing, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Prepare the SQL query to select the user from the database
    $stmt = $conn->prepare('SELECT * FROM users WHERE username = :username');
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    // Fetch the user data from the database
    $user = $stmt->fetch();

    // Check if the user exists in the database
    if ($user && password_verify($password, $user['password'])) {
        // If the user exists and the password is correct, start a new session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Return a JSON response indicating success
        echo json_encode(['status' => 'success', 'message' => 'User logged in successfully']);
    } else {
        // If the user does not exist or the password is incorrect, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
    }
    exit;
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are present in the request
    if (!isset($_POST['username']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        // If the required fields are missing, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $confirm_password = filter_var($_POST['confirm_password'], FILTER_SANITIZE_STRING);

    // Check if the password and confirm password match
    if ($password !== $confirm_password) {
        // If the passwords do not match, return an error response
        echo json_encode(['status' => 'error', 'message' => 'Passwords do not match']);
        exit;
    }

    // Hash the password using password_hash()
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert the new user into the database
    $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->execute();

    // Return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'User registered successfully']);
    exit;
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();

    // Return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'User logged out successfully']);
    exit;
}

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating success
    echo json_encode(['status' => 'success', 'message' => 'User is logged in']);
} else {
    // If the user is not logged in, return a JSON response indicating failure
    echo json_encode(['status' => 'error', 'message' => 'User is not logged in']);
}


This code handles user registration, login, logout, and checks the current session user status. It includes prepared statements for user registration and login authentication, and uses JSON responses for AJAX calls. The code also includes input field validation and sanitization to prevent SQL injection and other security vulnerabilities.