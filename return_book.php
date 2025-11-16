<?php
// return_book.php
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$bookId = intval($input['bookId'] ?? 0);

if (empty($bookId)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing bookId']);
    exit;
}

// Use a transaction
$mysqli->begin_transaction();

try {
    // 1. Mark book as available
    $stmt1 = $mysqli->prepare("UPDATE books SET is_available = 1 WHERE id = ?");
    $stmt1->bind_param('i', $bookId);
    $stmt1->execute();
    $stmt1->close();

    // 2. Remove from borrowed_books table
    $stmt2 = $mysqli->prepare("DELETE FROM borrowed_books WHERE book_id = ?");
    $stmt2->bind_param('i', $bookId);
    $stmt2->execute();
    $stmt2->close();

    // Commit transaction
    $mysqli->commit();
    echo json_encode(['success' => true, 'msg' => 'Book returned successfully.']);

} catch (mysqli_sql_exception $exception) {
    $mysqli->rollback();
    http_response_code(500);
    echo json_encode(['error' => 'Database transaction failed: ' . $exception->getMessage()]);
}
?>