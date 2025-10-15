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
    header("Location: login.php");
    exit;
}

$user_name = $_SESSION['user_name'];
$recipe_id = intval($_GET['recipe_id'] ?? 0);

if ($recipe_id <= 0) {
    die("<h2>Invalid recipe ID.</h2>");
}

// === Fetch recipe for this user ===
$stmt = $conn->prepare("SELECT * FROM recipes WHERE recipe_id = ? AND user_name = ?");
$stmt->bind_param("is", $recipe_id, $user_name);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    die("<h2>Recipe not found or you don't have permission to edit it.</h2>");
}

// === Handle Update ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['recipe_title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $prepration_steps = trim($_POST['prepration_steps'] ?? '');
    $cook_time = intval($_POST['cook_time'] ?? 0);
    $difficulty = trim($_POST['difficulty'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $servings = intval($_POST['servings'] ?? 1);
    $recipe_image = $recipe['recipe_image']; // Default

    // === Handle image upload if new one chosen ===


    if (!empty($_FILES['recipe_image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $targetFile = $targetDir . basename($_FILES["recipe_image"]["name"]);
        move_uploaded_file($_FILES["recipe_image"]["tmp_name"], $targetFile);
        $recipe_image = $targetFile;
    }

    $update = $conn->prepare("UPDATE recipes 
        SET recipe_title=?, description=?, ingredients=?, prepration_steps=?, cook_time=?, difficulty=?, category=?, servings=?, recipe_image=? 
        WHERE recipe_id=? AND user_name=?");
    $update->bind_param(
        "ssssissssss",
        $title,
        $description,
        $ingredients,
        $prepration_steps,
        $cook_time,
        $difficulty,
        $category,
        $servings,
        $recipe_image,
        $recipe_id,
        $user_name
    );

    if ($update->execute()) {
        echo "<script>alert('Recipe updated successfully!'); window.location.href='My_Recipes.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating recipe.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Recipe | BiteBook</title>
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

    /* Header */
header {
  background: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(6px);
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 30px;
  position: sticky;
  top: 0;
  z-index: 10;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

header .logo {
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

nav ul li a:hover,
nav ul li a.active {
  color: #e67e22;
}

.hamburger {
  display: none;
  font-size: 30px;
  cursor: pointer;
  color: #e67e22;
  user-select: none;
}
    /* header {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(6px);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 30px;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    header .logo {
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

    nav ul li a:hover,
    nav ul li a.active {
      color: #e67e22;
    }

    .hamburger {
      display: none;
      font-size: 28px;
      cursor: pointer;
      color: #e67e22;
    } */

    /* Form Container */
    .container {
      max-width: 800px;
      margin: 50px auto;
      padding: 30px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #e67e22;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: #444;
      font-size: 18px;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 15px;
      font-family: inherit;
      font-size: 16px;
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    .form-actions {
      text-align: center;
      margin-top: 20px;
    }

    button {
      background: #e67e22;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s;
    }

    button:hover {
      background: #cf6d17;
    }

    .cancel-btn {
      background: #e74c3c;
      margin-left: 10px;
    }

    .cancel-btn:hover {
      background: #c0392b;
    }

    .current-img {
      display: block;
      margin-bottom: 10px;
      max-width: 200px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* Responsive Navbar */

@media (max-width: 860px) {
  .hamburger {
    display: block;
  }

  nav {
    position: absolute;
    top: 60px;
    right: 20px;
    width: 200px;
    background: rgba(255, 255, 255, 0.97);
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    overflow: hidden;
    max-height: 0;
    transition: max-height 0.3s ease-in-out;
  }

  nav.active {
    max-height: 500px; /* expand when active */
  }

  nav ul {
    flex-direction: column;
    text-align: center;
    padding: 10px 0;
    gap: 0;
  }

  nav ul li {
    margin: 10px 0;
  }

  nav ul li a {
    display: block;
    padding: 8px 0;
  }
}

    /* @media (max-width: 768px) {
      .hamburger {
        display: block;
      }

      nav {
        display: none;
        width: 100%;
      }

      nav.active {
        display: block;
        background: rgba(255, 255, 255, 0.95);
        margin-top: 10px;
      }

      nav ul {
        flex-direction: column;
        align-items: center;
      }

      nav ul li {
        margin: 10px 0;
      }

      .container {
        padding: 20px;
      }
    } */
  </style>
</head>
<body>

<header>
  <h1><a href="Home.php" class="logo">BiteBook</a></h1>
  <div class="hamburger" onclick="toggleMenu()">☰</div>
  <nav id="navbar">
      <ul>
          <li><a href="Home.php">Home</a></li>
          <li><a href="Recipes.php">Recipes</a></li>
          <li><a href="My_Recipes.php" >My Recipes</a></li>
          <li><a href="Edit_Recipe.php" class="active">Edit Recipe</a></li>
          <li><a href="Submit_Recipe.php">Submit Recipe</a></li>
          <li><a href="Logout.php">Logout</a></li>
      </ul>
  </nav>
</header>

<div class="container">
  <h2>Edit Your Recipe</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Recipe Title</label>
    <input type="text" name="recipe_title" value="<?= htmlspecialchars($recipe['recipe_title']) ?>" required>

    <label>Description</label>
    <textarea name="description" required><?= htmlspecialchars($recipe['description']) ?></textarea>

    <label>Ingredients</label>
    <textarea name="ingredients" required><?= htmlspecialchars($recipe['ingredients']) ?></textarea>

    <label>Preparation Steps</label>
    <textarea name="prepration_steps" required><?= htmlspecialchars($recipe['prepration_steps']) ?></textarea>

    <label>Cooking Time (minutes)</label>
    <input type="number" name="cook_time" value="<?= htmlspecialchars($recipe['cook_time']) ?>" required>

    <label>Servings</label>
    <input type="number" name="servings" value="<?= htmlspecialchars($recipe['servings']) ?>" required>

    <label>Difficulty</label>
    <select name="difficulty" required>
      <option value="Easy" <?= $recipe['difficulty'] == 'Easy' ? 'selected' : '' ?>>Easy</option>
      <option value="Medium" <?= $recipe['difficulty'] == 'Medium' ? 'selected' : '' ?>>Medium</option>
      <option value="Hard" <?= $recipe['difficulty'] == 'Hard' ? 'selected' : '' ?>>Hard</option>
    </select>

    <label>Category</label>
    <input type="text" name="category" value="<?= htmlspecialchars($recipe['category']) ?>">

    <label>Current Image</label>
    <?php if (!empty($recipe['recipe_image'])): ?>
        <img src="<?= htmlspecialchars($recipe['recipe_image']) ?>" class="current-img" alt="Current Recipe Image">
    <?php endif; ?>
    <input type="file" name="recipe_image" accept="image/*">

    <div class="form-actions">
      <button type="submit">Update Recipe</button>
      <button type="button" class="cancel-btn" onclick="window.location.href='My_Recipes.php'">Cancel</button>
    </div>
  </form>
</div>

<script>
function toggleMenu() {
  document.getElementById("navbar").classList.toggle("active");
}

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
