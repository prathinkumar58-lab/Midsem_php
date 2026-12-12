
<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Article not found.");
}

$id = $_GET['id'];

$sql = "SELECT * FROM news WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$article = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>News Article</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>News Portal</h1>

    <?php if ($article) { ?>

        <h2><?php echo htmlspecialchars($article['title']); ?></h2>

        <p>
            <?php echo nl2br(htmlspecialchars($article['description'])); ?>
        </p>

        <small>
            Published on:
            <?php echo htmlspecialchars($article['date']); ?>
        </small>

    <?php } else { ?>

        <p>Article not found.</p>

    <?php } ?>

    <hr>

    <a href="view_news.php">Back to Latest News</a>

</div>

</body>
</html>
