
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    $sql = "INSERT INTO news (title, description, category)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $title, $description, $category);

    if (mysqli_stmt_execute($stmt)) {
        $message = "News added successfully!";
    } else {
        $message = "Error adding news!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>News Portal</h1>
    <h2>Add News</h2>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <label>News Title</label>
        <input type="text" name="title" required>

        <label>News Category</label>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Technology">Technology</option>
            <option value="Sports">Sports</option>
            <option value="Education">Education</option>
            <option value="Business">Business</option>
            <option value="Politics">Politics</option>
            <option value="Entertainment">Entertainment</option>
        </select>

        <label>News Description</label>
        <textarea name="description" rows="6" required></textarea>

        <button type="submit" name="submit">Publish News</button>

    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>
