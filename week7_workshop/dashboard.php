<?php
session_start();

/* Session check */
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

/* Theme cookie */
$theme = $_COOKIE['theme'] ?? 'light';

/* Logout logic */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?= $theme === 'dark' ? '#000' : '#fff' ?>;
            color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;
        }
    </style>
</head>
<body>

<h1>Welcome, <?= $_SESSION['username']; ?></h1>

<a href="preference.php">Change Theme</a>

<br><br>

<form method="post">
    <button type="submit" name="logout">Logout</button>
</form>

</body>
</html>
