<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

if ($user_role == 'Admin') {
    // Admin: Fetch all students' exam results
    $results = $conn->query("SELECT results.exam_id, exams.title, results.score, results.student_id, users.full_name AS student_name
                             FROM results 
                             INNER JOIN exams ON results.exam_id = exams.id 
                             INNER JOIN users ON results.student_id = users.id
                             ORDER BY exams.exam_date DESC");
} else if ($user_role == 'Student') {
    // Student: Fetch only the logged-in student's exam results
    $results = $conn->query("SELECT results.exam_id, exams.title, results.score
                             FROM results 
                             INNER JOIN exams ON results.exam_id = exams.id 
                             WHERE results.student_id = $user_id 
                             ORDER BY exams.exam_date DESC");
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>
    <link rel="stylesheet" type="text/css" href="assest/manage_students.css">
</head>
<body>
    <h1><?php echo ($user_role == 'Admin') ? 'All Student Results' : 'My Exam Results'; ?></h1>
    <table>
        <thead>
            <tr>
                <?php if ($user_role == 'Admin'): ?>
                    <th>Student</th> <!-- Admin will see student names -->
                <?php endif; ?>
                <th>Exam</th>
                <th>Score</th>
                <th>Actions</th> <!-- New column for actions -->
            </tr>
        </thead>
        <tbody>
            <?php while ($result = $results->fetch_assoc()): ?>
            <tr>
                <?php if ($user_role == 'Admin'): ?>
                    <td><?php echo $result['student_name']; ?></td> <!-- Admin sees student name -->
                <?php endif; ?>
                <td><?php echo $result['title']; ?></td>
                <td><?php echo $result['score']; ?></td>
                <td>
                    <a href="view_student_answers.php?exam_id=<?php echo $result['exam_id']; ?>&student_id=<?php echo ($user_role == 'Admin') ? $result['student_id'] : $user_id; ?>">View Answers</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
   <footer> <a href="dashboard.php">Back to Dashboard</a></footer>
</body>
</html>
