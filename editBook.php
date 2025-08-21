<?php
session_start();
include "db.php";

// if not logged in redirect
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId = intval($_POST['book_id']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $status = trim($_POST['status']);
    $description = trim($_POST['description']);

    // handle cover upload
    $coverPath = null;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['cover_image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetFile)) {
            $coverPath = $targetFile;
        }
    }

    if ($coverPath) {
        $stmt = $conn->prepare("UPDATE books SET title=?, author=?, genre=?, status=?, description=?, cover_image=? WHERE id=?");
        $stmt->bind_param("ssssssi", $title, $author, $genre, $status, $description, $coverPath, $bookId);
    } else {
        $stmt = $conn->prepare("UPDATE books SET title=?, author=?, genre=?, status=?, description=? WHERE id=?");
        $stmt->bind_param("sssssi", $title, $author, $genre, $status, $description, $bookId);
    }

    if ($stmt->execute()) {
        header("Location: profile.php");
        exit();
    } else {
        echo "Error updating book: " . $conn->error;
    }
}

// if GET, fetch book details
$book = null;
if (isset($_GET['id'])) {
    $bookId = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT id, title, author, genre, status, description, cover_image FROM books WHERE id = ?");
    $stmt->bind_param("i", $bookId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $book = $result->fetch_assoc();
    } else {
        echo "Book not found.";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Book</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root {
      --primary-bg: #FCF6E8;
      --header-bg: #444B4D;
      --accent: #FF9832;
      --text: #2C2C2C;
      --input-bg: #FFF;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: var(--primary-bg);
      color: var(--text);
      max-width: 600px;
      margin: 30px auto;
      padding: 20px;
    }
    header {
      background: var(--header-bg);
      color: white;
      padding: 16px 12px;
      font-style: italic;
      font-weight: bold;
      font-size: 1.4rem;
      margin-bottom: 24px;
      text-align: center;
    }
    form {
      background: white;
      border-radius: 10px;
      padding: 26px 22px;
      box-shadow: 0 2px 14px rgba(44,44,44,0.12);
    }
    label {
      display: block;
      margin-bottom: 12px;
      font-weight: 600;
      color: var(--header-bg);
    }
    input[type="text"],
    select,
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 11px 14px;
      border-radius: 6px;
      border: 1px solid #ddd;
      font-size: 1rem;
      margin-top: 6px;
      resize: vertical;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    textarea {
      min-height: 80px;
    }
    button {
      margin-top: 22px;
      width: 100%;
      padding: 14px 0;
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.2s ease;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    button:hover {
      background: #e07e1e;
    }
    .cover-preview {
      margin-top: 10px;
      text-align: center;
    }
    .cover-preview img {
      max-width: 150px;
      border-radius: 6px;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <header>Edit Book</header>
  <?php if ($book): ?>
  <form action="editBook.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id']) ?>" />

    <label for="title">Book Title</label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($book['title']) ?>" required />
    
    <label for="author">Author</label>
    <input type="text" id="author" name="author" value="<?= htmlspecialchars($book['author']) ?>" required />
    
    <label for="genre">Genre</label>
<select id="genre" name="genre" required>
  <option value="Fiction" <?= ($book['genre']=="Fiction" ? "selected" : "") ?>>Fiction</option>
  <option value="Non-Fiction" <?= ($book['genre']=="Non-Fiction" ? "selected" : "") ?>>Non-Fiction</option>
  <option value="Science" <?= ($book['genre']=="Science" ? "selected" : "") ?>>Science</option>
  <option value="History" <?= ($book['genre']=="History" ? "selected" : "") ?>>History</option>
  <option value="Biography" <?= ($book['genre']=="Biography" ? "selected" : "") ?>>Biography</option>
  <option value="Fantasy" <?= ($book['genre']=="Fantasy" ? "selected" : "") ?>>Fantasy</option>
  <option value="Romance" <?= ($book['genre']=="Romance" ? "selected" : "") ?>>Romance</option>
  <option value="Mystery" <?= ($book['genre']=="Mystery" ? "selected" : "") ?>>Mystery</option>
  <option value="Other" <?= ($book['genre']=="Other" ? "selected" : "") ?>>Other</option>
</select>

    
    <label for="status">Availability Status</label>
    <select id="status" name="status" required>
      <option value="available" <?= ($book['status']=="available" ? "selected" : "") ?>>Available</option>
      <option value="requested" <?= ($book['status']=="requested" ? "selected" : "") ?>>Requested</option>
    </select>
    
    <label for="description">Description</label>
    <textarea id="description" name="description"><?= htmlspecialchars($book['description']) ?></textarea>
    
    <label for="cover_image">Book Cover</label>
    <input type="file" id="cover_image" name="cover_image" accept="image/*" />
    <?php if (!empty($book['cover_image'])): ?>
      <div class="cover-preview">
        <p>Current Cover:</p>
        <img src="<?= htmlspecialchars($book['cover_image']) ?>" alt="Book Cover">
      </div>
    <?php endif; ?>

    <button type="submit">Save Changes</button>
  </form>
  <?php endif; ?>
</body>
</html>
