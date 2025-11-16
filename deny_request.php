<?php
// deny_request.php
require 'db.php'; // Includes DB connection and headers

// Get the JSON payload from the POST request
$input = json_decode(file_get_contents('php://input'), true);

$id = intval($input['id'] ?? 0);
$admin = $mysqli->real_escape_string($input['admin'] ?? 'admin');

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing id']);
    exit;
}

// Get current date and time
$dt = date('Y-m-d H:i:s');

// Update the request row to 'DENIED'
$stmt = $mysqli->prepare("UPDATE borrow_requests SET status='DENIED', action_by=?, action_at=? WHERE id = ?");

// Bind parameters: s = string, i = integer
$stmt->bind_param('ssi', $admin, $dt, $id);

// Execute the statement and check for success
if ($stmt->execute()) {
    // Success
    echo json_encode(['success' => true]);
} else {
    // Failure
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Database update failed: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>