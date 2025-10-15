<?php
session_start();
if (!isset($_SESSION['user_name'])) {
  header("Location: Login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>Dashboard - BiteBook</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Pacifico&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --green: #198000;
      --dark: #145c00;
      --white: #fff;
      --shadow: rgba(0, 0, 0, 0.2);
    }

    body {
      height: 100vh;
      font-family: "Poppins", sans-serif;
      color: #222;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: url('./Images/background.png') center/cover no-repeat;
      overflow-x: hidden;
    }

    /* === NAVBAR === */
    header {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      padding: 20px 8%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 20px var(--shadow);
      z-index: 10;
    }

    header .logo {
      font-family: "Pacifico", cursive;
      font-size: 28px;
      color: var(--green);
      text-decoration: none;
      font-weight: 600;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 24px;
    }

    nav ul li a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s, transform 0.2s;
    }

    nav ul li a:hover {
      color: var(--green);
      transform: scale(1.1);
    }

    .hamburger {
      display: none;
      font-size: 26px;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .hamburger { display: block; }
      nav ul {
        position: absolute;
        top: 70px;
        right: 8%;
        background: rgba(255, 255, 255, 0.95);
        flex-direction: column;
        gap: 16px;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 8px 30px var(--shadow);
        display: none;
      }
      nav ul.active { display: flex; }
    }

    /* === CARD === */
    .card {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(6px);
      border-radius: 20px;
      box-shadow: 0 8px 30px var(--shadow);
      padding: 40px 34px;
      max-width: 480px;
      width: 90%;
      text-align: center;
      animation: fadeUp 0.6s ease;
      margin-top: 120px;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card h2 {
      color: var(--green);
      font-size: 26px;
      margin-bottom: 12px;
    }

    .card p {
      font-size: 16px;
      color: #333;
      margin-bottom: 24px;
    }

    /* === DASHBOARD LINKS === */
    .dashboard-links {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-top: 20px;
    }

    .dashboard-links a {
      display: inline-block;
      padding: 12px 16px;
      border-radius: 10px;
      font-weight: 600;
      color: var(--white);
      background: var(--green);
      text-decoration: none;
      transition: background 0.25s, transform 0.2s;
      font-size: 16px;
    }

    .dashboard-links a:hover {
      background: var(--dark);
      transform: translateY(-2px);
    }

    .dashboard-links a span {
      margin-right: 8px;
    }

    footer {
      text-align: center;
      font-size: 13px;
      color: #555;
      margin-top: 20px;
    }

    @media (max-width: 480px) {
      .card { padding: 28px 22px; }
      .card h2 { font-size: 22px; }
    }
  </style>
</head>

<body>

  <header>
    <a href="Home.php" class="logo">BiteBook</a>
    <div class="hamburger" onclick="toggleMenu()">☰</div>
    <nav>
      <ul id="navMenu">
        <li><a href="Home.php">Home</a></li>
        <li><a href="Recipes.php">Recipes</a></li>
        <li><a href="Submit_Recipe.php">Submit Recipe</a></li>
        <li><a href="Logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h2>
    <p>You are logged in successfully!</p>

    <div class="dashboard-links">
      <a href="Home.php"><span>🏠</span> Home</a>
      <a href="Recipes.php"><span>🍲</span> Recipes</a>
      <a href="Submit_Recipe.php"><span>📝</span> Submit Recipe</a>
      <a href="logout.php"><span>🚪</span> Logout</a>
    </div>

    <footer>
      BiteBook © <?php echo date("Y"); ?>
    </footer>
  </div>

  <script>
    function toggleMenu() {
      document.getElementById("navMenu").classList.toggle("active");
    }
  </script>

</body>
</html>
