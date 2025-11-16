<?php
// get_books.php
require 'db.php';

$res = $mysqli->query("SELECT * FROM books ORDER BY title ASC");
$rows = [];
while ($row = $res->fetch_assoc()) {
    // Convert 'is_available' from 1/0 to true/false for JavaScript
    $row['isAvailable'] = (bool)$row['is_available'];
    unset($row['is_available']); // remove the old key
    $rows[] = $row;
}
echo json_encode(['data' => $rows]);
?>