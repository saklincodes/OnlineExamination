<?php
include "db.php";
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$exam_id = intval($_GET['exam_id']);
$student_id = intval($_GET['student_id']);

// Allow only Admin to view any student's answers; students can only view their own
if ($_SESSION['role'] != 'Admin' && $_SESSION['user_id'] != $student_id) {
    header('Location: login.php');
    exit();
}

// Fetch student's answers, correct answers, and options for each question
$answers_query = $conn->prepare("
    SELECT questions.id AS question_id, 
           questions.question_text, 
           student_answers.selected_answer, 
           questions.correct_answer,
           questions.option_a,
           questions.option_b,
           questions.option_c,
           questions.option_d
    FROM student_answers
    JOIN questions ON student_answers.question_id = questions.id
    WHERE student_answers.exam_id = ? AND student_answers.student_id = ?
");
$answers_query->bind_param('ii', $exam_id, $student_id);
$answers_query->execute();
$answers_result = $answers_query->get_result();

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Answers</title>
    <link rel="stylesheet" type="text/css" href="assest/view_student_answers.css">
</head>
<body>
    <h1>Student Answers</h1>
    <table>
        <thead>
            <tr>
                <th>Question No.</th>
                <th>Question</th>
                <th>Student Answer</th>
                <th>Correct Answer</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $question_number = 1; // Initialize question number
            while ($row = $answers_result->fetch_assoc()): 
                $selected_answer = $row['selected_answer'];
                $correct_answer = $row['correct_answer'];
                
                // Determine selected answer text
                $selected_answer_text = isset($row['option_' . strtolower($selected_answer)]) ? htmlspecialchars($row['option_' . strtolower($selected_answer)]) : 'Not Selected';
                
                // Determine correct answer text
                $correct_answer_text = isset($row['option_' . strtolower($correct_answer)]) ? htmlspecialchars($row['option_' . strtolower($correct_answer)]) : 'Not Available';

                // Determine row class based on answer correctness or if unanswered
                if ($selected_answer === null) {
                    $row_class = 'unanswered'; // For unanswered questions
                } elseif ($selected_answer === $correct_answer) {
                    $row_class = 'correct'; // For correct answers
                } else {
                    $row_class = 'incorrect'; // For incorrect answers
                }
            ?>
                <tr class="<?php echo $row_class; ?>">
                    <td><?php echo $question_number++; ?></td> <!-- Display question number -->
                    <td><?php echo htmlspecialchars($row['question_text']); ?></td>
                    <td><?php echo $selected_answer ? $selected_answer . ': ' . $selected_answer_text : 'Unanswered'; ?></td>
                    <td><?php echo $correct_answer . ': ' . $correct_answer_text; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="view_results.php">Back to Results</a>
</body>
</html>
