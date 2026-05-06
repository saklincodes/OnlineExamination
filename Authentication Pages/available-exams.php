<?php
include "db.php";
session_start();

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Student') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Set timezone to India
date_default_timezone_set('Asia/Kolkata');

// Fetch exams where the exam date and time are in the future and the student has not taken them yet
$query = "
    SELECT id, title, exam_date
    FROM exams 
    WHERE exam_date > NOW() - INTERVAL 2 HOUR AND id NOT IN (
        SELECT exam_id FROM student_exams WHERE student_id = $user_id
    )
    ORDER BY exam_date ASC
";

$result = $conn->query($query);

if ($result === false) {
    die("Error fetching exams: " . $conn->error);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Exams</title>
    <link rel="stylesheet" href="assest/available-exams.css">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function updateTimers() {
                var now = new Date().getTime();
                var timers = document.querySelectorAll('.exam-timer');

                timers.forEach(function(timer) {
                    var startTime = new Date(timer.getAttribute('data-start-time')).getTime();
                    var twoHoursLater = startTime + 2 * 60 * 60 * 1000; // 2 hours in milliseconds

                    var timeDiff = startTime - now;

                    if (now >= startTime && now <= twoHoursLater) {
                        // When the exam is available
                        timer.textContent = 'Exam is now available!';
                        var button = timer.parentElement.nextElementSibling;
                        button.removeAttribute('disabled');
                        button.classList.remove('disabled');
                    } else if (now > twoHoursLater) {
                        // Hide the exam after the available window
                        timer.parentElement.parentElement.style.display = 'none';
                    } else {
                        // Show countdown until the exam starts
                        var days = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
                        var hours = Math.floor((timeDiff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        var minutes = Math.floor((timeDiff % (1000 * 60 * 60)) / (1000 * 60));
                        var seconds = Math.floor((timeDiff % (1000 * 60)) / 1000);

                        timer.textContent = 
                            (days < 10 ? '0' : '') + days + ':' +
                            (hours < 10 ? '0' : '') + hours + ':' +
                            (minutes < 10 ? '0' : '') + minutes + ':' +
                            (seconds < 10 ? '0' : '') + seconds;

                        // Keep the button disabled
                        var button = timer.parentElement.nextElementSibling;
                        button.setAttribute('disabled', 'true');
                        button.classList.add('disabled');
                    }
                });

                checkIfNoExamsLeft();
            }

            // Check if no exams are visible
            function checkIfNoExamsLeft() {
                var exams = document.querySelectorAll('li');
                var visibleExams = Array.from(exams).some(function(exam) {
                    return exam.style.display !== 'none';
                });

                if (!visibleExams) {
                    document.querySelector('main').innerHTML = '<p>No exams available at the moment.</p>';
                }
            }

            // Update timers every second
            setInterval(updateTimers, 1000);
        });
    </script>
    <style>
        .disabled {
            background-color: gray;
            pointer-events: none;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <header>
        <h1>Available Exams</h1>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
                
            </ul>
        </nav>
    </header>

    <main>
        <?php if ($result->num_rows === 0): ?>
            <p>No exams available at the moment.</p>
        <?php else: ?>
            <section>
                <ul>
                    <?php while ($exam = $result->fetch_assoc()): ?>
                        <li>
                            <div class="exam-info">
                                <h2 class="exam-title"><?php echo htmlspecialchars($exam['title']); ?></h2>
                                <p class="exam-date">Exam Date: <?php echo date('d M Y, H:i', strtotime($exam['exam_date'])); ?></p>
                                <p class="exam-available-time">
                                    Time Left: 
                                    <span class="exam-timer" 
                                          data-start-time="<?php echo date('c', strtotime($exam['exam_date'])); ?>"></span>
                                </p>
                                <a href="exam_instructions.php?exam_id=<?php echo urlencode($exam['id']); ?>" class="start-exam disabled" disabled>Start Exam</a>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </section>
        <?php endif; ?>
    </main>

    
</body>
</html>
