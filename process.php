<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Response</title>
    <link rel="stylesheet" href="index-style.css">
</head>
<body>
<div id="wrapper">
    <section id="response">
        <h2>Form Submission</h2>
        <?php
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $errors = [];

        if (empty($name)) {
            $errors[] = "Name is required.";
        }

        if (empty($email))  {
            $errors[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }

        if (empty($message)) {
            $errors[] = "Message is required.";
        }

        if (!empty($errors)) {
            echo "<p style='color:#f87171;'><strong>Please fix the following errors:</strong></p>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li style='color:#f87171;'>$error</li>";
            }
            echo "</ul>";
            echo "<br><a href='index.php'>Go back</a>";
        } else {
            $safeName = htmlspecialchars($name);
            $safeEmail = htmlspecialchars($email);
            $safeMessage = htmlspecialchars($message);

             echo "<p style='color:#4ade80;'>Thank you, <strong>$safeName</strong>! Your message has been received.</p>";
             echo "<p>We will get back to you at <strong>$safeEmail</strong>. </p>";
             echo "<p><strong>Your message:</strong> $safeMessage</p>";
             echo "<br><a href='index.php'>Go back to homepage</a>";
        }
        ?>
      </section>
</div>
</body>
</html>