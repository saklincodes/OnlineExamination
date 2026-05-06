<?php
session_start();
include "db.php";

// Check if user is an admin and logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

// Initialize variables
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exam_id = $_POST['exam_id'];
    $question_text = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];

    // Insert question details
    $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('issssss', $exam_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer);

    if ($stmt->execute()) {
        $success = 'Question added successfully!';
        
        // Redirect after successful submission to avoid form resubmission on reload
        header("Location: add_questions.php?success=1");
        exit();
    } else {
        $error = 'Error: ' . $stmt->error;
    }

    $stmt->close();
}

// Check if a success message is needed
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = 'Question added successfully!';
}

// Fetch available exams for the dropdown
$exams = [];
$stmt = $conn->prepare("SELECT id, title FROM exams");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $exams[] = $row;
}
$stmt->close();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Questions</title>
    <link rel="stylesheet" type="text/css" href="assest/add_question.css">
</head>
<body>
    <div class="container">
        <h2>Add Questions</h2>

        <?php if (!empty($error)) { echo '<p class="error">' . $error . '</p>'; } ?>
        <?php if (!empty($success)) { echo '<p class="success">' . $success . '</p>'; } ?>

        <form action="add_questions.php" method="post">
            <!-- Exam Selection -->
            <div class="form-group">
                <label for="exam_id">Select Exam:</label>
                <select id="exam_id" name="exam_id" required>
                    <option value="">Select Exam</option>
                    <?php foreach ($exams as $exam): ?>
                        <option value="<?php echo htmlspecialchars($exam['id']); ?>">
                            <?php echo htmlspecialchars($exam['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Question and Options -->
            <div class="form-group">
                <label for="question">Question:</label>
                <input type="text" id="question" name="question" required>
            </div>

            <div class="form-group">
                <label for="option_a">Option A:</label>
                <input type="text" id="option_a" name="option_a" required>
            </div>

            <div class="form-group">
                <label for="option_b">Option B:</label>
                <input type="text" id="option_b" name="option_b" required>
            </div>

            <div class="form-group">
                <label for="option_c">Option C:</label>
                <input type="text" id="option_c" name="option_c" required>
            </div>

            <div class="form-group">
                <label for="option_d">Option D:</label>
                <input type="text" id="option_d" name="option_d" required>
            </div>

            <div class="form-group">
                <label for="correct_answer">Correct Answer:</label>
                <input type="text" id="correct_answer" name="correct_answer" required>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-submit">Add Question</button>
        </form>


        <!-- Back to Dashboard Button -->
        <a href="dashboard.php" class="btn-dashboard">Back to Dashboard</a>
    </div>

</body>
</html>
