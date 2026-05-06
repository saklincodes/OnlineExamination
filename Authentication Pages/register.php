<?php
include "db.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $department = $_POST['department'];
    $roll_number = $_POST['roll_number'];
    $registration_number = $_POST['registration_number'];
    $birth_date = $_POST['birth_date'];
    $mobile_number = $_POST['mobile_number'];

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $error = 'Email already exists.';
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash, department, roll_number, registration_number, birth_date, mobile_number, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Student')");
        $stmt->bind_param('ssssssss', $full_name, $email, $password, $department, $roll_number, $registration_number, $birth_date, $mobile_number);
        
        if ($stmt->execute()) {
            $success = 'Registration successful!';
            // Optionally, send a confirmation email here
        } else {
            $error = 'Error: ' . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    

   
<link rel="stylesheet" href="assest/register.css" type="text/css">
<!-- FontAwesome for the eye icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


</head>
<body>
<div class="form-container">
    <h2>Register</h2>
    <?php if (isset($error)) { echo '<p class="error">' . $error . '</p>'; } ?>
    <?php if (isset($success)) { echo '<p class="success">' . $success . '</p>'; } ?>
    <form action="register.php" method="post">
        <div class="form-group">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <!-- Two fields in one row -->
        <div class="form-row">
            <div class="form-group">
            <label for="department">Department:</label>
                <select id="department" name="department" required>
                    <option value="" disabled selected>Select Department</option>
                    <option value="Computer Science and Technology">Computer Science and Technology</option>
                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                    <option value="Civil Engineering">Civil Engineering</option>
                    <option value="Electrical Engineering">Electrical Engineering</option>
                    <option value="Electronics Engineering">Electronics Engineering</option>
                </select>
            </div>
            <div class="form-group">
                <label for="roll_number">Roll Number:</label>
                <input type="text" id="roll_number" name="roll_number" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="registration_number">Registration Number:</label>
                <input type="text" id="registration_number" name="registration_number" required>
            </div>
            <div class="form-group">
                <label for="birth_date">Birth Date:</label>
                <input type="date" id="birth_date" name="birth_date" required>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <div class="password-container">
                <input type="password" id="password" name="password" required>
                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
            </div>
        </div>

        <div class="form-group">
            <label for="mobile_number">Mobile Number:</label>
            <input type="text" id="mobile_number" name="mobile_number" required>
        </div>

        <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Already have an account? Login</a> | <a href="forgot_password.php">Forgot Password?</a></p>
</div>

    <script src="assets/js/smooth-scroll.js"></script>
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function() {
            // Toggle the password input type
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle the eye icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>
