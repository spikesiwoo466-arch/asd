<?php
// get_requests.php
require 'db.php';

$res = $mysqli->query("SELECT r.*, b.title FROM borrow_requests r LEFT JOIN books b ON b.id = r.book_id ORDER BY r.date_time DESC");
$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}
echo json_encode(['data' => $rows]);