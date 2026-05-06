<?php
include "db.php";
session_start();

// Redirect if not logged in or not an Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

$question_id = isset($_GET['question_id']) ? intval($_GET['question_id']) : 0;
$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

// Redirect if question_id or exam_id is invalid
if ($question_id == 0 || $exam_id == 0) {
    header('Location: edit_exam.php?exam_id=' . $exam_id);
    exit();
}

// Fetch question details
$question = $conn->query("SELECT * FROM questions WHERE id = $question_id")->fetch_assoc();
if (!$question) {
    header('Location: edit_exam.php?exam_id=' . $exam_id);
    exit();
}

// Handle form submission for updating question
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question_text = $conn->real_escape_string(trim($_POST['question_text']));
    $option_a = $conn->real_escape_string(trim($_POST['option_a']));
    $option_b = $conn->real_escape_string(trim($_POST['option_b']));
    $option_c = $conn->real_escape_string(trim($_POST['option_c']));
    $option_d = $conn->real_escape_string(trim($_POST['option_d']));
    $correct_answer = $conn->real_escape_string(trim($_POST['correct_answer']));

    $update_query = "UPDATE questions SET 
                        question_text = '$question_text', 
                        option_a = '$option_a', 
                        option_b = '$option_b', 
                        option_c = '$option_c', 
                        option_d = '$option_d', 
                        correct_answer = '$correct_answer' 
                     WHERE id = $question_id";
    
    $conn->query($update_query);

    header('Location: edit_exam.php?exam_id=' . $exam_id);
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question</title>
    <link rel="stylesheet" href="assest/edit_question.css">
</head>
<body>
    <div class="dashboard">
        <h1>Edit Question</h1>
        <form method="POST" action="">
            <label for="question_text">Question Text:</label>
            <textarea id="question_text" name="question_text" required><?php echo htmlspecialchars($question['question_text']); ?></textarea>

            <label for="option_a">Option A:</label>
            <input type="text" id="option_a" name="option_a" value="<?php echo htmlspecialchars($question['option_a']); ?>" required>

            <label for="option_b">Option B:</label>
            <input type="text" id="option_b" name="option_b" value="<?php echo htmlspecialchars($question['option_b']); ?>" required>

            <label for="option_c">Option C:</label>
            <input type="text" id="option_c" name="option_c" value="<?php echo htmlspecialchars($question['option_c']); ?>" required>

            <label for="option_d">Option D:</label>
            <input type="text" id="option_d" name="option_d" value="<?php echo htmlspecialchars($question['option_d']); ?>" required>

            <label for="correct_answer">Correct Answer:</label>
            <input type="text" id="correct_answer" name="correct_answer" value="<?php echo htmlspecialchars($question['correct_answer']); ?>" required>

            <button type="submit">Update Question</button>
        </form>
        <!-- Back to Previous Page Button -->
        <button class="btn-back" onclick="window.history.back()">Back</button>
    </div>
</body>
</html>
