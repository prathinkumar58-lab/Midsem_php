

<?php
$conn = mysqli_connect("localhost", "root", "", "news_portal");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
