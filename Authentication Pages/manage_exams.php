<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}


// Fetch exams
$result = $conn->query("SELECT id, title, subject, exam_date FROM exams");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>
    <link rel="stylesheet" type="text/css" href="assest/manage_exams.css">
</head>
<body>
    <h1>Manage Exams</h1>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Subject</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo htmlspecialchars($row['exam_date']); ?></td>
                    <td>
                        <a href="edit_exam.php?exam_id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="delete_exam.php?exam_id=<?php echo $row['id']; ?>">Delete</a>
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
