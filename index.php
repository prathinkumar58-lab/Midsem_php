
<?php
include 'db.php';

$sql = "SELECT * FROM news ORDER BY id DESC LIMIT 5";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>News Portal</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            margin: 0;
            background-color: white;
            font-family: Arial, sans-serif;
        }

        .top-menu {
            background-color: #1e3a5f;
            padding: 18px 40px;
            display: flex;
            justify-content: flex-end;
            gap: 30px;
        }

        .top-menu a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .top-menu a:hover {
            text-decoration: underline;
        }

        .welcome {
            text-align: center;
            padding: 55px 20px;
            background-color: #f2f6fa;
        }

        .welcome h1 {
            color: #1e3a5f;
            margin-bottom: 15px;
        }

        .welcome p {
            color: #555;
            font-size: 17px;
        }

        .main-content {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .main-content h2 {
            color: #1e3a5f;
            margin-bottom: 25px;
        }

        .news-card {
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .news-card h3 {
            color: #1e3a5f;
            margin-top: 0;
        }

        .news-card p {
            line-height: 1.6;
        }

        .news-card a {
            color: #1e3a5f;
            font-weight: bold;
            text-decoration: none;
        }

        .news-card a:hover {
            text-decoration: underline;
        }

        .view-all {
            text-align: center;
            margin: 30px;
        }

        .view-all a {
            color: #1e3a5f;
            font-weight: bold;
        }

        .footer {
            background-color: #1e3a5f;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <div class="top-menu">
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="view_news.php">Latest News</a>
        <a href="about.php">About Us</a>
        <a href="contact.php">Contact Us</a>
    </div>

    <div class="welcome">
        <h1>Welcome to News Portal</h1>
        <h2>Stay Updated with Latest News</h2>
        <p>Read the latest news and stay informed.</p>
    </div>

    <div class="main-content">

        <h2>Latest News</h2>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>

            <div class="news-card">

                <h3>
                    <?php echo htmlspecialchars($row['title']); ?>
                </h3>

                <p>
                    Category:
                    <?php echo htmlspecialchars($row['category']); ?>
                </p>

                <p>
                    <?php echo htmlspecialchars(substr($row['description'], 0, 150)); ?>
                    ...
                </p>

                <small>
                    Published: <?php echo htmlspecialchars($row['date']); ?>
                </small>

                <p>
                    <a href="article.php?id=<?php echo $row['id']; ?>">
                        Read More
                    </a>
                </p>

            </div>

        <?php
            }
        } else {
            echo "<p>No news published yet.</p>";
        }
        ?>

        <div class="view-all">
            <a href="view_news.php">View All News</a>
        </div>

    </div>

    <div class="footer">
        <p>© 2026 News Portal. All Rights Reserved.</p>
    </div>

</body>
</html>
