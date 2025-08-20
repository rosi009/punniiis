<?php
session_start();
require_once("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student'){
    header("Location: ../auth/login.php");
    exit;
}

// Get student info
$stmt = $pdo->prepare("
    SELECT s.id, s.name, s.email, u.username
    FROM students s
    JOIN users u ON s.user_id = u.id
    WHERE u.id=?
");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

// Handle update
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];

    $stmt = $pdo->prepare("UPDATE users SET username=? WHERE id=?");
    $stmt->execute([$username, $_SESSION['user_id']]);

    $stmt = $pdo->prepare("UPDATE students SET name=?, email=? WHERE id=?");
    $stmt->execute([$name, $email, $student['id']]);

    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Profile</title>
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
        <h1>My Profile</h1>

        <form method="POST" class="form">
            <div class="input"><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></div>
            <div class="input"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required></div>
            <div class="input"><label>Username</label><input type="text" name="username" value="<?= htmlspecialchars($student['username']) ?>" required></div>
            <button class="btn" type="submit" name="update">Update Profile</button>
        </form>
    </div>
</body>
</html>
