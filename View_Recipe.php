<?php
// --- connect database ---
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'bitebook';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = intval($_GET['recipe_id'] ?? 0);
$result = $conn->query("SELECT * FROM recipes WHERE recipe_id=$id");

if ($result->num_rows === 0) {
    die("Recipe not found!");
}
$recipe = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($recipe['recipe_title']) ?> | BiteBook</title>

  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&family=Indie+Flower&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'DynaPuff', cursive;
    }

    body {
      background: url('images/food-bg.jpg') no-repeat center center/cover;
      backdrop-filter: blur(3px);
      color: #333;
      overflow-x: hidden;
    }

    /* --- Header (Dropdown Style Navbar) --- */
    header {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(5px);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 30px;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .logo {
      text-decoration: none;
      font-size: 28px;
      font-weight: bold;
      color: #e67e22;
      font-family: "Indie Flower", cursive;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    nav ul li a {
      text-decoration: none;
      color: #333;
      font-size: 18px;
      transition: color 0.3s;
    }

    nav ul li a:hover, nav ul li a.active {
      color: #e67e22;
    }

    /* --- Hamburger Dropdown --- */
    .hamburger {
      display: none;
      font-size: 28px;
      cursor: pointer;
      color: #e67e22;
      position: relative;
      z-index: 15;
    }

    @media (max-width: 768px) {
      .hamburger {
        display: block;
      }

      nav {
        position: absolute;
        top: 70px;
        right: 30px;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        border-radius: 12px;
        overflow: hidden;
        display: none;
      }

      nav.active {
        display: block;
        animation: fadeIn 0.3s ease;
      }

      nav ul {
        flex-direction: column;
        gap: 0;
      }

      nav ul li {
        border-bottom: 1px solid #eee;
      }

      nav ul li:last-child {
        border-bottom: none;
      }

      nav ul li a {
        display: block;
        padding: 12px 25px;
        color: #333;
        font-size: 16px;
      }

      nav ul li a:hover {
        background: #f5f5f5;
        color: #e67e22;
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* --- Recipe Content --- */
    .container {
      padding: 40px 10%;
    }

    .card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      padding: 25px;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .recipe-image {
      width: 100%;
      border-radius: 16px;
      margin-bottom: 20px;
      object-fit: cover;
      max-height: 450px;
    }

    h1 {
      font-size: 36px;
      color: #e67e22;
      margin-bottom: 10px;
    }

    h2 {
      font-size: 26px;
      color: #333;
      margin-bottom: 15px;
    }

    p {
      font-size: 18px;
      margin-bottom: 10px;
      color: #444;
      line-height: 1.6;
    }

    .meta {
      font-size: 17px;
      color: #555;
      margin-top: 15px;
      line-height: 1.6;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
    }

    pre {
      background: rgba(255, 248, 240, 0.9);
      padding: 15px;
      border-radius: 10px;
      white-space: pre-wrap;
      word-wrap: break-word;
      font-size: 16px;
    }

    /* --- Back Button --- */
    .back-btn {
      display: inline-block;
      text-decoration: none;
      background: #e67e22;
      color: white;
      padding: 10px 20px;
      border-radius: 10px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .back-btn:hover {
      background: #cf6d17;
    }
  </style>
</head>
<body>

<header>
  <h1><a href="Home.php" class="logo">BiteBook</a></h1>
  <div class="hamburger" id="hamburger">☰</div>
  <nav id="navbar">
    <ul>
      <li><a href="Home.php">Home</a></li>
      <li><a href="Recipes.php">Recipes</a></li>
      <li><a href="#" class="active">Recipe</a></li>
      <li><a href="My_Recipes.php">My Recipes</a></li> <!-- ✅ Added -->
      <li><a href="Logout.php">Logout</a></li>
    </ul>
  </nav>
</header>

<div class="container">
  <div class="card">
    <img src="<?= htmlspecialchars($recipe['recipe_image']) ?>" alt="<?= htmlspecialchars($recipe['recipe_title']) ?>" class="recipe-image">
    <h1><?= htmlspecialchars($recipe['recipe_title']) ?></h1>
    <p><strong>Creator:</strong> <?= htmlspecialchars($recipe['user_name']) ?></p>
    <p><strong>Category:</strong> <?= htmlspecialchars($recipe['category']) ?></p>
    <p><?= htmlspecialchars($recipe['description']) ?></p>

    <div class="meta">
      ⏱ <strong>Prep Time:</strong> <?= htmlspecialchars($recipe['prepration_time']) ?><br>
      🔥 <strong>Cooking Time:</strong> <?= htmlspecialchars($recipe['cook_time']) ?><br>
      🍽 <strong>Servings:</strong> <?= htmlspecialchars($recipe['servings']) ?>
    </div>

    <div style="margin-top:20px;">
      <a href="Recipes.php" class="back-btn">← Back to Recipes</a>
    </div>
  </div>

  <div class="grid">
    <div class="card">
      <h2>🧂 Ingredients</h2>
      <pre><?= htmlspecialchars($recipe['ingredients']) ?></pre>
    </div>

    <div class="card">
      <h2>👨‍🍳 Preparation Steps</h2>
      <pre><?= htmlspecialchars($recipe['prepration_steps']) ?></pre>
    </div>
  </div>
</div>

<script>
const hamburger = document.getElementById("hamburger");
const navbar = document.getElementById("navbar");

hamburger.addEventListener("click", () => {
  navbar.classList.toggle("active");
  hamburger.textContent = navbar.classList.contains("active") ? "☰" : "☰";
});

// Optional: auto-close menu on link click
document.querySelectorAll("#navbar a").forEach(link => {
  link.addEventListener("click", () => {
    navbar.classList.remove("active");
    hamburger.textContent = "☰";
  });
});
</script>

</body>
</html>
