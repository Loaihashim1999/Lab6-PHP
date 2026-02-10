<?php
// Include the protection layer
require "session_guard.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
</head>
<body>

    <h2>Welcome to the Admin Panel, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    
    <p>This is a protected administrative area.</p>
    
    <hr>
    <nav>
        <ul>
            <li><a href="dashboard.php">Go to Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

</body>
</html>