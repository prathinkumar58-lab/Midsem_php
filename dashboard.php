
<?php
session_start();

if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>News Portal Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body style="background-color:white; margin:0;">

<div class="dashboard">

    <h1>News Portal</h1>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>

    <p>You have successfully logged in.</p>

    <hr>

    <h3>News Portal Menu</h3>

    <p><a href="view_news.php">View News</a></p>

    <p><a href="add_news.php">Add News</a></p>

    <p><a href="logout.php">Logout</a></p>

</div>

</body>
</html>
<a href="view_messages.php">View Contact Messages</a>