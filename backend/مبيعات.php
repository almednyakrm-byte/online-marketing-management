<?php
require_once 'db.php';

// Get the user role and ID from the session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if the user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET requests
if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    $limit = $_GET['limit'] ?? 10;
    $offset = $_GET['offset'] ?? 0;

    // Check if the user is an admin to allow edit and delete operations
    if ($userRole !== 'admin' && ($id || $limit || $offset)) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare('SELECT * FROM مبيعات');
        if ($id) {
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch();
        } elseif ($limit || $offset) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll();
        } else {
            $stmt->execute();
            $result = $stmt->fetchAll();
        }

        // Output the result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle POST requests
elseif ($method === 'POST') {
    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!$input || !isset($input['name'], $input['price'], $input['quantity'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the input data
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'], FILTER_SANITIZE_NUMBER_FLOAT);
    $quantity = filter_var($input['quantity'], FILTER_SANITIZE_NUMBER_INT);

    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare('INSERT INTO مبيعات (name, price, quantity) VALUES (:name, :price, :quantity)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->execute();

        // Output the result
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle PUT requests
elseif ($method === 'PUT') {
    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!$input || !isset($input['id'], $input['name'], $input['price'], $input['quantity'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($input['price'], FILTER_SANITIZE_NUMBER_FLOAT);
    $quantity = filter_var($input['quantity'], FILTER_SANITIZE_NUMBER_INT);

    // Check if the user is an admin to allow edit operations
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare('UPDATE مبيعات SET name = :name, price = :price, quantity = :quantity WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->execute();

        // Output the result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}

// Handle DELETE requests
elseif ($method === 'DELETE') {
    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!$input || !isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Sanitize the input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

    // Check if the user is an admin to allow delete operations
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    try {
        // Prepare the SQL query
        $stmt = $pdo->prepare('DELETE FROM مبيعات WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Output the result
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Record deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
}