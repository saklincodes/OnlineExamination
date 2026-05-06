<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

$exam_id = $_GET['exam_id'];

// Delete the exam record and associated questions and results
$conn->query("DELETE FROM questions WHERE exam_id = $exam_id");
$conn->query("DELETE FROM results WHERE exam_id = $exam_id");
$conn->query("DELETE FROM exams WHERE id = $exam_id");

$conn->close();

// Redirect back to manage exams page
header('Location: manage_exams.php');
exit();
