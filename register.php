<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "⚠️ Email already registered. Please use another one.";
    } else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['name'] = $name;
            header("Location: index.php"); 
            exit();
        } else {
            $error = "❌ Something went wrong. Please try again.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register</title>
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
    .register-container {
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
    input[type="email"],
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
  background: #ffe5e5;
  color: #c00;
  border: 1px solid #ffcccc;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 15px;
  font-size: 0.95rem;
}

  </style>
</head>
<body>
  <div class="register-container">
  <h2>Create Your Account</h2>

  <?php if (!empty($error)): ?>
    <div class="error-message"><?php echo $error; ?></div>
  <?php endif; ?>

  <form action="register.php" method="POST">
    <input type="text" name="name" placeholder="Username" required />
    <input type="email" name="email" placeholder="Email Address" required />
    <input type="password" name="password" placeholder="Password" required />
    <button type="submit">Register</button>
  </form>
  <p>
    Already have an account? <a href="login.php">Login here</a>
  </p>
</div>

</body>
</html>
