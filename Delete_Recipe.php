<?php
session_start();
$conn = new mysqli('127.0.0.1','root','','bitebook');
if ($conn->connect_error) die("DB error");

if (!isset($_SESSION['user_name'])) exit('Unauthorized');
$recipe_id = intval($_GET['recipe_id']);
$user_name = intval($_SESSION['user_name']);

$stmt = $conn->prepare("DELETE FROM recipes WHERE recipe_id=? AND user_name=?");

$stmt->bind_param("ii", $recipe_id, $user_name);
$stmt->execute();

header("Location: My_Recipes.php");
?>
