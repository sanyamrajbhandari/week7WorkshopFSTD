<?php
session_start();

// Must be logged in
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + 86400 * 30); // 30 days
    header("Location: dashboard.php");
    exit;
}

$currentTheme = $_COOKIE['theme'] ?? 'light';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Theme Preference</title>
</head>
<body>

<h2>Select Theme</h2>

<form method="POST">
    <select name="theme">
        <option value="light" <?= $currentTheme === 'light' ? 'selected' : '' ?>>Light Mode</option>
        <option value="dark" <?= $currentTheme === 'dark' ? 'selected' : '' ?>>Dark Mode</option>
    </select>
    <button type="submit">Save</button>
</form>

</body>
</html>
