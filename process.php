<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $age = trim($_POST["age"]);
    $gender = $_POST["gender"] ?? "";
    $course = trim($_POST["course"]);

    if (empty($fullname) || empty($email) || empty($age) || empty($gender) || empty($course)) {
        echo "<div class='message error'>All fields are required.</div>";
    } else {
        echo "<div class='message success'>";
        echo "<h3>Registration Successful!</h3>";
        echo "<p><strong>Name:</strong> $fullname</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Age:</strong> $age</p>";
        echo "<p><strong>Gender:</strong> $gender</p>";
        echo "<p><strong>Course:</strong> $course</p>";
        echo "</div>";
    }
}
?>

<a href="index.html">Go Back</a>

</div>

</body>
</html>
