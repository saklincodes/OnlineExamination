<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Student') {
    header('Location: login.php');
    exit();
}

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
$user_id = $_SESSION['user_id'];

// Check if the student has already taken the exam
$check_attempt_query = $conn->prepare("SELECT * FROM student_exams WHERE student_id = ? AND exam_id = ?");
$check_attempt_query->bind_param("ii", $user_id, $exam_id);
$check_attempt_query->execute();
$check_attempt_result = $check_attempt_query->get_result();

if ($check_attempt_result->num_rows > 0) {
    echo '<div class="attempt-message">';
    echo '<p class="message-text">You have already attempted this exam.</p>';
    echo '<a href="dashboard.php" class="back-link">Go back to Dashboard</a>';
    echo '</div>';
    exit();
}

// Fetch exam details
$exam_query = $conn->prepare("SELECT * FROM exams WHERE id = ?");
$exam_query->bind_param("i", $exam_id);
$exam_query->execute();
$exam = $exam_query->get_result()->fetch_assoc();

$questions_query = $conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
$questions_query->bind_param("i", $exam_id);
$questions_query->execute();
$questions = $questions_query->get_result();

// Set exam duration in seconds
$exam_duration = $exam['duration'] * 60;

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Take Exam</title>
    <link rel="stylesheet" type="text/css" href="assest/take_exam.css">
    
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var duration = <?php echo $exam_duration; ?>;
            var timerDisplay = document.getElementById('exam-timer');
            var form = document.getElementById('exam-form');

            // Get exam start time from localStorage, or set it to current time
            var startTime = localStorage.getItem('examStartTime_' + <?php echo $exam_id; ?>) || Date.now();
            localStorage.setItem('examStartTime_' + <?php echo $exam_id; ?>, startTime);

            var timeElapsed = Math.floor((Date.now() - startTime) / 1000); // Calculate time elapsed in seconds
            var remainingTime = duration - timeElapsed;

            function updateTimer() {
                if (remainingTime <= 0) {
                    clearInterval(timerInterval);
                    form.submit(); // Automatically submit the form when time is up
                    localStorage.removeItem('examStartTime_' + <?php echo $exam_id; ?>); // Clear start time after submission
                } else {
                    var minutes = Math.floor(remainingTime / 60);
                    var seconds = remainingTime % 60;
                    timerDisplay.textContent = minutes + ":" + (seconds < 10 ? '0' : '') + seconds;
                    remainingTime--;
                }
            }

            // Initial update of the timer
            updateTimer();
            var timerInterval = setInterval(updateTimer, 1000);
        });
    </script>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1 class="exam-title"><?php echo htmlspecialchars($exam['title']); ?> - Take Exam</h1>
        </header>
        <main class="main-content">
            <section class="exam-details">
                <p class="exam-duration">Duration: <?php echo htmlspecialchars($exam['duration']); ?> minutes</p>
                <p class="time-remaining">Time Remaining: <span id="exam-timer"></span></p>
            </section>
            <section class="questions-section">
                <form id="exam-form" action="submit_exam.php" method="post">
                    <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($exam_id); ?>">
                    <?php
                    $question_number = 1;
                    while ($question = $questions->fetch_assoc()): ?>
                    <div class="question-item">
                        <p class="question-text"><?php echo $question_number; ?>: <?php echo htmlspecialchars($question['question_text']); ?></p>
                        <div class="options">
                            <label class="option-label">
                                <input type="radio" name="answer[<?php echo htmlspecialchars($question['id']); ?>]" value="A"> <?php echo htmlspecialchars($question['option_a']); ?>
                            </label><br>
                            <label class="option-label">
                                <input type="radio" name="answer[<?php echo htmlspecialchars($question['id']); ?>]" value="B"> <?php echo htmlspecialchars($question['option_b']); ?>
                            </label><br>
                            <label class="option-label">
                                <input type="radio" name="answer[<?php echo htmlspecialchars($question['id']); ?>]" value="C"> <?php echo htmlspecialchars($question['option_c']); ?>
                            </label><br>
                            <label class="option-label">
                                <input type="radio" name="answer[<?php echo htmlspecialchars($question['id']); ?>]" value="D"> <?php echo htmlspecialchars($question['option_d']); ?>
                            </label>
                        </div>
                    </div>
                    <?php
                    $question_number++;
                    endwhile; ?>
                    <button type="submit" class="submit-button">Submit Exam</button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
