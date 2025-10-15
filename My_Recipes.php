<?php
session_start();

// === Database connection ===
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'bitebook';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// === Check login ===
if (!isset($_SESSION['user_name'])) {
  header("Location: Login.php");
  exit;
}

$user_name = $_SESSION['user_name'];
$search = trim($_GET['search'] ?? '');

// === Fetch recipes created by logged-in user ===
$sql = "SELECT * FROM recipes WHERE user_name = ?";
$params = [$user_name];
$types = "s";

if ($search !== '') {
  $sql .= " AND recipe_title LIKE ?";
  $params[] = "%$search%";
  $types .= "s";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Recipes | BiteBook</title>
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
    .hero p {color: #555; margin-bottom: 20px;}
    .hero button {padding: 10px 20px; border: none; background: #e67e22; color: white; border-radius: 10px; cursor: pointer;
      font-family: "DynaPuff", cursive; transition: 0.3s;}
    .hero button:hover {background: #cf6d19;}

    .search-box {text-align: center; margin: 30px;}
    .search-box input {width: 70%; max-width: 400px; padding: 10px; border: 2px solid #e67e22; border-radius: 10px;
      outline: none; }
    .search-box button {padding: 10px 20px; border: none; background: #e67e22; color: white; border-radius: 10px;
      margin-left: 10px; cursor: pointer; font-family: "DynaPuff", cursive; transition: 0.3s;}
    .search-box button:hover {background: #cf6d19;}

    .recipes-container {display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; padding: 30px;
      max-width: 1200px; margin: auto;}
    .card {background: rgba(255,255,255,0.95); border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;}
    .card:hover {transform: translateY(-8px); box-shadow: 0 6px 18px rgba(0,0,0,0.2);}
    .card img {width: 100%; height: 180px; object-fit: cover;}
    .card-body {padding: 15px;}
    .card h3 {font-size: 1.2rem; color: #e67e22; margin: 5px 0;}
    .card h4 {font-size: 0.9rem; color: #333; margin-bottom: 8px;}
    .card p {font-size: 0.9rem; color: #666; margin-bottom: 12px;}
    .card-meta {display: flex; justify-content: space-between; font-size: 0.85rem; color: #333; margin-top: 10px;
      /* font-family: "Indie Flower", cursive;} */}
    .card-actions {display: flex; justify-content: space-between; margin-top: 15px;}
    .edit-btn, .delete-btn {border: none; padding: 8px 14px; border-radius: 10px; cursor: pointer; font-family: "DynaPuff", cursive;}
    .edit-btn {background: #2c7a3f; color: white;}
    .edit-btn:hover {background: #256d35;}
    .delete-btn {background: #e74c3c; color: white;}
    .delete-btn:hover {background: #c0392b;}

    footer {background: rgba(255,255,255,0.9); text-align: center; padding: 15px; margin-top: 40px; border-top: 2px solid #e67e22;}
  </style>
</head>

<body>
  <header>
    <a href="Home.php" class="logo">BiteBook</a>
    <nav id="nav-links">
      <a href="Home.php">Home</a>
      <a href="Recipes.php">Recipes</a>
      <a href="Submit_Recipe.php">Submit Recipes</a>
      <a href="#" class="active">My Recipes</a>
      <a href="Logout.php">Logout</a>
    </nav>
    <div class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </div>
  </header>

  <section class="hero">
    <h1>Your Culinary Creations</h1>
    <p>Manage, edit, and showcase the recipes you’ve crafted with love!</p>
    <button onclick="window.location.href='Submit_Recipe.php'">+ Create New Recipe</button>
  </section>

  <div class="search-box">
    <form method="GET">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search your recipes...">
      <button type="submit">Search</button>
    </form>
  </div>

  <section class="recipes-container">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">


          <img src="<?= htmlspecialchars($row['recipe_image']) ?>" alt="Recipe Image">
          <div class="card-body">
            <h3><?= htmlspecialchars($row['recipe_title']) ?></h3>
            <h4>Category: <?= htmlspecialchars($row['category']) ?></h4>
            <p><?= htmlspecialchars(substr($row['description'], 0, 100)) ?>...</p>
            <div class="card-meta">
              <span>⏱ <?= htmlspecialchars($row['cook_time']) ?> min</span>
              <span>💪 <?= htmlspecialchars($row['difficulty']) ?></span>
            </div>
            <div class="card-actions">
              <button class="edit-btn" onclick="window.location.href='Edit_Recipe.php?recipe_id=<?= urlencode($row['recipe_id']) ?>'">Edit</button>
              <button class="delete-btn" onclick="if(confirm('Delete this recipe?')) window.location.href='Delete_Recipe.php?recipe_id=<?= urlencode($row['recipe_id']) ?>'">Delete</button>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center; width:100%; color:#888; font-family:'Indie Flower', cursive;">No recipes found. Try adding one!</p>
    <?php endif; ?>
  </section>

  <footer>
    <p>&copy; 2025 BiteBook. All rights reserved.</p>
  </footer>

  <script>
    document.getElementById("hamburger").addEventListener("click", () => {
      document.getElementById("nav-links").classList.toggle("active");
    });
  </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
