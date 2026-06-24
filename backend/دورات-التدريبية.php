<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all training courses
    $stmt = $pdo->prepare('SELECT * FROM دورات_التدريبية');
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return courses
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($courses);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input data
    if (!isset($input['name']) || !isset($input['description']) || !isset($input['start_date']) || !isset($input['end_date'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    $start_date = filter_var($input['start_date'], FILTER_SANITIZE_STRING);
    $end_date = filter_var($input['end_date'], FILTER_SANITIZE_STRING);

    // Insert new training course
    $stmt = $pdo->prepare('INSERT INTO دورات_التدريبية (name, description, start_date, end_date) VALUES (:name, :description, :start_date, :end_date)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->execute();

    // Return new course
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Course created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description']) || !isset($input['start_date']) || !isset($input['end_date'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($input['description'], FILTER_SANITIZE_STRING);
    $start_date = filter_var($input['start_date'], FILTER_SANITIZE_STRING);
    $end_date = filter_var($input['end_date'], FILTER_SANITIZE_STRING);

    // Update existing training course
    $stmt = $pdo->prepare('UPDATE دورات_التدريبية SET name = :name, description = :description, start_date = :start_date, end_date = :end_date WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':start_date', $start_date);
    $stmt->bindParam(':end_date', $end_date);
    $stmt->execute();

    // Return updated course
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Course updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete existing training course
    $stmt = $pdo->prepare('DELETE FROM دورات_التدريبية WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return deleted course
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Course deleted successfully'));
    exit;
}

// Return error response
http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;