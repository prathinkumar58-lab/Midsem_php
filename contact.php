
<?php
include 'db.php';

$message = "";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $user_message = $_POST['message'];

    $sql = "INSERT INTO contact_messages
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $email,
        $subject,
        $user_message
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Your message has been submitted successfully!";
    } else {
        $message = "Message submission failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - News Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Contact Us</h1>

    <h2>We Would Love to Hear From You</h2>

    <p>Send us your questions, suggestions and feedback.</p>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Your Name</label>
        <input type="text" name="name" required>

        <label>Your Email</label>
        <input type="email" name="email" required>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Your Message</label>
        <textarea name="message" rows="5" required></textarea>

        <button type="submit" name="submit">Send Message</button>

    </form>

    <p><a href="index.php">Back to Home</a></p>

</div>

</body>
</html>
