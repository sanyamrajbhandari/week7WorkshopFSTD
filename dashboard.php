<?php
session_start();

// 1. Check login
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// 2. Read theme cookie
$theme = $_COOKIE['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?= $theme === 'dark' ? '#000' : '#fff' ?>;
            color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;
            font-family: Arial;
        }
    </style>
</head>
<body>

<h1>Welcome to Dashboard</h1>

<a href="preference.php">Change Theme</a>

<form action="logout.php" method="POST">
    <button type="submit">Logout</button>
</form>

</body>
</html>
