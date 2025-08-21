<?php
session_start();
include 'db.php'; // this should set up $conn = new mysqli(...)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $status = $_POST['status'];
    $description = $_POST['description'];

    // handle cover image upload
    $cover_image = null;
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_tmp = $_FILES['cover_image']['tmp_name'];
        $file_name = basename($_FILES['cover_image']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // create unique filename
        $new_name = uniqid("cover_", true) . "." . $file_ext;
        $target_path = $upload_dir . $new_name;

        if (move_uploaded_file($file_tmp, $target_path)) {
            $cover_image = $target_path;
        }
    }

    // prepare SQL (include cover_image column)
    $sql = "INSERT INTO books (owner_id, title, author, genre, status, description, cover_image) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $owner_id, $title, $author, $genre, $status, $description, $cover_image);

    if ($stmt->execute()) {
        echo "Book added successfully";
        // redirect back to main page or profile
         header("Location: profile.php");
         exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Book</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root {
      --primary-bg: #FCF6E8;
      --header-bg: #444B4D;
      --accent: #FF9832;
      --text: #2C2C2C;
      --input-bg: #FFF;
      --link-color: #FF9832;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: var(--primary-bg);
      color: var(--text);
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
      padding: 30px 15px;
    }
    header {
      background: var(--header-bg);
      color: #fff;
      padding: 14px 5vw;
      font-style: italic;
      font-weight: bold;
      font-size: 1.3rem;
      margin-bottom: 30px;
      text-align: center;
    }
    form {
      background: #fff;
      border-radius: 10px;
      padding: 28px 22px;
      box-shadow: 0 2px 14px rgba(44,44,44,0.12);
    }
    h2 {
      margin-top: 0;
      margin-bottom: 24px;
      color: var(--header-bg);
      text-align: center;
    }
    label {
      display: block;
      margin-bottom: 14px;
      font-weight: 600;
    }
    input[type="text"],
    input[type="file"],
    select,
    textarea {
      width: 100%;
      padding: 12px 10px;
      margin-top: 6px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 1rem;
      resize: vertical;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    textarea {
      min-height: 80px;
    }
    button {
      margin-top: 18px;
      width: 100%;
      padding: 14px 0;
      background: var(--accent);
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 1.1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      cursor: pointer;
      transition: background 0.2s ease;
    }
    button:hover {
      background: #e07e1e;
    }
  </style>
</head>
<body>
  <header>BookExchange</header>
  <form action="addBook.php" method="POST" enctype="multipart/form-data">
    <h2>Add a Book for Exchange</h2>

    <label for="title">Book Title</label>
    <input type="text" id="title" name="title" required />
  
    <label for="author">Author</label>
    <input type="text" id="author" name="author" required />
  
    <label for="genre">Genre</label>
<select id="genre" name="genre" required>
  <option value="">Select Genre</option>
  <option value="Fiction">Fiction</option>
  <option value="Non-Fiction">Non-Fiction</option>
  <option value="Science">Science</option>
  <option value="History">History</option>
  <option value="Fantasy">Fantasy</option>
  <option value="Romance">Romance</option>
  <option value="Thriller">Thriller</option>
  <option value="Biography">Biography</option>
  <option value="Other">Other</option>
</select>

  
    <label for="status">Availability Status</label>
    <select id="status" name="status" required>
      <option value="available">Available</option>
      <option value="requested">Requested</option>
    </select>
  
    <label for="description">Description (optional)</label>
    <textarea id="description" name="description" placeholder="Add any details about the book..."></textarea>
    
    <label for="cover_image">Cover Image</label>
    <input type="file" id="cover_image" name="cover_image" accept="image/*" />
  
    <button type="submit">Add Book</button>
  </form>
</body>
</html>
