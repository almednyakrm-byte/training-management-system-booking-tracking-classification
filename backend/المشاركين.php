<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST request
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Define API endpoints
$apiEndpoints = [
    '/participants' => [
        'GET' => function() {
            // Get all participants
            $stmt = $pdo->prepare('SELECT * FROM participants');
            $stmt->execute();
            $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
            header('Content-Type: application/json');
            echo json_encode($participants);
            http_response_code(200);
        },
        'POST' => function() {
            // Create new participant
            if (!isset($inputData['name']) || !isset($inputData['email'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
            $email = filter_var($inputData['email'], FILTER_SANITIZE_EMAIL);
            $stmt = $pdo->prepare('INSERT INTO participants (name, email) VALUES (:name, :email)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            http_response_code(201);
            echo json_encode(['message' => 'Participant created successfully']);
        }
    ],
    '/participants/{id}' => [
        'GET' => function($id) {
            // Get participant by ID
            $stmt = $pdo->prepare('SELECT * FROM participants WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $participant = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$participant) {
                http_response_code(404);
                echo json_encode(['error' => 'Participant not found']);
                return;
            }
            header('Content-Type: application/json');
            echo json_encode($participant);
            http_response_code(200);
        },
        'PUT' => function($id) {
            // Update participant
            if (!isset($inputData['name']) || !isset($inputData['email'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Missing required fields']);
                return;
            }
            $name = filter_var($inputData['name'], FILTER_SANITIZE_STRING);
            $email = filter_var($inputData['email'], FILTER_SANITIZE_EMAIL);
            if ($userRole !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                return;
            }
            $stmt = $pdo->prepare('UPDATE participants SET name = :name, email = :email WHERE id = :id');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(['message' => 'Participant updated successfully']);
        },
        'DELETE' => function($id) {
            // Delete participant
            if ($userRole !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                return;
            }
            $stmt = $pdo->prepare('DELETE FROM participants WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            http_response_code(204);
            echo json_encode(['message' => 'Participant deleted successfully']);
        }
    ]
];

// Get API endpoint from URL
$endpoint = explode('/', $_SERVER['REQUEST_URI']);
$endpoint = end($endpoint);

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Check if endpoint exists
if (isset($apiEndpoints[$endpoint])) {
    // Check if method exists
    if (isset($apiEndpoints[$endpoint][$method])) {
        // Call API endpoint function
        $apiEndpoints[$endpoint][$method]();
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}