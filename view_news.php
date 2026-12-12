
<?php
include 'db.php';

$search = "";
$category = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

if (isset($_GET['category'])) {
    $category = $_GET['category'];
}

$sql = "SELECT * FROM news WHERE title LIKE ?";

if ($category != "") {
    $sql .= " AND category = ?";
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

$searchTerm = "%" . $search . "%";

if ($category != "") {
    mysqli_stmt_bind_param($stmt, "ss", $searchTerm, $category);
} else {
    mysqli_stmt_bind_param($stmt, "s", $searchTerm);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latest News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="news-page">

    <h1>News Portal</h1>
    <h2>Latest News</h2>

    <form method="GET">

        <input type="text" name="search"
        placeholder="Search news by title"
        value="<?php echo htmlspecialchars($search); ?>">

        <select name="category">
            <option value="">All Categories</option>
            <option value="Technology">Technology</option>
            <option value="Sports">Sports</option>
            <option value="Education">Education</option>
            <option value="Business">Business</option>
            <option value="Politics">Politics</option>
            <option value="Entertainment">Entertainment</option>
        </select>

        <button type="submit">Search</button>

        <a href="view_news.php">Show All</a>

    </form>

    <hr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>

        <h3><?php echo htmlspecialchars($row['title']); ?></h3>

        <p>
            Category:
            <?php echo htmlspecialchars($row['category']); ?>
        </p>

        <p>
            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
        </p>

        <small>
            <?php echo htmlspecialchars($row['date']); ?>
        </small>

        <p>
            <a href="article.php?id=<?php echo $row['id']; ?>">Read More</a>
        </p>

        <p>
            <a href="edit_news.php?id=<?php echo $row['id']; ?>">Edit News</a>
        </p>

        <p>
            <a href="delete_news.php?id=<?php echo $row['id']; ?>"
            onclick="return confirm('Are you sure you want to delete this news?');">
                Delete News
            </a>
        </p>

        <hr>

    <?php
        }
    } else {
        echo "<p>No news found.</p>";
    }
    ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>
