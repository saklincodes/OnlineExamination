<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Student') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;
$answers = isset($_POST['answer']) ? $_POST['answer'] : [];

// Fetch all questions for the exam
$questions_query = $conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
$questions_query->bind_param("i", $exam_id);
$questions_query->execute();
$questions = $questions_query->get_result();

$total_questions = $questions->num_rows;
$correct_answers = 0;
$incorrect_answers = 0;

// Prepare the insert query for saving student answers
$insert_answer_query = $conn->prepare("INSERT INTO student_answers (exam_id, student_id, question_id, selected_answer) VALUES (?, ?, ?, ?)");

// Process each question
while ($question = $questions->fetch_assoc()) {
    $question_id = $question['id'];
    $correct_answer = $question['correct_answer']; // The correct answer (A, B, C, D)

    // Check if the student answered this question
    if (isset($answers[$question_id])) {
        $student_answer = $answers[$question_id];
    } else {
        // If the question is not answered, set answer to NULL
        $student_answer = NULL;
    }

    // Insert student's answer into the student_answers table
    $insert_answer_query->bind_param("iiis", $exam_id, $user_id, $question_id, $student_answer);
    $insert_answer_query->execute();

    // If the question was answered, compare student's answer with the correct answer
    if ($student_answer !== NULL && $student_answer == $correct_answer) {
        $correct_answers++;
    } elseif ($student_answer !== NULL) {
        $incorrect_answers++;
    }
}

// Calculate the score
$score = $correct_answers;

// Apply negative marking: for every 4 incorrect answers, deduct 1 mark
if ($incorrect_answers >= 4) {
    $negative_marks = floor($incorrect_answers / 4);
    $score -= $negative_marks;
}

// Make sure score doesn't drop below 0
if ($score < 0) {
    $score = 0;
}

// Insert the result into the results table
$insert_result_query = $conn->prepare("INSERT INTO results (student_id, exam_id, score) VALUES (?, ?, ?)");
$insert_result_query->bind_param("iii", $user_id, $exam_id, $score);
$insert_result_query->execute();

// Mark the exam as attempted in the student_exams table
$insert_attempt_query = $conn->prepare("INSERT INTO student_exams (student_id, exam_id) VALUES (?, ?)");
$insert_attempt_query->bind_param("ii", $user_id, $exam_id);
$insert_attempt_query->execute();

$conn->close();

// Redirect to the result page or dashboard
header('Location: dashboard.php');
exit();
?>
