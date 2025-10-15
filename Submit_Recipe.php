<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bitebook";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("❌ Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
  $recipe_title = $_POST['recipe_title'];
  $cook_time = $_POST['cook_time'];
  $prep_time = $_POST['prep_time'];
  $servings = $_POST['servings'];
  $difficulty = $_POST['difficulty'];
  $category = $_POST['category'];
  $description = $_POST['description'];
  $ingredients = $_POST['ingredients'];
  $steps = $_POST['steps'];

  // Handle Image Upload

// Handle Image Upload
$image_name = basename($_FILES['recipe_image']['name']);
$image_tmp = $_FILES['recipe_image']['tmp_name'];

$target_dir = "uploads/";
if (!is_dir($target_dir)) {
  mkdir($target_dir, 0777, true);
}

// Add timestamp to prevent overwriting duplicate names
$unique_name = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $image_name);
$target_file = $target_dir . $unique_name;

if (move_uploaded_file($image_tmp, $target_file)) {
    $user_name = $_SESSION['user_name'] ?? 'Anonymous';

    $stmt = $conn->prepare("INSERT INTO recipes 
        (user_name, recipe_title, cook_time, prepration_time, servings, description, ingredients, prepration_steps, difficulty, category, recipe_image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssissssss",
        $user_name,
        $recipe_title,
        $cook_time,
        $prep_time,
        $servings,
        $description,
        $ingredients,
        $steps,
        $difficulty,
        $category,
        $target_file // store relative path
    );

    if ($stmt->execute()) {
        $success_message = "✅ Recipe submitted successfully!";
    } else {
        $error_message = "❌ Database Error: " . $stmt->error;
    }
} else {
    $error_message = "❌ Failed to upload image.";
}
}

//   $image_name = $_FILES['recipe_image']['name'];
//   $image_tmp = $_FILES['recipe_image']['tmp_name'];
//   $tarPOST_dir = "uploads/";
//   $tarPOST_file = $tarPOST_dir . basename($image_name);

//   if (!is_dir($tarPOST_dir)) {
//     mkdir($tarPOST_dir, 0777, true);
//   }

//   if (move_uploaded_file($image_tmp, $tarPOST_file)) {
//     $user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Anonymous';

//     $stmt = $conn->prepare("INSERT INTO recipes 
//     (user_name, recipe_title, cook_time, prepration_time, servings, description, ingredients, prepration_steps, difficulty, category, recipe_image)
//     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// $stmt->bind_param("ssssissssss",
//     $_SESSION['user_name'],
//     $recipe_title,
//     $cook_time,
//     $prep_time,
//     $servings,
//     $description,
//     $ingredients,
//     $steps,
//     $difficulty,
//     $category,
//     $tarPOST_file
// );

// if ($stmt->execute()) {
//     $success_message = "✅ Recipe submitted successfully!";
// } else {
//     $error_message = "❌ Error: " . $conn->error;
// }

//this is differt old--------------------------------------------
    // $sql = "INSERT INTO recipes (user_name, recipe_title, cook_time, prepration_time, servings, description, ingredients, prepration_steps, difficulty, category, recipe_image)
    //         VALUES ('$user_name', '$recipe_title', '$cook_time', '$prep_time', '$servings', '$description', '$ingredients', '$steps', '$difficulty', '$category', '$tarPOST_file')";

    // if ($conn->query($sql) === TRUE) {
    //   $success_message = "✅ Recipe submitted successfully!";
    // } else {
    //   $error_message = "❌ Error: " . $conn->error;
    // }
//til this line----------------------------------------------------

//   } else {
//     $error_message = "❌ Failed to upload image.";
//   }
// }

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submit Your Recipe | BiteBook</title>

  <!-- Fonts -->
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
    }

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

nav ul li a:hover,
nav ul li a.active {
  color: #e67e22;
}

    /* header {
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
    } */

    /* --- Hamburger dropdown --- */
