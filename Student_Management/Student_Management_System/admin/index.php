<?php
session_start();
require_once("../config/db.php");

// Ensure admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Fetch counts for dashboard
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$total_enrollments = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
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
        <h1>Dashboard</h1>

        <!-- Stats Cards -->
        <div class="cards">
            <div class="card">
                <h3>Total Students</h3>
                <p><?= $total_students ?></p>
            </div>
            <div class="card">
                <h3>Total Courses</h3>
                <p><?= $total_courses ?></p>
            </div>
            <div class="card">
                <h3>Total Enrollments</h3>
                <p><?= $total_enrollments ?></p>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="links">
            <a href="students.php">Manage Students</a>
            <a href="courses.php">Manage Courses</a>
            <a href="enrollments.php">Manage Enrollments</a>
        </div>
    </div>
</body>
</html>
