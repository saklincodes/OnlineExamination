<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = ''; // Initialize $message variable

// Fetch user details
$result = $conn->query("SELECT * FROM users WHERE id = $user_id");
if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    $user = array(
        'full_name' => '',
        'email' => '',
        'department' => '',
        'roll_number' => '',
        'registration_number' => '',
        'birth_date' => '',
        'mobile_number' => ''
    );
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $department = $conn->real_escape_string($_POST['department']);
    $roll_number = $conn->real_escape_string($_POST['roll_number']);
    $registration_number = $conn->real_escape_string($_POST['registration_number']);
    $birth_date = $conn->real_escape_string($_POST['birth_date']);
    $mobile_number = $conn->real_escape_string($_POST['mobile_number']);

    if (!empty($_POST['password'])) {
        $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $conn->query("UPDATE users SET full_name='$full_name', email='$email', password_hash='$password_hash', department='$department', roll_number='$roll_number', registration_number='$registration_number', birth_date='$birth_date', mobile_number='$mobile_number' WHERE id=$user_id");
    } else {
        $conn->query("UPDATE users SET full_name='$full_name', email='$email', department='$department', roll_number='$roll_number', registration_number='$registration_number', birth_date='$birth_date', mobile_number='$mobile_number' WHERE id=$user_id");
    }

    $message = 'Profile updated successfully.';
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="assest/profile.css">
  
</head>
<body>


    <div class="container">
        
        <form action="profile.php" method="post">
        <h1>Profile</h1>
        <?php if (!empty($message)): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label for="department">Department:</label>
            <input type="text" id="department" name="department" value="<?php echo htmlspecialchars($user['department']); ?>" required>

            <label for="roll_number">Roll Number:</label>
            <input type="text" id="roll_number" name="roll_number" value="<?php echo htmlspecialchars($user['roll_number']); ?>" required>

            <label for="registration_number">Registration Number:</label>
            <input type="text" id="registration_number" name="registration_number" value="<?php echo htmlspecialchars($user['registration_number']); ?>">

            <label for="birth_date">Birth Date:</label>
            <input type="date" id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($user['birth_date']); ?>">

            <label for="mobile_number">Mobile Number:</label>
            <input type="text" id="mobile_number" name="mobile_number" value="<?php echo htmlspecialchars($user['mobile_number']); ?>">

            <label for="password">New Password (leave blank if not changing):</label>
            <input type="password" id="password" name="password">

            <button type="submit">Update Profile</button>
            <a href="dashboard.php" class="back-link">Back to Dashboard</a>
        </form>
       
    </div>
    
</body>
</html>
