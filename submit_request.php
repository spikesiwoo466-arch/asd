<?php
// submit_request.php
require 'db.php'; // Includes DB connection and headers

// Get the JSON payload from the POST request
$input = json_decode(file_get_contents('php://input'), true);

// Extract and sanitize data
$book_id = intval($input['bookId'] ?? 0);
$category = $mysqli->real_escape_string($input['category'] ?? '');
$student_name = $mysqli->real_escape_string($input['studentName'] ?? '');
$student_id = $mysqli->real_escape_string($input['studentId'] ?? '');
$dt = date('Y-m-d H:i:s'); // Current datetime

// Validate required fields
if (empty($book_id) || empty($student_name) || empty($student_id)) {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Missing required fields (bookId, studentName, studentId)']);
    exit;
}

// Prepare the SQL statement to insert the new request
// Status, action_by, and action_at will be NULL by default, which means 'PENDING'
$stmt = $mysqli->prepare("INSERT INTO borrow_requests (book_id, category, student_name, student_id, date_time) VALUES (?, ?, ?, ?, ?)");

// Bind parameters: i = integer, s = string
$stmt->bind_param('issss', $book_id, $category, $student_name, $student_id, $dt);

// Execute the statement and check for success
if ($stmt->execute()) {
    // Success
    echo json_encode(['success' => true, 'msg' => 'Request submitted.']);
} else {
    // Failure
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Database insert failed: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
?>