.hamburger {
  display: none;
  font-size: 28px;
  cursor: pointer;
  color: #e67e22;
  position: relative;
  z-index: 15;
}

    /* .hamburger {
      display: none;
      font-size: 26px;
      cursor: pointer;
    } */

    .container {
      max-width: 900px;
      margin: 40px auto;
      background: rgba(255, 255, 255, 0.9);
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      font-size: 32px;
      color: #e67e22;
      margin-bottom: 25px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-top: 15px;
      color: #444;
    }

    input[type="text"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }

    textarea {
      resize: vertical;
    }

    .photo-section {
      text-align: center;
      margin-top: 25px;
    }

    .photo-section input {
      margin-top: 10px;
    }

    .tip {
      background: rgba(255, 248, 240, 0.9);
      padding: 10px;
      border-radius: 8px;
      font-size: 14px;
      color: #555;
      margin-top: 8px;
    }

    .submit-btn {
      background: #e67e22;
      color: white;
      border: none;
      padding: 15px 25px;
      font-size: 18px;
      border-radius: 10px;
      cursor: pointer;
      display: block;
      width: 100%;
      margin-top: 30px;
      transition: background 0.3s;
    }

    .submit-btn:hover {
      background: #cf6d17;
    }

    .success {
      text-align: center;
      color: green;
      font-weight: bold;
    }

    .error {
      text-align: center;
      color: red;
      font-weight: bold;
    }

    footer {
      text-align: center;
      color: #444;
      padding: 15px;
      margin-top: 30px;
      font-size: 15px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    /* Responsive Navbar */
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
        gap: 15px;
      }
    } */

    @keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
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
      <li><a href="#" class="active">Submit Recipe</a></li>
      <li><a href="My_Recipes.php">My Recipes</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header>


<!-- <header>
  <h1><a href="Home.php" class="logo">BiteBook</a></h1>
  <div class="hamburger" onclick="toggleMenu()">☰</div>
  <nav id="navbar">
    <ul>
      <li><a href="Home.php">Home</a></li>
      <li><a href="Recipes.php">Recipes</a></li>
      <li><a href="#" class="active">Submit Recipe</a></li>
      <li><a href="My_Recipes.php">My Recipes</a></li>  ✅ Added this line 
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header> -->

<!-- <header>
  <h1><a href="Home.php" class="logo">BiteBook</a></h1>
  <div class="hamburger" onclick="toggleMenu()">☰</div>
  <nav id="navbar">
    <ul>
      <li><a href="Home.php">Home</a></li>
      <li><a href="Recipes.php">Recipes</a></li>
      <li><a href="#" class="active">Submit Recipe</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header> -->

<div class="container">
  <h2>Submit Your Recipe</h2>

  <?php if (isset($success_message)): ?>
    <p class="success"><?= $success_message ?></p>
  <?php elseif (isset($error_message)): ?>
    <p class="error"><?= $error_message ?></p>
  <?php endif; ?>

  <form action="Submit_Recipe.php" method="POST" enctype="multipart/form-data">
    <div class="grid">
      <div>
        <label>Recipe Title</label>
        <input type="text" name="recipe_title" placeholder="Enter recipe title" required>
      </div>
      <div>
        <label>Cook Time (minutes)</label>
        <input type="number" name="cook_time" placeholder="30" min="1" required>
      </div>
      <div>
        <label>Preparation Time (minutes)</label>
        <input type="number" name="prep_time" placeholder="15" min="1" required>
      </div>
      <div>
        <label>Servings</label>
        <input type="number" name="servings" placeholder="4" min="1" required>
      </div>
      <div>
        <label>Difficulty</label>
        <input type="text" name="difficulty" placeholder="Easy / Medium / Hard" required>
      </div>
      <div>
        <label>Category</label>
        <input type="text" name="category" placeholder="Breakfast / Dessert / Dinner / etc." required>
      </div>
    </div>

    <label>Description</label>
    <textarea rows="3" name="description" placeholder="Describe your delicious creation..." required></textarea>

    <label>Ingredients</label>
    <textarea rows="4" name="ingredients" placeholder="List ingredients (one per line)" required></textarea>

    <label>Preparation Steps</label>
    <textarea rows="6" name="steps" placeholder="List steps (one per line)" required></textarea>

    <div class="photo-section">
      <h3>Recipe Photo</h3>
      <input type="file" name="recipe_image" accept="image/*" required>
      <div class="tip">💡 Tip: Use high-quality photos that showcase your dish.</div>
    </div>

    <button class="submit-btn" type="submit" name="submit">Submit Recipe</button>
  </form>
</div>

<footer>© <?= date("Y"); ?> BiteBook — All rights reserved.</footer>

<!-- <script>
function toggleMenu() {
  document.getElementById("navbar").classList.toggle("active");
}
</script> -->

<script>
const hamburger = document.getElementById("hamburger");
const navbar = document.getElementById("navbar");

hamburger.addEventListener("click", () => {
  navbar.classList.toggle("active");
  hamburger.textContent = navbar.classList.contains("active") ? "✖" : "☰";
});
</script>

</body>
</html>
