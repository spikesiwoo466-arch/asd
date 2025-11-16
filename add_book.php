<?php
// add_book.php
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);

$id = intval($input['id'] ?? 0);
$title = $mysqli->real_escape_string($input['title'] ?? '');
$category = $mysqli->real_escape_string($input['category'] ?? '');

if (empty($id) || empty($title) || empty($category)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields (id, title, category)']);
    exit;
}

// Default to available (1)
$stmt = $mysqli->prepare("INSERT INTO books (id, title, category, is_available) VALUES (?, ?, ?, 1)");
$stmt->bind_param('iss', $id, $title, $category);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'msg' => 'Book added.']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Database insert failed: ' . $stmt->error]);
}
$stmt->close();
?>  