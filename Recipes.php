<?php
session_start();

// === Database Connection ===
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'bitebook';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// === Search Functionality ===
$search = "";
$recipes = [];

if (isset($_REQUEST['search'])) {
  $search = trim($_REQUEST['search']);

  $stmt = $conn->prepare("SELECT recipe_id, recipe_title AS title, user_name AS creator, recipe_image AS img, category, description AS description, 
                          CONCAT(prepration_time + cook_time, ' min') AS duration, difficulty 
                          FROM recipes 
                          WHERE recipe_title LIKE ? OR category LIKE ? OR description LIKE ? OR user_name LIKE ?");
  $like = "%$search%";
  $stmt->bind_param("ssss", $like, $like, $like, $like);
  $stmt->execute();
  $recipes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
} else {
  // Default: fetch all recipes
  $result = $conn->query("SELECT recipe_id, recipe_title AS title, user_name AS creator, recipe_image AS img, category, description AS description, 
                          CONCAT(prepration_time + cook_time, ' min') AS duration, difficulty 
                          FROM recipes");
  $recipes = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BiteBook | Recipes</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&family=Indie+Flower&display=swap" rel="stylesheet">
  <style>
    * {box-sizing: border-box; margin: 0; padding: 0;}
    body {background: linear-gradient(135deg, #f9fff5, #fff4e6); color: #333; font-family: "DynaPuff", cursive; overflow-x: hidden;}
    header {display: flex; justify-content: space-between; align-items: center; padding: 10px 50px; background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(6px); border-bottom: 2px solid #e67e22; position: sticky; top: 0; z-index: 1000;}
    .logo {text-decoration: none; color: #e67e22; font-size: 2.4rem; font-family: "Indie Flower", cursive; font-weight: 900; letter-spacing: 1px;}
    nav {display: flex; gap: 25px;}
    nav a {text-decoration: none; color: #333; font-weight: 600; transition: 0.3s;}
    nav a:hover, nav a.active {color: #e67e22;}
    .hamburger {display: none; flex-direction: column; cursor: pointer; gap: 5px;}
    .hamburger span {width: 25px; height: 3px; background: #333; border-radius: 3px;}
    @media (max-width: 768px) {
      nav {display: none; flex-direction: column; position: absolute; right: 30px; top: 70px; background: white; box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      border-radius: 10px; padding: 15px;}
      nav.active {display: flex;}
      .hamburger {display: flex;}
    }
    .hero {text-align: center; padding: 40px 20px; background: #fff6e9; border-bottom: 2px solid #f2d2b3;}
    .hero h1 {font-size: 2.5rem; color: #2c7a3f; margin-bottom: 10px;}
    .hero input {width: 80%; max-width: 400px; padding: 10px; border: 2px solid #e67e22; border-radius: 10px; margin-top: 15px; outline: none;
      }
    .hero button {padding: 10px 20px; border: none; background: #e67e22; color: white; border-radius: 10px; margin-left: 10px; cursor: pointer;
      font-family: "DynaPuff", cursive; transition: 0.3s;}
    .hero button:hover {background: #cf6d19;}
    .recipes-container {display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; padding: 30px;
      max-width: 1200px; margin: auto;}
    .card {background: rgba(255,255,255,0.95); border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;}
    .card:hover {transform: translateY(-8px); box-shadow: 0 6px 18px rgba(0,0,0,0.2);}
    .card img {width: 100%; height: 180px; object-fit: cover;}
    .card-body {padding: 15px;}
    .card-category {display: inline-block; background: #2c7a3f; color: white; font-size: 13px; padding: 4px 10px; border-radius: 10px;
      margin-bottom: 10px; font-family: "Indie Flower", cursive;}
    .card h3 {font-size: 1.2rem; color: #e67e22; margin: 5px 0;}
    .card h3 a {text-decoration:none; color:#e67e22;}
    .card h3 a:hover {text-decoration:underline;}
    .card h4 {font-size: 0.9rem; color: #333; margin-bottom: 8px;}
    .card p {font-size: 0.9rem; color: #666; margin-bottom: 12px;}
    .card-meta {display: flex; justify-content: space-between; font-size: 0.85rem; color: #333; margin-top: 10px; }
    .load-more {display: block; margin: 20px auto; padding: 12px 30px; background: #e67e22; color: white; border: none; border-radius: 10px;
      font-family: "DynaPuff", cursive; cursor: pointer; transition: 0.3s;}
    .load-more:hover {background: #cf6d19;}
    footer {background: rgba(255,255,255,0.9); text-align: center; padding: 15px; margin-top: 40px; border-top: 2px solid #e67e22;}
  </style>
</head>

<body>
<header>
  <a href="Home.php" class="logo">BiteBook</a>
  <nav id="nav-links">
    <a href="Home.php">Home</a>
    <a href="#" class="active">Recipes</a>
    <a href="Submit_Recipe.php">Submit Recipes</a>

    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="My_Recipes.php">My Recipes</a>
      <a href="Logout.php">Logout</a>
    <?php else: ?>
      <a href="Login.php">Login / Sign Up</a>
    <?php endif; ?>
  </nav>
  <div class="hamburger" id="hamburger">
    <span></span><span></span><span></span>
  </div>
</header>

  <!-- <header>
    <a href="Home.php" class="logo">BiteBook</a>
    <nav id="nav-links">
      <a href="Home.php">Home</a>
      <a href="#" class="active">Recipes</a>
      <a href="Submit_Recipe.php">Submit Recipes</a>
      <a href="Login.php">Login / Sign Up</a>
    </nav>
    <div class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </div>
  </header> -->

  <section class="hero">
    <h1>Discover Delicious Recipes</h1>
    <form method="post" action="">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="What are you craving today?">
      <button type="submit">Search</button>
    </form>
  </section>

  <section class="recipes-container" id="recipe-list">
    <?php if (count($recipes) === 0): ?>
      <p style="text-align:center; width:100%; color:#888; font-family:'Indie Flower', cursive;">No recipes found for "<?= htmlspecialchars($search) ?>"</p>
    <?php else: ?>
      <?php foreach ($recipes as $r): ?>
        <div class="card">
          <a href="View_Recipe.php?recipe_id=<?= urlencode($r['recipe_id']) ?>">
            <img src="<?= htmlspecialchars($r['img']) ?>" alt="<?= htmlspecialchars($r['title']) ?>">
          </a>
          <div class="card-body">
            <div class="card-category"><?= htmlspecialchars($r['category']) ?></div>
            <h3>
              <a href="View_Recipe.php?recipe_id=<?= urlencode($r['recipe_id']) ?>">
                <?= htmlspecialchars($r['title']) ?>
              </a>
            </h3>
            <h4>By <?= htmlspecialchars($r['creator']) ?></h4>
            <p><?= htmlspecialchars($r['description']) ?></p>
            <div class="card-meta">
              <span><?= htmlspecialchars($r['duration']) ?></span>
              <span><?= htmlspecialchars($r['difficulty']) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <button class="load-more" id="loadMoreBtn">Load More Recipes</button>

  <footer>
    <p>&copy; 2025 BiteBook. All rights reserved.</p>
  </footer>

  <script>
    document.getElementById("hamburger").addEventListener("click", () => {
      document.getElementById("nav-links").classList.toggle("active");
    });

    const cards = document.querySelectorAll(".card");
    const loadBtn = document.getElementById("loadMoreBtn");
    let shown = 6;
    function showRecipes() {
      for (let i = 0; i < cards.length; i++) {
        cards[i].style.display = i < shown ? "block" : "none";
      }
      if (shown >= cards.length) loadBtn.style.display = "none";
    }
    loadBtn.addEventListener("click", () => {
      shown += 6;
      showRecipes();
    });
    showRecipes();
  </script>
</body>
</html>
