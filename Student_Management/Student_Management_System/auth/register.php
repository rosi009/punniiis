<?php
session_start();
require_once("../config/db.php");

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $email    = trim($_POST['email']); // Optional email input

    // Check if username already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    if($stmt->fetch()){
        $error = "Username already exists!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
        if($stmt->execute([$username,$hash,$role])){
            // If student, insert into students table
            if($role === 'student'){
                $user_id = $pdo->lastInsertId();
                $stmt2 = $pdo->prepare("INSERT INTO students (user_id, name, email) VALUES (?, ?, ?)");
                $stmt2->execute([$user_id, $username, $email]);
            }
            $success = "Account created! You can <a href='login.php'>login</a> now.";
        } else {
            $error = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register - Student Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container" style="max-width:400px;margin:60px auto;">
    <div class="card">
        <h2>Register</h2>
        <p class="muted">Create a new account</p>

        <?php if($error): ?>
            <p style="color:#ef4444; margin-bottom:10px;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if($success): ?>
            <p style="color:#22c55e; margin-bottom:10px;"><?= $success ?></p>
        <?php endif; ?>

        <form method="POST" class="form">
            <div class="input">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="input">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="input">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="input">
                <label>Role</label>
                <select name="role" required>
                    <option value="">--Select--</option>
                    <option value="admin">Admin</option>
                    <option value="student">Student</option>
                </select>
            </div>
            <button class="btn" type="submit">Register</button>
            <a class="btn ghost" href="login.php">Login</a>
        </form>
    </div>
</div>
</body>
</html>
