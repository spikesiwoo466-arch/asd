<?php
// approve_request.php (SECURE VERSION)
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['id'] ?? 0);
$admin = $input['admin'] ?? 'admin'; // We will sanitize this before use

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing id']);
    exit;
}

// fetch request
$stmt_fetch = $mysqli->prepare("SELECT * FROM borrow_requests WHERE id = ?");
$stmt_fetch->bind_param('i', $id);
$stmt_fetch->execute();
$res = $stmt_fetch->get_result();
$req = $res->fetch_assoc();
$stmt_fetch->close();

if (!$req) {
    http_response_code(404);
    echo json_encode(['error' => 'Request not found']);
    exit;
}

$book_id = intval($req['book_id']);

// check book availability
$stmt_check = $mysqli->prepare("SELECT is_available FROM books WHERE id = ?");
$stmt_check->bind_param('i', $book_id);
$stmt_check->execute();
$res2 = $stmt_check->get_result();
$b = $res2->fetch_assoc();
$stmt_check->close();

if (!$b) {
    http_response_code(400);
    echo json_encode(['error' => 'Book not found']);
    exit;
}
if (!$b['is_available']) {
    http_response_code(400);
    echo json_encode(['error' => 'Book not available']);
    exit;
}

// All checks passed. Start transaction.
$mysqli->begin_transaction();
$dt = date('Y-m-d H:i:s');

try {
    // 1. mark book unavailable
    $stmt1 = $mysqli->prepare("UPDATE books SET is_available = 0 WHERE id = ?");
    $stmt1->bind_param('i', $book_id);
    $stmt1->execute();
    $stmt1->close();

    // 2. insert into borrowed_books
    $stmt2 = $mysqli->prepare("INSERT INTO borrowed_books (book_id, student_name, student_id, date_time) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param('isss', $book_id, $req['student_name'], $req['student_id'], $dt);
    $stmt2->execute();
    $stmt2->close();

    // 3. update request row
    $stmt3 = $mysqli->prepare("UPDATE borrow_requests SET status='APPROVED', action_by=?, action_at=? WHERE id = ?");
    $stmt3->bind_param('ssi', $admin, $dt, $id);
    $stmt3->execute();
    $stmt3->close();

    // Commit the transaction
    $mysqli->commit();
    echo json_encode(['success' => true]);

} catch (mysqli_sql_exception $exception) {
    $mysqli->rollback();
    http_response_code(500);
    echo json_encode(['error' => 'Transaction failed: ' . $exception->getMessage()]);
}

$mysqli->close();
?>