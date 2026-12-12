
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("News not found!");
}

$id = (int) $_GET['id'];
$message = "";

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "UPDATE news SET title = ?, description = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ssi", $title, $description, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: view_news.php");
        exit();
    } else {
        $message = "News update failed!";
    }
}

$sql = "SELECT * FROM news WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$news = mysqli_fetch_assoc($result);

if (!$news) {
    die("News not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>News Portal</h1>
    <h2>Edit News</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <label>News Title</label>
        <input type="text" name="title"
        value="<?php echo htmlspecialchars($news['title']); ?>"
        required>

        <label>News Description</label>
        <textarea name="description" rows="6"
        required><?php echo htmlspecialchars($news['description']); ?></textarea>

        <button type="submit" name="update">Update News</button>

    </form>

    <p><a href="view_news.php">Back to Latest News</a></p>

</div>

</body>
</html>
