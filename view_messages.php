
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM contact_messages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>News Portal</h1>
    <h2>Contact Messages</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <h3><?php echo htmlspecialchars($row['subject']); ?></h3>

        <p>
            <strong>Name:</strong>
            <?php echo htmlspecialchars($row['name']); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($row['email']); ?>
        </p>

        <p>
            <strong>Message:</strong>
            <?php echo nl2br(htmlspecialchars($row['message'])); ?>
        </p>

        <small>
            <?php echo htmlspecialchars($row['date']); ?>
        </small>

        <hr>

    <?php
        }
    } else {
        echo "<p>No messages available.</p>";
    }
    ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>
