<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Get user from DB
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Store session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            header("Location: index.php"); // redirect to homepage
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "No user found with that email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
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
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-container {
      background: #fff;
      padding: 36px 28px;
      border-radius: 10px;
      box-shadow: 0 2px 16px rgba(44,44,44,0.12);
      max-width: 360px;
      width: 90%;
      text-align: center;
    }
    h2 {
      color: var(--header-bg);
      margin-top: 0;
      margin-bottom: 24px;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px 10px;
      margin: 10px 0 18px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 1rem;
    }
    button {
      width: 100%;
      padding: 14px 0;
      background: var(--accent);
      color: #fff;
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
    p {
      margin-top: 22px;
      font-size: 0.95rem;
      color: var(--text);
    }
    a {
      color: var(--link-color);
      text-decoration: none;
      font-weight: bold;
    }
    a:hover {
      text-decoration: underline;
    }
    .error-message {
    color: red;
    margin-top: 10px;
    font-weight: bold;
}

  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login to Book Exchange</h2>
    <form action="login.php" method="POST">
      <input type="text" name="email" placeholder="Email or Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>

      <?php if (!empty($error)): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    </form>
    <p>
      Don't have an account? <a href="register.php">Register here</a>
    </p>
  </div>
</body>
</html>
