<?php
include "db.php";
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: login.php');
    exit();
}

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
if ($exam_id == 0) {
    header('Location: manage_exams.php');
    exit();
}

// Fetch exam details
$exam = $conn->query("SELECT * FROM exams WHERE id = $exam_id")->fetch_assoc();
if (!$exam) {
    header('Location: manage_exams.php');
    exit();
}

// Handle form submission for updating exam details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $exam_date = $conn->real_escape_string($_POST['exam_date']);
    $duration = intval($_POST['duration']);

    $conn->query("UPDATE exams SET title='$title', subject='$subject', exam_date='$exam_date', duration=$duration WHERE id=$exam_id");

    header("Location: edit_exam.php?exam_id=$exam_id");
    exit();
}

// Fetch questions for the selected exam
$questions = $conn->query("SELECT id, question_text, correct_answer FROM questions WHERE exam_id = $exam_id");

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Exam</title>
    <link rel="stylesheet" type="text/css" href="assest/edit_exam.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Exam: <?php echo htmlspecialchars($exam['title']); ?></h1>
        </header>
        
        <!-- Exam Details Form -->
        <section class="form-section">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">Exam Title:</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($exam['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($exam['subject']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="exam_date">Exam Date:</label>
                    <input type="datetime-local" id="exam_date" name="exam_date" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($exam['exam_date']))); ?>" required>
                </div>
                <div class="form-group">
                    <label for="duration">Duration (in minutes):</label>
                    <input type="number" id="duration" name="duration" value="<?php echo htmlspecialchars($exam['duration']); ?>" required>
                </div>
                <button type="submit">Update Exam</button>
            </form>
        </section>

        <section class="questions-section">
            <h2>Questions for This Exam</h2>
            <table>
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Correct Answer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $questions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['question_text']); ?></td>
                            <td><?php echo htmlspecialchars($row['correct_answer']); ?></td>
                            <td>
                                <a href="edit_question.php?question_id=<?php echo $row['id']; ?>&exam_id=<?php echo $exam_id; ?>" class="btn edit-btn">Edit</a>
                                <a href="delete_question.php?question_id=<?php echo $row['id']; ?>&exam_id=<?php echo $exam_id; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this question?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <div class="quick-links">
            <a href="add_questions.php?exam_id=<?php echo $exam_id; ?>" class="btn add-btn">Add More Questions</a>
            <a href="manage_exams.php" class="btn back-btn">Back to Manage Exams</a>
        </div>
    </div>
</body>
</html>
