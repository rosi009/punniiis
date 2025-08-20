<?php
session_start();
require_once("../config/db.php");

// Ensure student is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student'){
    header("Location: ../auth/login.php");
    exit;
}

// Get student ID
$stmt = $pdo->prepare("SELECT id FROM students WHERE user_id=?");
$stmt->execute([$_SESSION['user_id']]);
$student_id = $stmt->fetchColumn();

// Fetch all enrollments for student
$stmt = $pdo->prepare("
    SELECT e.*, c.title 
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.student_id=?
");
$stmt->execute([$student_id]);
$enrollments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Enrollments</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="navbar">
    <div>Student Panel</div>
    <div>
        Welcome, <?= htmlspecialchars($_SESSION['username']) ?>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h1>My Enrollments</h1>

    <table>
        <thead>
            <tr>
                <th>Course ID</th><th>Course Title</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($enrollments as $e): ?>
            <tr>
                <td><?= $e['course_id'] ?></td>
                <td><?= htmlspecialchars($e['title']) ?></td>
                <td><?= ucfirst($e['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a class="btn" href="index.php">Back to Dashboard</a>
</div>
</body>
</html>
