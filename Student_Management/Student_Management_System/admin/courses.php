<?php
session_start();
require_once("../config/db.php");

// Ensure admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Handle Add Course
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];

    $stmt = $pdo->prepare("INSERT INTO courses (title, description, capacity) VALUES (?, ?, ?)");
    $stmt->execute([$title, $description, $capacity]);
}

// Handle Delete Course
if(isset($_GET['delete'])){
    $course_id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM courses WHERE id=?");
    $stmt->execute([$course_id]);
}

// Fetch all courses
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Courses</title>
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
        <h1>Manage Courses</h1>

        <h2>Add New Course</h2>
        <form method="POST" class="form">
            <div class="input"><label>Title</label><input type="text" name="title" required></div>
            <div class="input"><label>Description</label><textarea name="description" rows="4" required></textarea></div>
            <div class="input"><label>Capacity</label><input type="number" name="capacity" value="50" required></div>
            <button class="btn" type="submit" name="add">Add Course</button>
        </form>

        <h2>All Courses</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Title</th><th>Description</th><th>Capacity</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($courses as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['title']) ?></td>
                    <td><?= htmlspecialchars($c['description']) ?></td>
                    <td><?= $c['capacity'] ?></td>
                    <td>
                        <a class="btn ghost" href="edit_course.php?id=<?= $c['id'] ?>">Edit</a>
                        <a class="btn danger" href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete this course?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a class="btn" href="index.php">Back to Dashboard</a>
    </div>
</body>
</html>
