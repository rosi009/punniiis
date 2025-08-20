<?php
session_start();
require_once("../config/db.php");

// Ensure admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Get course ID from query
if(!isset($_GET['id'])){
    header("Location: courses.php");
    exit;
}

$course_id = $_GET['id'];

// Fetch course info
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if(!$course){
    die("Course not found.");
}

// Handle form submission
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];

    $stmt = $pdo->prepare("UPDATE courses SET title=?, description=?, capacity=? WHERE id=?");
    $stmt->execute([$title, $description, $capacity, $course_id]);

    header("Location: courses.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Course</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="navbar">
        <div>Admin Panel</div>
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Edit Course</h1>

        <form method="POST" class="form">
            <div class="input"><label>Title</label><input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required></div>
            <div class="input"><label>Description</label><textarea name="description" rows="4" required><?= htmlspecialchars($course['description']) ?></textarea></div>
            <div class="input"><label>Capacity</label><input type="number" name="capacity" value="<?= $course['capacity'] ?>" required></div>
            <button class="btn" type="submit" name="update">Update Course</button>
            <a class="btn ghost" href="courses.php">Cancel</a>
        </form>
    </div>
</body>
</html>
