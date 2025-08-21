<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Book Exchange</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root {
      --primary-bg: #FCF6E8;
      --header-bg: #444B4D;
      --accent: #FF9832;
      --text: #2C2C2C;
      --card-bg: #FFF;
      --link: #FF9832;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', 'Arial', sans-serif;
      background: var(--primary-bg);
      color: var(--text);
    }

    #menuIcon {
      position: fixed;
      top: 18px;
      right: 18px;
      width: 52px;
      height: 52px;
      background: #FFF;
      border-radius: 14px;
      box-shadow: 0 3px 14px rgba(0, 0, 0, 0.12);
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      z-index: 10001;
    }

    #menuIcon div {
      width: 30px;
      height: 30px;
      display: flex;
      flex-direction: column;
      justify-content: space-around;
      align-items: center;
    }

    #menuIcon span {
      display: block;
      width: 26px;
      height: 7px;
      background: #222;
      border-radius: 4px;
      margin: 2px 0;
    }

    .sideMenu {
      position: fixed;
      top: 0;
      right: -240px;
      width: 220px;
      height: 100vh;
      background: #FFF;
      box-shadow: -2px 0 14px rgba(44, 44, 44, 0.16);
      transition: right .28s cubic-bezier(.57, .21, .69, 1.25);
      z-index: 10000;
      display: flex;
      flex-direction: column;
      align-items: start;
      padding: 38px 0 0 22px;
    }

    .sideMenu.open {
      right: 0;
    }

    .sideMenu .closeBtn {
      position: absolute;
      top: 18px;
      right: 16px;
      font-size: 2em;
      color: #444B4D;
      background: none;
      border: none;
      cursor: pointer;
    }

    .sideMenu a {
      color: #444B4D;
      font-size: 1.08em;
      text-decoration: none;
      margin: 18px 0;
      font-weight: bold;
      letter-spacing: .2px;
      transition: color .15s;
    }

    .sideMenu a:hover {
      color: #FF9832;
    }

    header {
      background: var(--header-bg);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 5vw;
    }

    .navbar a {
      color: #fff;
      margin: 0 16px;
      text-decoration: none;
      font-size: 1rem;
    }

    .brand {
      font-weight: bold;
      font-style: italic;
      font-size: 1.2rem;
    }

    main {
      max-width: 1100px;
      margin: 30px auto;
      padding: 0 2vw;
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      gap: 40px;
    }

    .hero {
      max-width: 540px;
      flex: 1 1 340px;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      margin: 0 0 6px;
      color: var(--header-bg);
      letter-spacing: .5px;
    }

    .hero p {
      font-size: 1.22rem;
      margin: 0 0 18px;
      color: #666;
    }

    .highlight {
      color: var(--accent);
      font-weight: bold;
      font-size: 2rem;
    }

    .btn-accent {
      background: var(--accent);
      color: #fff;
      padding: 15px 36px;
      border: none;
      border-radius: 5px;
      font-size: 1.1rem;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      margin-top: 18px;
      cursor: pointer;
      transition: background 0.2s;
      text-decoration: none;
      display: inline-block;
    }

    .hero-img {
      min-width: 300px;
      flex: 1 1 320px;
      height: 280px;
      background: url('PHOTO-2025-07-22-22-14-42.jpg') center/contain no-repeat;
      border-radius: 18px;
      box-shadow: 0 3px 16px rgba(44, 44, 44, 0.08);
    }

    .features {
      margin: 46px 0 0 0;
      display: flex;
      flex-wrap: wrap;
      gap: 18px;
    }

    .feature-card {
      background: var(--card-bg);
      padding: 22px 16px;
      border-radius: 8px;
      box-shadow: 0 2px 10px 1px rgba(0, 0, 0, 0.04);
      width: 275px;
      min-height: 130px;
      flex: 1 1 190px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .feature-title {
      font-weight: bold;
      margin-bottom: 4px;
      color: var(--header-bg);
    }

    .feature-desc {
      color: #765;
      font-size: 1rem;
      line-height: 1.3;
    }

    @media (max-width: 900px) {
      main {
        flex-direction: column;
        align-items: stretch;
      }

      .hero-img {
        height: 200px;
      }
    }

    @media (max-width: 640px) {
      .features {
        flex-direction: column;
      }

      .feature-card {
        width: 100%;
      }

      .hero h1 {
        font-size: 2.1rem;
      }

      .hero-img {
        height: 100px;
      }
    }

    footer {
      text-align: center;
      margin-top: 40px;
      color: #777;
    }
  </style>
</head>

<body>



  <header>
  <div class="brand">BookExchange</div>
  <nav class="navbar">
    <a href="index.php">Home</a>
    <a href="books.php">Books</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>



  <div id="menuIcon" onclick="openMenu()">
    <div>
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>

  <nav class="sideMenu" id="sideMenu">
    <button class="closeBtn" onclick="closeMenu()">&times;</button>
    <a href="messages.html">Messages</a>
    <a href="profile.php">Profile</a>
  </nav>

  <script>
    function openMenu() {
      document.getElementById('sideMenu').classList.add('open');
    }
    function closeMenu() {
      document.getElementById('sideMenu').classList.remove('open');
    }

    document.addEventListener('click', function (e) {
      const menu = document.getElementById('sideMenu');
      const icon = document.getElementById('menuIcon');
      if (menu.classList.contains('open') && !menu.contains(e.target) && !icon.contains(e.target)) {
        closeMenu();
      }
    });
  </script>

  <main>
    <div class="hero">
      <h1>Easy, Secure<br>Book Exchange</h1>
      <p>
        Register to list, browse, and exchange books with fellow readers.
        Connect, chat, and trade safely.
      </p>
      <div class="highlight">Sign up &amp; start swapping!</div>
      <a class="btn-accent" href="login.php">Get Started</a>
    </div>
    <div class="hero-img">


    </div>
  </main>
  <section class="features" style="max-width:1100px;margin:auto;">
    <div class="feature-card">
      <div class="feature-title">Book Listings</div>
      <div class="feature-desc">Search, filter, and browse available books for exchange in your community.</div>
    </div>
    <div class="feature-card">
      <div class="feature-title">Secure Messaging</div>
      <div class="feature-desc">Chat privately with users to arrange exchanges. Your contact info remains private.</div>
    </div>
    <div class="feature-card">
      <div class="feature-title">Flexible Exchanges</div>
      <div class="feature-desc">Request an exchange, approve or reject offers, and track status — all in one place.
      </div>
    </div>
    <div class="feature-card">
      <div class="feature-title">User Profiles</div>
      <div class="feature-desc">Check history, current listings, and ratings before you swap.</div>
    </div>
    <div class="feature-card">
      <div class="feature-title">Admin Moderation</div>
      <div class="feature-desc">Platform is monitored for safety, quality, and privacy. Your data is safe and encrypted.
      </div>
    </div>
  </section>


  <footer>
    <p>&copy; 2025 Books Exchange</p>
  </footer>


</body>

</html>