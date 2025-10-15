<?php
session_start();

// === Database connection ===
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'bitebook';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// === Fetch trending recipes ===
$trending = $conn->query("SELECT * FROM recipes ORDER BY recipe_id DESC LIMIT 6");

// === Fetch random recipes ===
$random = $conn->query("SELECT * FROM recipes ORDER BY RAND() LIMIT 3");

// === Check login status ===
$isLoggedIn = isset($_SESSION['user_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BiteBook | Home</title>

  <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&family=Indie+Flower&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --accent: #e67e22;
      --accent-dark: #cf6d15;
      --light-bg: #fff9f2;
      --shadow: rgba(0, 0, 0, 0.1);
    }

    body {
      font-family: "DynaPuff", cursive;
      background-color: var(--light-bg);
      color: #2e2e2e;
    }

    /* Navbar */
    header {
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 4px 15px var(--shadow);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.9rem 6%;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .logo {
      font-family: "Indie Flower", cursive;
      font-size: 2.3rem;
      text-decoration: none;
      color: var(--accent);
      font-weight: bold;
    }

    nav {
      display: flex;
      gap: 1.5rem;
      align-items: center;
    }

    nav a {
      text-decoration: none;
      color: #333;
      font-weight: 600;
      transition: 0.3s;
      padding: 6px 10px;
      border-radius: 8px;
    }

    nav a:hover,
    nav a.active {
      color: var(--accent);
      background: rgba(230, 126, 34, 0.1);
      text-decoration:none;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }

    .hamburger span {
      width: 25px;
      height: 3px;
      background: var(--accent);
      border-radius: 2px;
    }

    @media (max-width: 768px) {
      nav {
        display: none;
        flex-direction: column;
        background: #fff;
        position: absolute;
        top: 70px;
        right: 5%;
        width: 220px;
        border-radius: 10px;
        padding: 1rem;
        box-shadow: 0 4px 15px var(--shadow);
      }
      nav.active { display: flex; }
      .hamburger { display: flex; }
    }

    /* Hero */
    .hero {
      background: linear-gradient(120deg, #fff2e0, #fff9f2);
      display: flex;
      align-items: center;
      justify-content: space-around;
      flex-wrap: wrap;
      padding: 3rem 6%;
      border-bottom: 2px solid #ffe9d6;
    }

    .hero img {
      max-width: 380px;
      border-radius: 20px;
      box-shadow: 0 4px 15px var(--shadow);
    }

    .hero-text {
      max-width: 500px;
    }

    .hero-text h2 {
      font-size: 2.5rem;
      color: var(--accent);
      margin-bottom: 1rem;
    }

    .hero-text p {
      margin-bottom: 1.2rem;
      font-size: 1rem;
      color: #444;
    }

    .hero-text input {
      padding: 0.6rem;
      width: 70%;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
      background: #fffaf3;
    }

    .hero-text button {
      padding: 0.7rem 1.2rem;
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: 8px;
      margin-left: 5px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }

    .hero-text button:hover {
      background: var(--accent-dark);
    }

    /* Sections */
    .section {
      padding: 3rem 5%;
      text-align: center;
    }

    .section h2 {
      color: var(--accent);
      font-size: 2rem;
      margin-bottom: 2rem;
    }

    .cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2rem;
    }

    .card {
      width: 280px;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 3px 12px var(--shadow);
      transition: transform 0.3s ease;
    }

    .card:hover { transform: translateY(-6px); }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .card-body {
      padding: 1rem;
      text-align: left;
    }

    .card-category {
      color: var(--accent-dark);
      background: rgba(230, 126, 34, 0.1);
      border-radius: 8px;
      display: inline-block;
      padding: 3px 8px;
      font-size: 0.9rem;
    }

    .card-body h3 {
      margin: 0.5rem 0;
      font-size: 1.2rem;
      color: var(--accent);
    }

    .card-body h4 {
      font-size: 1rem;
      color: #666;
      margin-bottom: 0.5rem;
    }

    .card-body p {
      color: #555;
      font-size: 0.9rem;
    }

    .card-meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.85rem;
      color: #666;
      margin-top: 0.8rem;
    }

    .view-more-btn {
      display: inline-block;
      padding: 0.8rem 1.5rem;
      background: var(--accent);
      color: #fff;
      font-weight: bold;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }

    .view-more-btn:hover { background: var(--accent-dark); }

    footer {
      text-align: center;
      padding: 2rem 1rem;
      background: #fff3e0;
      font-size: 0.9rem;
    }

    .social-icons {
      margin-top: 1rem;
    }

    .social-icons .fa {
      margin: 0 8px;
      padding: 10px;
      border-radius: 50%;
      background: var(--accent);
      color: #fff;
    }

    .social-icons .fa:hover {
      background: var(--accent-dark);
    }
    a:link,
a:visited,
a:hover,
a:active {
  text-decoration: none;
}
  </style>
</head>

<body>
  <header>
    <a href="Home.php" class="logo">BiteBook</a>
    <nav id="nav-links">
  <a href="Home.php" class="active">Home</a>
  <a href="Recipes.php">Recipes</a>
  <a href="Submit_Recipe.php">Submit Recipes</a>

  <?php if ($isLoggedIn): ?>
    <a href="My_Recipes.php">My Recipes</a>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="Login.php">Login / Sign Up</a>
  <?php endif; ?>
</nav>
    <!-- <nav id="nav-links">
      <a href="Home.php" class="active">Home</a>
      <a href="Recipes.php">Recipes</a>
      <a href="Submit_Recipe.php">Submit Recipes</a>
      <?php if ($isLoggedIn): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="Login.php">Login / Sign Up</a>
      <?php endif; ?>
    </nav> -->
    <div class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </div>
  </header>

  <section class="hero">
    <img src="./Images/istockphoto.jpg" alt="Dish" />
    <div class="hero-text">
      <h2>Unlock a World of Flavor 🍴</h2>
      <p>Discover, share, and savor delicious recipes from a vibrant community of food lovers.</p>
        <form action="Recipes.php" method="GET" class="search-bar">
        <input type="text" name="search" placeholder="Search for recipes..." required>
        <button type="submit"><i class="fa fa-search"></i></button>
      </form>
    </div>
  </section>

  <!-- Trending Recipes -->
  <section class="section">
    <h2>🔥 Trending Recipes</h2>
    <div class="cards">
      <?php while ($row = $trending->fetch_assoc()) { ?>
        <div class="card">
          <a href="View_Recipe.php?recipe_id=<?= $row['recipe_id'] ?>">
            <img src="<?= htmlspecialchars($row['recipe_image']) ?>" alt="recipe_image">
          </a>
          <div class="card-body">
            <div class="card-category"><?= htmlspecialchars($row['category']) ?></div>
            <a class="" href="View_Recipe.php?recipe_id=<?= $row['recipe_id'] ?>">
              <h3><?= htmlspecialchars($row['recipe_title']) ?></h3>
            </a>
            <h4>👨‍🍳 <?= htmlspecialchars($row['user_name']) ?></h4>
            <p><?= htmlspecialchars(substr($row['description'], 0, 100)) ?>...</p>
            <div class="card-meta">
              <span>⏱ <?= htmlspecialchars($row['cook_time']) ?> min</span>
              <span> <?= htmlspecialchars($row['difficulty']) ?></span>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
    <div style="margin-top: 2rem;">
      <a href="Recipes.php" class="view-more-btn">View More</a>
    </div>
  </section>

  <!-- Random Picks -->
  <section class="section">
    <h2>🎲 Random Picks for Today</h2>
    <div class="cards">
      <?php while ($row = $random->fetch_assoc()) { ?>
        <div class="card">
          <a href="View_Recipe.php?recipe_id=<?= $row['recipe_id'] ?>">
            <img src="<?= htmlspecialchars($row['recipe_image']) ?>" alt="">
          </a>
          <div class="card-body">
            <div class="card-category"><?= htmlspecialchars($row['category']) ?></div>
            <a href="View_Recipe.php?recipe_id=<?= $row['recipe_id'] ?>">
              <h3><?= htmlspecialchars($row['recipe_title']) ?></h3>
            </a>
            <h4>👨‍🍳 <?= htmlspecialchars($row['user_name']) ?></h4>
            <p><?= htmlspecialchars(substr($row['description'], 0, 100)) ?>...</p>
            <div class="card-meta">
              <span>⏱ <?= htmlspecialchars($row['cook_time']) ?> min</span>
              <span> <?= htmlspecialchars($row['difficulty']) ?></span>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>

  <footer>
    <p>© <?= date("Y"); ?> BiteBook — All rights reserved.</p>
    <div class="social-icons">
      <a href="#" class="fa fa-twitter"></a>
      <a href="#" class="fa fa-linkedin"></a>
      <a href="#" class="fa fa-instagram"></a>
    </div>
  </footer>
  
  <script>
  const hamburger = document.getElementById("hamburger");
  const navLinks = document.getElementById("nav-links");
  const isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;

  hamburger.addEventListener("click", () => {
    navLinks.classList.toggle("active");
  });

  // Protect Submit and My Recipes links
  document.querySelectorAll('a[href="Submit_Recipe.php"], a[href="My_Recipes.php"]').forEach(link => {
    link.addEventListener("click", function (e) {
      if (!isLoggedIn) {
        e.preventDefault();
        window.location.href = "Login.php";
      }
    });
  });
</script>


  <!-- <script>
    const hamburger = document.getElementById("hamburger");
    const navLinks = document.getElementById("nav-links");
    const isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;

    hamburger.addEventListener("click", () => {
      navLinks.classList.toggle("active");
    });

    document.querySelector('a[href="Submit_Recipe.php"]').addEventListener("click", function (e) {
      if (!isLoggedIn) {
        e.preventDefault();
        window.location.href = "Login.php";
      }
    });
  </script> -->
</body>
</html>
