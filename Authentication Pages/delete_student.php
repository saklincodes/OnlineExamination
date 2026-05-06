<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

$student_id = $_GET['student_id'];

// Delete student record
$conn->query("DELETE FROM users WHERE id = $student_id AND role = 'Student'");

$conn->close();

// Redirect back to manage students page
header('Location: manage_students.php');
exit();
