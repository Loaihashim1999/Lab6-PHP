<?php
require "session_guard.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h2>

<p>This page is protected.</p>
<p>You will be logged out after 10 seconds of inactivity.</p>

<nav>
    <a href="admin.php">Admin Panel</a> | 
    <a href="logout.php">Logout</a>
</nav>

</body>
</html>