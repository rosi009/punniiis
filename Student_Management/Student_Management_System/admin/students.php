<?php
session_start();
require_once("../config/db.php");

// Ensure admin is logged in
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$error = "";
$success = "";

// Handle Add Student
if(isset($_POST['add'])){
    $username = trim($_POST['username']);
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if username already exists in users table
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);

    if($stmt->fetch()){
        $error = "Username already exists!";
    } else {
        // Insert into users
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
        if($stmt->execute([$username,$hash,'student'])){
            // Get user_id
            $user_id = $pdo->lastInsertId();

            // Insert into students
            $stmt2 = $pdo->prepare("INSERT INTO students (user_id, name, email) VALUES (?,?,?)");
            $stmt2->execute([$user_id, $name, $email]);

            $success = "Student added successfully!";
        } else {
            $error = "Failed to add student!";
        }
    }
}

// Fetch all students
$students = $pdo->query("
    SELECT s.id, u.username, s.name, s.email, s.phone, s.created_at
    FROM students s
    JOIN users u ON s.user_id = u.id
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Students</title>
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
    <h1>Manage Students</h1>

    <?php if($error) echo "<p class='alert' style='color:red;'>$error</p>"; ?>
    <?php if($success) echo "<p class='alert' style='color:green;'>$success</p>"; ?>

    <h2>Add New Student</h2>
    <form method="POST" class="form">
        <div class="input">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="input">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="input">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="input">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <button class="btn" type="submit" name="add">Add Student</button>
    </form>

    <h2>All Students</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Username</th><th>Name</th><th>Email</th><th>Phone</th><th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $s): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['username']) ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td><?= htmlspecialchars($s['phone']) ?></td>
                <td><?= $s['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
