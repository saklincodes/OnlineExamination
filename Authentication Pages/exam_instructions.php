<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Student') {
    header('Location: login.php');
    exit();
}

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
if (!$exam_id) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam Instructions</title>
    <link rel="stylesheet" type="text/css" href="styele.css">
</head>
<body>
    <h1>Exam Instructions</h1>
    <p>Please read the following instructions carefully before starting the exam:</p>
    <ul>
        <li>The exam will last for the duration specified in the next screen.</li>
        <li>You will not be able to navigate away from the exam screen once it starts.</li>
        <li>Ensure a stable internet connection during the exam.</li>
        <li>All questions must be answered before the time runs out.</li>
        <li>Your answers will be automatically submitted when the time is up.</li>
    </ul>
    <a href="take_exam.php?exam_id=<?php echo $exam_id; ?>">Start Exam</a>
        <!-- Back to Dashboard Button -->
        <a href="dashboard.php" class="btn-dashboard">Back to Dashboard</a>
</body>
</html>
