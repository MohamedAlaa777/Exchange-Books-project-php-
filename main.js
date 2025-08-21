function displayBooks(bookArray) {
  const bookList = document.getElementById("book-list");
  if (!bookList) return;

  // clear placeholder
  bookList.innerHTML = "";

  bookArray.forEach(book => {
    const li = document.createElement("li");

    // text for book
    const bookInfo = document.createElement("span");
    bookInfo.textContent = `${book.title} (${book.status})`;
    bookInfo.className = book.status === "available" ? "status-available" : "status-requested";

    // actions container
    const actions = document.createElement("div");
    actions.className = "book-actions";

    // edit button
    const editBtn = document.createElement("button");
    editBtn.textContent = "Edit";
    editBtn.onclick = () => {
      window.location.href = `editBook.php?id=${book.id}`;
    };

    // delete button
    const deleteBtn = document.createElement("button");
    deleteBtn.textContent = "Delete";
    deleteBtn.onclick = () => {
      window.location.href = `delete_book.php?id=${book.id}`;
    };

    actions.appendChild(editBtn);
    actions.appendChild(deleteBtn);

    li.appendChild(bookInfo);
    li.appendChild(actions);

    bookList.appendChild(li);
  });
}

function renderBooks(books) {
  const container = document.getElementById("book-list");
  container.innerHTML = "";

  books.forEach(book => {
    const card = document.createElement("div");
    card.className = "book-card";

    // Check if this book belongs to the current logged-in user
    const isMyBook = book.owner_id == CURRENT_USER_ID; // we pass CURRENT_USER_ID from PHP

    card.innerHTML = `
      <img src="${book.cover_image}" alt="${book.title}" class="book-cover"/>
      <div class="book-title">${book.title}</div>
      <div class="book-author">by ${book.author}</div>
      <div class="book-genre">Genre: ${book.genre}</div>
      <p>${book.description}</p>
      <div class="book-owner">
        ${isMyBook ? "<strong>Owned by You</strong>" : "Owned by Someone Else"}
      </div>
      ${!isMyBook ? `
        <form action="exchangebook.php" method="POST">
          <input type="hidden" name="book_id" value="${book.id}" />
          <button type="submit" class="book-btn">Exchange</button>
        </form>
      ` : ""}
    `;

    container.appendChild(card);
  });
}



function exchangeBook(bookId) {
  alert("You selected book ID: " + bookId + " for exchange!");
  // Later: you can redirect or send AJAX
   window.location.href = "exchange.php?book_id=" + bookId;
}



function filterBooks(event) {
  if (event) event.preventDefault();

  const searchValue = document.getElementById("searchInput").value.toLowerCase();
  const genreValue = document.getElementById("genreFilter").value.toLowerCase();
  const availabilityValue = document.getElementById("availabilityFilter").value.toLowerCase();

  const filtered = booksData.filter(book => {
    const matchesSearch =
      book.title.toLowerCase().includes(searchValue) ||
      book.author.toLowerCase().includes(searchValue);

    const matchesGenre = genreValue === "" || book.genre.toLowerCase() === genreValue;
    const matchesAvailability = availabilityValue === "" || book.status.toLowerCase() === availabilityValue;

    return matchesSearch && matchesGenre && matchesAvailability;
  });

  renderBooks(filtered);
}







