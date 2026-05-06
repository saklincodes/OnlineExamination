<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

$question_id = isset($_GET['question_id']) ? intval($_GET['question_id']) : 0;
$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

if ($question_id == 0 || $exam_id == 0) {
    header('Location: edit_exam.php?exam_id=' . $exam_id);
    exit();
}

// Delete the question
$stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
$stmt->bind_param("i", $question_id);
$stmt->execute();
$stmt->close();

// Redirect back to the exam editing page
header('Location: edit_exam.php?exam_id=' . $exam_id);
exit();
?>
