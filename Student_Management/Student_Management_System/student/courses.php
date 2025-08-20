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

$message = "";

// Handle enrollment request
if(isset($_GET['enroll'])){
    $course_id = $_GET['enroll'];

    // Check if already requested
    $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE student_id=? AND course_id=?");
    $stmt->execute([$student_id, $course_id]);

    if($stmt->rowCount() === 0){
        $stmt = $pdo->prepare("INSERT INTO enrollments (student_id, course_id, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$student_id, $course_id]);
        $message = "Your enrollment request has been sent!";
    } else {
        $message = "You have already requested this course.";
    }
}

// Fetch all courses with enrolled count
$courses = $pdo->query("
    SELECT c.*, 
    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id AND e.status='approved') as enrolled_count
    FROM courses c
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Browse Courses</title>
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
    <h1>Available Courses</h1>

    <?php if($message) echo "<p class='alert'>$message</p>"; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Description</th><th>Capacity</th><th>Enrolled</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($courses as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['title']) ?></td>
                <td><?= htmlspecialchars($c['description']) ?></td>
                <td><?= $c['capacity'] ?></td>
                <td><?= $c['enrolled_count'] ?></td>
                <td>
                    <a class="btn" href="?enroll=<?= $c['id'] ?>">Request Enrollment</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a class="btn" href="index.php">Back to Dashboard</a>
</div>
</body>
</html>
