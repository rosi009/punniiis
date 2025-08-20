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

// Fetch enrolled courses
$stmt = $pdo->prepare("
    SELECT c.id, c.title, c.description, c.capacity, e.status
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.student_id = ?
");
$stmt->execute([$student_id]);
$enrolled_courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Dashboard</title>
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
    <h1>Dashboard</h1>
    <p>Welcome to your student dashboard. Here’s a summary of your courses:</p>

    <h2>Enrolled Courses</h2>
    <?php if($enrolled_courses): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Capacity</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($enrolled_courses as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['title']) ?></td>
                    <td><?= htmlspecialchars($c['description']) ?></td>
                    <td><?= $c['capacity'] ?></td>
                    <td>
                        <span class="status <?= $c['status'] ?>"><?= ucfirst($c['status']) ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>You have not enrolled in any courses yet.</p>
    <?php endif; ?>

    <h2>Quick Links</h2>
    <a class="btn" href="courses.php">Browse Courses</a>
    <a class="btn" href="enrollments.php">View Enrollment Requests</a>
</div>
</body>
</html>
