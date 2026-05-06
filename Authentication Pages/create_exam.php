<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $duration = $_POST['duration'];
    $exam_date = $_POST['exam_date'];
    $exam_type = $_POST['exam_type'];

    // Insert exam details
    $stmt = $conn->prepare("INSERT INTO exams (title, subject, duration, exam_date, exam_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('ssiss', $title, $subject, $duration, $exam_date, $exam_type);

    if ($stmt->execute()) {
        header('Location: add_questions.php?exam_id=' . $conn->insert_id);
        exit();
    } else {
        $error = 'Error: ' . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Exam</title>
    <link rel="stylesheet" type="text/css" href="assest/create_exam.css">
</head>
<body>
    <form action="create_exam.php" method="post">
        <h2>Create Exam</h2>
        <?php if (isset($error)) { echo '<p class="error">' . $error . '</p>'; } ?>
        <label>Exam Title:</label>
        <input type="text" name="title" required>
        <label>Subject:</label>
        <input type="text" name="subject" required>
        <label>Duration (minutes):</label>
        <input type="number" name="duration" required>
        <label>Date and Time of Exam:</label>
        <input type="datetime-local" name="exam_date" required>
        <label>Exam Type:</label>
        <select name="exam_type">
            <option value="MCQ">MCQ</option>
            <option value="Descriptive">Descriptive</option>
        </select>
        <button type="submit">Create Exam</button>

        
    <!-- Back to Dashboard Button -->
    <a href="dashboard.php" class="btn-dashboard">Back to Dashboard</a>
    </form>

</body>
</html>
