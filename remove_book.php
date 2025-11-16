<?php
// remove_book.php
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$bookId = intval($input['bookId'] ?? 0);

if (empty($bookId)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing bookId']);
    exit;
}

// Use a transaction to ensure all or nothing
$mysqli->begin_transaction();

try {
    // 1. Delete from borrowed_books
    $stmt1 = $mysqli->prepare("DELETE FROM borrowed_books WHERE book_id = ?");
    $stmt1->bind_param('i', $bookId);
    $stmt1->execute();
    $stmt1->close();

    // 2. Delete from borrow_requests
    $stmt2 = $mysqli->prepare("DELETE FROM borrow_requests WHERE book_id = ?");
    $stmt2->bind_param('i', $bookId);
    $stmt2->execute();
    $stmt2->close();

    // 3. Delete from books
    $stmt3 = $mysqli->prepare("DELETE FROM books WHERE id = ?");
    $stmt3->bind_param('i', $bookId);
    $stmt3->execute();
    $stmt3->close();

    // If all queries succeeded, commit
    $mysqli->commit();
    echo json_encode(['success' => true, 'msg' => 'Book removed successfully.']);

} catch (mysqli_sql_exception $exception) {
    // If any query failed, roll back
    $mysqli->rollback();
    http_response_code(500);
    echo json_encode(['error' => 'Database transaction failed: ' . $exception->getMessage()]);
}
?>