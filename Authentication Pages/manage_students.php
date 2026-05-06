<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

// Fetch students
$result = $conn->query("SELECT id, full_name, email FROM users WHERE role = 'Student'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" type="text/css" href="assest/manage_students.css">
</head>
<body>
    <h1>Manage Students</h1>
    <table>
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <a href="edit_student.php?student_id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete_student.php?student_id=<?php echo $row['id']; ?>">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Back to Dashboard Button -->
    <a href="dashboard.php" class="btn-dashboard">Back to Dashboard</a>

    <?php $conn->close(); ?>
</body>
</html>
