
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    function clean($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    $name = clean($_POST["fullname"] ?? "");
    $email = clean($_POST["email"] ?? "");
    $phone = clean($_POST["phone"] ?? "");
    $dob = clean($_POST["dob"] ?? "");
    $gender = clean($_POST["gender"] ?? "");
    $course = clean($_POST["course"] ?? "");
    $address = clean($_POST["address"] ?? "");

    if (
        strlen($name) < 3 ||
        !filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9]{10}$/', $phone) ||
        $dob === "" ||
        $gender === "" ||
        $course === "" ||
        $address === ""
    ) {
        die("Invalid information. Please go back and fill the form correctly.");
    }

} else {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="success-container">

        <div class="success-icon">✓</div>

        <h1>Registration Successful!</h1>

        <p class="subtitle">
            Your application has been submitted successfully.
        </p>

        <div class="details">

            <h2>Student Details</h2>

            <p><strong>Full Name:</strong> <?php echo $name; ?></p>

            <p><strong>Email:</strong> <?php echo $email; ?></p>

            <p><strong>Phone:</strong> <?php echo $phone; ?></p>

            <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>

            <p><strong>Gender:</strong> <?php echo $gender; ?></p>

            <p><strong>Course:</strong> <?php echo $course; ?></p>

            <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>

        </div>

        <a href="index.php" class="back-btn">Back to Registration</a>

    </div>

</body>
</html>
