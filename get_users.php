<?php
// get_users.php
require 'db.php';

// IMPORTANT: This script is only secure in a local development environment.
// It retrieves the users list for the client-side JavaScript login check.
$sql = "SELECT username, password, role FROM users";

$res = $mysqli->query($sql);
$rows = [];

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
    // Success: Return users as JSON
    echo json_encode(['data' => $rows]);
} else {
    // Failure: Internal Server Error
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed: ' . $mysqli->error]);
}

$mysqli->close();
?>