<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$book_id = intval($_GET["exchange_id"] ?? 0);
$current_user = $_SESSION['user_id'];

if ($book_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid book ID"]);
    exit;
}

// Fetch messages for this book, between current user and any other user
$stmt = $conn->prepare("
    SELECT * FROM messages 
    WHERE book_id = ?
    ORDER BY sent_at ASC
");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);
