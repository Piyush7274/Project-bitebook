<?php
// signup.php - frontend + backend unified
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'bitebook';

$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
  if ($mysqli->connect_errno) {
    $error_message = "Failed to connect to database (" . $mysqli->connect_errno . ")";
  } else {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $currdate = date("Y-m-d H:i:s");

    if ($username === '') {
      $error_message = 'Username is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error_message = 'Invalid email address.';
    } elseif (strlen($password) < 8) {
      $error_message = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
      $error_message = 'Passwords do not match.';
    } else {
      $stmt = $mysqli->prepare('SELECT user_id FROM users WHERE email = ? OR user_name = ? LIMIT 1');
      if (!$stmt) {
        $error_message = 'Database error (prepare).';
      } else {
        $stmt->bind_param('ss', $email, $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
          $error_message = 'An account with this email or username already exists.';
        } else {
          $hash = password_hash($password, PASSWORD_DEFAULT);
          $ins = $mysqli->prepare('INSERT INTO users (user_name, email, user_pass, DOC) VALUES (?, ?, ?, ?)');
          if ($ins) {
            $ins->bind_param('ssss', $username, $email, $hash, $currdate);
            if ($ins->execute()) {
              $success_message = "✅ Signup successful! You can now <a href='Login.php'>login here</a>.";
            } else {
              $error_message = 'Failed to create account. Please try again later.';
            }
            $ins->close();
          }
        }
        $stmt->close();
      }
    }
    $mysqli->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>BiteBook - Sign Up</title>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&family=Indie+Flower&display=swap" rel="stylesheet">
  <style>
    :root {
      --accent: #e67e22;
      --bg-overlay: rgba(255, 255, 255, 0.85);
      --text: #333;
      --shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    body {
      margin: 0;
      font-family: "DynaPuff", cursive;
      background: url('./Images/bgfood.jpg') center/cover no-repeat fixed;
      color: var(--text);
    }

    /* Navbar */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 60px;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: var(--shadow);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header .logo {
      text-decoration: none;
      font-family: "Indie Flower", cursive;
      font-size: 2.3rem;
      font-weight: bold;
      color: var(--accent);
    }

    nav {
      display: flex;
      align-items: center;
      gap: 28px;
    }

    nav a {
      text-decoration: none;
      color: var(--text);
      font-weight: 600;
      transition: color 0.3s ease;
      padding: 6px 10px;
      border-radius: 8px;
    }

    nav a:hover,
    nav a.active {
      color: var(--accent);
      background: rgba(230, 126, 34, 0.1);
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }

    .hamburger span {
      width: 26px;
      height: 3px;
      background: var(--text);
      border-radius: 2px;
    }

    @media (max-width: 768px) {
      nav {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 70px;
        right: 20px;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: var(--shadow);
        border-radius: 10px;
        padding: 14px;
      }

      nav.active {
        display: flex;
      }

      .hamburger {
        display: flex;
      }

      header {
        padding: 10px 20px;
      }
    }

    /* Overlay + Card */
    .overlay {
      background: var(--bg-overlay);
      min-height: calc(100vh - 80px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .signup-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 40px 35px;
      width: 400px;
      max-width: 95%;
      box-shadow: var(--shadow);
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    h1 {
      font-family: "Indie Flower", cursive;
      color: var(--accent);
      margin-bottom: 10px;
      font-size: 2.5rem;
    }

    h2 {
      font-size: 1.4rem;
      color: #444;
      margin-bottom: 25px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 2px solid #f3d1a2;
      border-radius: 10px;
      font-size: 15px;
      background: #fffaf3;
      outline: none;
      transition: border 0.2s;
    }

    input:focus {
      border-color: var(--accent);
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: var(--accent);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
      font-family: "DynaPuff", cursive;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #cf6d15;
    }

    .message {
      padding: 10px;
      border-radius: 10px;
      margin-bottom: 15px;
      font-weight: bold;
      font-family: "DynaPuff", cursive;
    }

    .error {
      background: rgba(255, 100, 100, 0.2);
      border: 1px solid #e74c3c;
      color: #c0392b;
    }

    .success {
      background: rgba(46, 204, 113, 0.2);
      border: 1px solid #27ae60;
      color: #1e8449;
    }

    p {
      font-size: 14px;
      color: #555;
      margin-top: 15px;
    }

    a {
      color: var(--accent);
      text-decoration: none;
      font-weight: bold;
    }

    a:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <a href="Home.php" class="logo">BiteBook</a>
    <nav id="navbar">
      <a href="Home.php">Home</a>
      <a href="Recipes.php">Recipes</a>
      <a href="Submit_Recipe.php">Submit Recipe</a>
      <a href="#" class="active">Sign Up</a>
    </nav>
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </header>

  <!-- Signup Form -->
  <div class="overlay">
    <form class="signup-card" method="POST" novalidate>
      <h1>BiteBook</h1>
      <h2>Create Your Account</h2>

      <?php if (!empty($error_message)): ?>
        <div class="message error"><?= htmlspecialchars($error_message) ?></div>
      <?php elseif (!empty($success_message)): ?>
        <div class="message success"><?= $success_message ?></div>
      <?php endif; ?>

      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>

      <button type="submit">Sign Up</button>

      <p>Already have an account? <a href="Login.php">Login here</a></p>
    </form>
  </div>

  <script>
    const hamburger = document.getElementById("hamburger");
    const nav = document.getElementById("navbar");
    hamburger.addEventListener("click", () => nav.classList.toggle("active"));
  </script>

</body>
</html>
