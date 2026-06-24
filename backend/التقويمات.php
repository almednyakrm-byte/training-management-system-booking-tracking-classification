<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array(
        '/calendars' => 'getCalendars',
        '/calendar/:id' => 'getCalendar'
    ),
    'POST' => array(
        '/calendar' => 'createCalendar'
    ),
    'PUT' => array(
        '/calendar/:id' => 'updateCalendar'
    ),
    'DELETE' => array(
        '/calendar/:id' => 'deleteCalendar'
    )
);

// Get route
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = $route[count($route) - 1];
$method = $_SERVER['REQUEST_METHOD'];

// Check if route exists
if (!isset($routes[$method][$route])) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Not found'));
    exit;
}

// Call route function
$func = $routes[$method][$route];
$func();

function getCalendars() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM calendars');
    $stmt->execute();
    $calendars = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($calendars);
}

function getCalendar($id) {
    global $db;
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('SELECT * FROM calendars WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $calendar = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$calendar) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Not found'));
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($calendar);
}

function createCalendar() {
    global $db;
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Unauthorized'));
        exit;
    }
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stmt = $db->prepare('INSERT INTO calendars (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Calendar created successfully'));
}

function updateCalendar($id) {
    global $db;
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stmt = $db->prepare('UPDATE calendars SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Calendar updated successfully'));
}

function deleteCalendar($id) {
    global $db;
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('DELETE FROM calendars WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Calendar deleted successfully'));
}