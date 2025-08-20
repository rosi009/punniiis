<?php
session_start();

// Redirect if already logged in
if(isset($_SESSION['role'])){
    if($_SESSION['role'] === 'admin'){
        header("Location: admin/index.php");
        exit;
    } elseif($_SESSION['role'] === 'student'){
        header("Location: student/index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Student Management System</h1>
        <div>
            <a class="btn" href="auth/login.php">Login</a>
            <a class="btn ghost" href="auth/register.php">Register</a>
        </div>
    </div>
</body>
</html>
