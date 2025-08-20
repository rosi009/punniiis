<?php
session_start();
require_once("../config/db.php");

// Ensure admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Get student ID from query
if(!isset($_GET['id'])){
    header("Location: students.php");
    exit;
}

$student_id = $_GET['id'];

// Fetch student info
$stmt = $pdo->prepare("SELECT s.id, s.name, s.email, u.username, u.id as user_id 
                       FROM students s 
                       JOIN users u ON s.user_id = u.id 
                       WHERE s.id=?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if(!$student){
    die("Student not found.");
}

// Handle form submission
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];

    // Update users table
    $stmt = $pdo->prepare("UPDATE users SET username=? WHERE id=?");
    $stmt->execute([$username, $student['user_id']]);

    // Update students table
    $stmt = $pdo->prepare("UPDATE students SET name=?, email=? WHERE id=?");
    $stmt->execute([$name, $email, $student_id]);

    header("Location: students.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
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
        <h1>Edit Student</h1>

        <form method="POST" class="form">
            <div class="input"><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></div>
            <div class="input"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required></div>
            <div class="input"><label>Username</label><input type="text" name="username" value="<?= htmlspecialchars($student['username']) ?>" required></div>
            <button class="btn" type="submit" name="update">Update Student</button>
            <a class="btn ghost" href="students.php">Cancel</a>
        </form>
    </div>
</body>
</html>
