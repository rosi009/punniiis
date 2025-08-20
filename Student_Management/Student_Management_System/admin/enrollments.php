<?php
session_start();
require_once("../config/db.php");

// Ensure admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// Handle approve/reject actions
if(isset($_GET['action']) && isset($_GET['id'])){
    $action = $_GET['action'];
    $enroll_id = $_GET['id'];

    if($action === 'approve' || $action === 'reject'){
        $stmt = $pdo->prepare("UPDATE enrollments SET status=? WHERE id=?");
        $stmt->execute([$action, $enroll_id]);
    }
}

// Fetch all enrollments with student and course info
$enrollments = $pdo->query("
    SELECT e.id, s.name AS student_name, c.title AS course_title, e.status
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN courses c ON e.course_id = c.id
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Enrollments</title>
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
        <h1>Manage Enrollments</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($enrollments as $e): ?>
                <tr>
                    <td><?= $e['id'] ?></td>
                    <td><?= htmlspecialchars($e['student_name']) ?></td>
                    <td><?= htmlspecialchars($e['course_title']) ?></td>
                    <td><?= ucfirst($e['status']) ?></td>
                    <td>
                        <?php if($e['status'] === 'pending'): ?>
                            <a class="btn" href="?action=approve&id=<?= $e['id'] ?>">Approve</a>
                            <a class="btn danger" href="?action=reject&id=<?= $e['id'] ?>">Reject</a>
                        <?php else: ?>
                            <span>—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a class="btn" href="index.php">Back to Dashboard</a>
    </div>
</body>
</html>
