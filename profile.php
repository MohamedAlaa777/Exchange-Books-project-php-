<?php

session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['name'];
$email = $_SESSION['email'];

//fetching books

$sql_books = "SELECT title, author, genre, description, status, id FROM books WHERE owner_id = ?";
$stmt_books = $conn->prepare($sql_books);
$stmt_books->bind_param("i", $_SESSION['user_id']);
$stmt_books->execute();
$result_books = $stmt_books->get_result();

    
$books = [];
while ($row = $result_books->fetch_assoc()) {
    $books[] = [
        "title" => $row["title"],
        "author" => $row["author"],
        "genre" => $row["genre"],
        "description" => $row["description"],
        "status" => $row["status"],
        "id" => $row["id"]
    ];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root {
      --primary-bg: #FCF6E8;
      --header-bg: #444B4D;
      --accent: #FF9832;
      --text: #2C2C2C;
      --card-bg: #FFF;
      --link-color: #FF9832;
      --btn-bg: #FF9832;
      --btn-hover-bg: #e07e1e;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: var(--primary-bg);
      color: var(--text);
      padding: 30px 15px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
    }
    header {
  background: var(--header-bg);
  color: #fff;
  padding: 14px 5vw;
}

.nav-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-style: italic;
  font-weight: bold;
  font-size: 1.3rem;
}

nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: 20px;
}

nav ul li a {
  color: var(--accent);
  text-decoration: none;
  font-weight: 600;
  transition: color 0.2s ease;
}

nav ul li a:hover {
  color: #fff;
}

    .profile-header {
      display: flex;
      align-items: center;
      gap: 25px;
      margin-bottom: 24px;
    }
    .profile-pic {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: var(--primary-bg);
      box-shadow: 0 2px 10px rgba(44,44,44,0.08);
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 48px;
      color: var(--accent);
      user-select: none;
    }
    .profile-info {
      flex-grow: 1;
    }
    .profile-info h1 {
      margin: 0 0 6px 0;
      color: var(--header-bg);
      font-size: 1.8rem;
      font-weight: 700;
    }
    .profile-info p {
      margin: 2px 0;
      font-size: 1rem;
      color: #555;
    }
    .profile-info .rating {
      color: var(--accent);
      font-weight: 600;
      margin-top: 8px;
    }
    section {
      background: var(--card-bg);
      box-shadow: 0 2px 12px rgba(44,44,44,0.06);
      padding: 20px 22px;
      border-radius: 10px;
      margin-bottom: 28px;
    }
    section h2 {
      margin-top: 0;
      color: var(--header-bg);
      font-size: 1.3rem;
      margin-bottom: 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    section h2 button {
      background: var(--btn-bg);
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 6px 14px;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.2s ease;
    }
    section h2 button:hover {
      background: var(--btn-hover-bg);
    }
    ul {
      list-style-type: none;
      padding: 0;
      margin: 0;
    }
    li {
      padding: 9px 0;
      border-bottom: 1px solid #eee;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    li:last-child {
      border-bottom: none;
    }
    .status-available {
      color: var(--accent);
      font-weight: 600;
    }
    .status-requested {
      color: #aa6644;
      font-weight: 600;
    }
    .book-actions button {
      margin-left: 8px;
      background: var(--btn-bg);
      color: #fff;
      border: none;
      border-radius: 5px;
      padding: 4px 10px;
      font-weight: 600;
      font-size: 0.93rem;
      cursor: pointer;
      transition: background 0.2s ease;
    }
    .book-actions button:hover {
      background: var(--btn-hover-bg);
    }
  </style>
</head>
<body>

  <header>
  <div class="nav-container">
    <div class="logo">BookExchange</div>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="addBook.php">Add Book</a></li>
      </ul>
    </nav>
  </div>
</header>


  <div class="profile-header">
    <div class="profile-pic" aria-label="User Avatar">👤</div>
    <div class="profile-info">
      <h1><?php echo $username?></h1>
      <p>Email: <a href="mailto:emma@example.com" style="color: var(--accent); text-decoration:none;"><?php echo $email?></a></p>
      <p class="rating">⭐ 4.7 / 5 (23 exchanges)</p>
    </div>
  </div>

  <section>
    <h2>
      My Book Listings
      <button onclick="window.location.href='addBook.php'">Add Book</button>
    </h2>
     <ul id="book-list">
      <li>Loading books...</li>
    </ul>
     <script>
    const books = <?php echo json_encode($books); ?>;
    </script>
    <script src="main.js"></script>
    <script>
    displayBooks(books);
    </script>

  </section>

  <section>
    <h2>Exchange History</h2>
    <ul>
      <li>✔️ “1984” exchanged with John S. (Feb 2025)</li>
      <li>✔️ “Ulysses” exchanged with Ana T. (May 2025)</li>
      <li>✔️ “The Great Gatsby” exchanged with Mike L. (Jul 2025)</li>
    </ul>
  </section>
</body>
</html>

