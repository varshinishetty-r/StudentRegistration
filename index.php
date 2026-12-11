
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

    <div class="form-container">

        <h1>Student Registration</h1>
        <p class="subtitle">Enter your details to complete registration</p>

        <form action="process.php" method="POST" id="registrationForm">

            <label>Full Name</label>
            <input type="text" name="fullname" id="fullname"
                   placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email" id="email"
                   placeholder="Enter your email address" required>

            <label>Phone Number</label>
            <input type="tel" name="phone" id="phone"
                   placeholder="Enter 10 digit phone number"
                   maxlength="10" pattern="[0-9]{10}" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Female">Female</option>
                <option value="Male">Male</option>
                <option value="Other">Other</option>
            </select>

            <label>Course</label>
            <select name="course" required>
                <option value="">Select Course</option>
                <option value="Computer Science">Computer Science</option>
                <option value="Information Science">Information Science</option>
                <option value="Electronics">Electronics</option>
                <option value="Mechanical">Mechanical</option>
                <option value="Civil">Civil</option>
            </select>

            <label>Address</label>
            <textarea name="address" rows="4"
                      placeholder="Enter your address" required></textarea>

            <button type="submit">Submit Registration</button>

            <button type="reset" class="reset-btn">Clear Form</button>

        </form>

    </div>

    <script src="script.js"></script>

</body>
</html>
