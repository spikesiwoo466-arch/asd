<?php
// get_borrowed_books.php
require 'db.php';

// Select all columns from borrowed_books (bb) and the title from books (b)
// Use LEFT JOIN in case a borrowed book's entry in the books table was deleted
$sql = "
    SELECT bb.*, b.title 
    FROM borrowed_books bb
    LEFT JOIN books b ON bb.book_id = b.id
    ORDER BY bb.date_time DESC
";

$res = $mysqli->query($sql);
$rows = [];

if ($res) {
    while ($row = $res->fetch_assoc()) {
        // Standardize column names from snake_case (DB) to camelCase (JS)
        $rows[] = [
            'id' => $row['id'],
            'bookId' => $row['book_id'],
            'title' => $row['title'] ?? '(Book Title Missing)', // Provide fallback title
            'studentName' => $row['student_name'],
            'studentId' => $row['student_id'],
            'dateTime' => $row['date_time']
        ];
    }
    echo json_encode(['data' => $rows]);
} else {
    // Error handling if the query fails
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed: ' . $mysqli->error]);
}

$mysqli->close();
?>