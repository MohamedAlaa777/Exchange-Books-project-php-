<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$book_id = intval($data["exchange_id"] ?? 0);  // rename to match your GET/JS
$receiver_id = intval($data["receiver_id"] ?? 0);
$message_text = trim($data["body"] ?? "");

if ($book_id <= 0 || $receiver_id <= 0 || $message_text === "") {
    http_response_code(400);
    echo json_encode(["error" => "Invalid input"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO messages(book_id, sender_id, receiver_id, message_text) VALUES (?,?,?,?)");
$stmt->bind_param("iiis", $book_id, $_SESSION['user_id'], $receiver_id, $message_text);
$stmt->execute();

echo json_encode(["success" => true, "id" => $stmt->insert_id]);
