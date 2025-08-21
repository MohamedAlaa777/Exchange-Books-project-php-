<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$currentUserId = $_SESSION['user_id'];
$userId = $_SESSION['user_id'];

if (isset($_POST['book_id'])) {
    $bookId = intval($_POST['book_id']);

    // Check if the book exists
    $checkBook = $conn->prepare("SELECT owner_id FROM books WHERE id = ?");
    $checkBook->bind_param("i", $bookId);
    $checkBook->execute();
    $result = $checkBook->get_result();

    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();

        if ($book['owner_id'] != $userId) {
            // Update the book ownership
            $update = $conn->prepare("UPDATE books SET owner_id = ?, status = 'Available' WHERE id = ?");
            $update->bind_param("ii", $userId, $bookId);
            if ($update->execute()) {
                $_SESSION['message'] = "Book exchanged successfully!";
            } else {
                $_SESSION['message'] = "Error exchanging book.";
            }
        } else {
            $_SESSION['message'] = "You already own this book.";
        }
    } else {
        $_SESSION['message'] = "Book not found.";
    }

    header("Location: books.php");
    exit();
}
?>
