<?php
include "db.php";
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Determine user role
$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Fetch common user information
$result = $conn->query("SELECT full_name, email FROM users WHERE id = $user_id");
$user = $result->fetch_assoc();



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="assest/dashboard.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
    </header>

    <main class="dashboard-content">
        <?php if ($role == 'Admin'): ?>
            <!-- Admin Dashboard -->
            <section class="admin-dashboard">
                <h2>Admin Dashboard</h2>
                <ul class="dashboard-menu">
                    <li><a href="profile.php">Update Profile</a></li>
                    <li><a href="manage_students.php">Manage Students</a></li>
                    <li><a href="create_exam.php">Create Exam</a></li>
                    <li><a href="manage_exams.php">Manage Exams</a></li>
                    <li><a href="add_questions.php">Add Questions</a></li>
                    <li><a href="view_results.php">View Results</a></li>
                    <li><a href="index.php">Home</a></li>
                </ul>

                <!-- Admin Statistics Overview -->
                <section class="admin-stats">
                    <h3>Statistics</h3>
                    <ul class="stats-list">
                        <li>Total Students: 
                            <?php
                            $result = $conn->query("SELECT COUNT(*) AS total_students FROM users WHERE role = 'Student'");
                            $data = $result->fetch_assoc();
                            echo htmlspecialchars($data['total_students']);
                            ?>
                        </li>
                        <li>Total Exams: 
                            <?php
                            $result = $conn->query("SELECT COUNT(*) AS total_exams FROM exams");
                            $data = $result->fetch_assoc();
                            echo htmlspecialchars($data['total_exams']);
                            ?>
                        </li>
                    </ul>
                </section>
            </section>
        
        <?php elseif ($role == 'Student'): ?>
            <!-- Student Dashboard -->
            <section class="student-dashboard">
                <h2>Student Dashboard</h2>
                <ul class="dashboard-menu">
                    <li><a href="available-exams.php">Available Exams</a></li>
                    <li><a href="view_results.php">View My Results</a></li>
                    <li><a href="profile.php">Manage My Profile</a></li>
                    <li><a href="index.php">Back To Home</a></li>
                </ul>

                <!-- Upcoming Exams -->
                <section class="student-exams">
                    <h3>Upcoming Exams</h3>
                    <ul class="exam-list">
                        <?php
                        $result = $conn->query("SELECT title, subject, exam_date FROM exams WHERE exam_date > NOW() ORDER BY exam_date ASC");
                        while ($exam = $result->fetch_assoc()):
                        ?>
                            <li><?php echo htmlspecialchars($exam['title']) . ' - ' . htmlspecialchars($exam['subject']) . ' on ' . htmlspecialchars($exam['exam_date']); ?></li>
                        <?php endwhile; ?>
                    </ul>
                </section>

                <!-- Exam History -->
                <section class="exam-history">
                    <h3>Completed Exams</h3>
                    <ul class="exam-list">
                        <?php
                        $result = $conn->query("SELECT exams.title, exams.subject, results.score FROM results 
                                                JOIN exams ON results.exam_id = exams.id 
                                                WHERE results.student_id = $user_id ORDER BY exams.exam_date DESC");
                        while ($exam = $result->fetch_assoc()):
                        ?>
                            <li><?php echo htmlspecialchars($exam['title']) . ' - ' . htmlspecialchars($exam['subject']) . ': ' . htmlspecialchars($exam['score']) . ' points'; ?></li>
                        <?php endwhile; ?>
                    </ul>
                </section>
            </section>
        
        <?php endif; ?>
    </main>

    <!-- Common logout link -->
    <footer class="logout-link">
        <a href="logout.php">Logout</a>
    </footer>
</body>
</html>

<?php $conn->close(); ?>
