<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

$student_id = $_GET['student_id'];
$message = '';

// Fetch student details
$result = $conn->query("SELECT * FROM users WHERE id = $student_id AND role = 'Student'");
$student = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $roll_number = $_POST['roll_number'];
    $registration_number = $_POST['registration_number'];
    $birth_date = $_POST['birth_date'];
    $mobile_number = $_POST['mobile_number'];

    // Update student details
    $conn->query("UPDATE users SET 
        full_name='$full_name', 
        email='$email', 
        department='$department', 
        roll_number='$roll_number', 
        registration_number='$registration_number', 
        birth_date='$birth_date', 
        mobile_number='$mobile_number' 
        WHERE id=$student_id");

    $message = 'Student details updated successfully.';
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="assest/edit_student.css">
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="edit_student.php?student_id=<?php echo $student_id; ?>" method="post">
            <div class="form-group">
                <label for="full_name">Full Name:</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="department">Department:</label>
                <input type="text" name="department" value="<?php echo htmlspecialchars($student['department']); ?>" required>
            </div>
            <div class="form-group">
                <label for="roll_number">Roll Number:</label>
                <input type="text" name="roll_number" value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
            </div>
            <div class="form-group">
                <label for="registration_number">Registration Number:</label>
                <input type="text" name="registration_number" value="<?php echo htmlspecialchars($student['registration_number']); ?>" required>
            </div>
            <div class="form-group">
                <label for="birth_date">Birth Date:</label>
                <input type="date" name="birth_date" value="<?php echo htmlspecialchars($student['birth_date']); ?>" required>
            </div>
            <div class="form-group">
                <label for="mobile_number">Mobile Number:</label>
                <input type="text" name="mobile_number" value="<?php echo htmlspecialchars($student['mobile_number']); ?>" required>
            </div>
            <button type="submit" class="btn">Update Student</button>
        </form>
        <a href="manage_students.php" class="btn-back">Back to Manage Students</a>
    </div>
</body>
</html>
