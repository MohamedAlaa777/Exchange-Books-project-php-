<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['name'];
$email = $_SESSION['email'];
$currentUserId = $_SESSION['user_id'];

// fetch all books + owner name
$sql_books = "SELECT b.id, b.title, b.author, b.genre, b.description, b.status, b.cover_image, b.owner_id, u.name AS owner_name 
              FROM books b 
              JOIN users u ON b.owner_id = u.id";
$result_books = $conn->query($sql_books);

$books = [];
while ($row = $result_books->fetch_assoc()) {
    $books[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Books</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style>
    :root {
      --primary-bg: #FCF6E8;
      --header-bg: #444B4D;
      --accent: #FF9832;
      --text: #2C2C2C;
      --card-bg: #FFF;
    }
    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: var(--primary-bg);
      color: var(--text);
      max-width: 1100px;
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
    h1 { margin-bottom: 25px; color: var(--header-bg); }
    .search-bar {
      width: 100%;
      margin-bottom: 30px;
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }
    .search-bar input, .search-bar select {
      flex: 1 1 200px;
      padding: 12px 14px;
      border-radius: 6px;
      border: 1px solid #ddd;
      font-size: 1rem;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    .book-list {
      display: flex;
      flex-wrap: wrap;
      gap: 28px;
      justify-content: flex-start;
    }
    .book-card {
      background: var(--card-bg);
      border-radius: 8px;
      box-shadow: 0 2px 10px 1px rgba(0,0,0,0.08);
      padding: 18px 16px;
      width: 220px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .book-title { font-weight: bold; color: var(--header-bg); margin-bottom: 6px; }
    .book-author { font-size: 1rem; margin-bottom: 6px; }
    .book-genre { font-size: 0.9rem; color: var(--accent); margin-bottom: 12px; }
    .book-owner { font-size: 0.85rem; margin-bottom: 8px; color: #333; }
    .book-btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 12px;
      background: #ff9800;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
      text-align: center;
      text-decoration: none;
    }
    .book-btn:hover {
      background: #e68900;
    }
    .book-cover {
      width: 170px;
      height: 220px;
      object-fit: cover;
      border-radius: 6px;
      margin: 8px auto;
      display: block;
    }
  </style>
</head>
<body>
  <header>BookExchange</header>

  <h1>Browse Books for Exchange</h1>

  <form class="search-bar" onsubmit="filterBooks(event)">
    <input type="text" id="searchInput" placeholder="Search by title or author" />
    <select id="genreFilter">
      <option value="">All Genres</option>
      <option value="Fiction">Fiction</option>
      <option value="Non-Fiction">Non-Fiction</option>
      <option value="Science">Science</option>
      <option value="History">History</option>
      <option value="Biography">Biography</option>
      <option value="Fantasy">Fantasy</option>
      <option value="Romance">Romance</option>
      <option value="Mystery">Mystery</option>
      <option value="Other">Other</option>
    </select>
    <select id="availabilityFilter">
      <option value="">Any Availability</option>
      <option value="available">Available</option>
      <option value="requested">Requested</option>
    </select>
  </form>

  <div id="book-list" class="book-list"></div>

  <script>
    const booksData = <?php echo json_encode($books); ?>;
    const currentUserId = <?php echo (int)$currentUserId; ?>;

    function renderBooks(books) {
      const container = document.getElementById("book-list");
      container.innerHTML = "";

      books.forEach(book => {
        const card = document.createElement("div");
        card.className = "book-card";

        let ownerText = (book.owner_id == currentUserId) 
            ? `<div class="book-owner"><strong>Owned by You</strong></div>` 
            : `<div class="book-owner">Owned by ${book.owner_name}</div>`;

        let exchangeButton = (book.owner_id != currentUserId) 
            ? `<form action="exchangebook.php" method="POST">
                 <input type="hidden" name="book_id" value="${book.id}" />
                 <button type="submit" class="book-btn">Exchange</button>
               </form>` 
            : "";

        card.innerHTML = `
          <img src="${book.cover_image}" alt="${book.title}" class="book-cover"/>
          <div class="book-title">${book.title}</div>
          <div class="book-author">by ${book.author}</div>
          <div class="book-genre">${book.genre}</div>
          <p>${book.description}</p>
          ${ownerText}
          ${exchangeButton}
        `;

        container.appendChild(card);
      });
    }

    function filterBooks(e) {
      if (e) e.preventDefault();
      const search = document.getElementById('searchInput').value.toLowerCase();
      const genre = document.getElementById('genreFilter').value;
      const availability = document.getElementById('availabilityFilter').value;

      const filtered = booksData.filter(book => {
        const matchesSearch = book.title.toLowerCase().includes(search) || book.author.toLowerCase().includes(search);
        const matchesGenre = genre ? book.genre === genre : true;
        const matchesAvailability = availability ? book.status === availability : true;
        return matchesSearch && matchesGenre && matchesAvailability;
      });
      renderBooks(filtered);
    }

    renderBooks(booksData);
    document.getElementById('searchInput').addEventListener('input', filterBooks);
    document.getElementById('genreFilter').addEventListener('change', filterBooks);
    document.getElementById('availabilityFilter').addEventListener('change', filterBooks);
  </script>
</body>
</html>
