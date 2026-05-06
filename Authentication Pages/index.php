<?php
include "db.php";
session_start();
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Examination System</title>
 <!--
    
 <link rel="stylesheet" href="styles.css">     -->
    <link rel="stylesheet" href="assest/index.css">
   
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    



</head>
<body>
    <!-- Navigation Bar -->


    <nav>
        <div class="container">
            <a href="index.php" class="logo">Exam System</a>
            <ul class="nav-links">
                <li><a href="#hero-section">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <?php if ($is_logged_in): ?>
                    <?php if ($_SESSION['role'] == 'Admin'): ?>
                        <li><a href="dashboard.php">Admin Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="dashboard.php">Student Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section" id="hero-section">
        <div class="container">
            <h1>Welcome to the Online Examination System</h1>
            <p>Your gateway to secure and efficient online exams.</p>
            <?php if (!$is_logged_in): ?>
                <a href="register.php" class="cta-button">Get Started</a>
            <?php endif; ?>
        </div>
    </header>
<div class="img">
   <!-- <img src="assest/img/img15.jpg" alt="">  -->
</div>
    <!-- Main Content -->
    <main class="container">
        <!-- Features Section -->
        <section class="features">
            <h2>Why Choose Us?</h2>
            <div class="feature-item">
                <h3>Secure Exams</h3>
                <p>Conduct exams securely and efficiently with our online system.</p>
            </div>
            <div class="feature-item">
                <h3>Easy to Use</h3>
                <p>Our user-friendly interface makes it easy for students and admins to navigate.</p>
            </div>
            <div class="feature-item">
                <h3>Real-Time Results</h3>
                <p>Get instant feedback and results after completing exams.</p>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about">
            <h2>About Us</h2>
            <p>Our Online Examination System is designed to facilitate secure and efficient exams for both students and administrators. With years of experience in education technology, we are committed to providing a platform that meets the needs of modern education.</p>
            <p>We believe in the power of technology to transform the way exams are conducted, making them more accessible and effective. Our system is built with the latest security measures to ensure that every exam is fair and transparent.</p>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact">
            <h2>Contact Us</h2>
            <p>If you have any questions or need support, feel free to reach out to us.</p>
            <ul>
                <li>Email: customersupport123@gmail.com</li>
                <li>Phone: +123-456-7890/9883589482</li>
                <li>Address: MCET COLLEGE CAMPUS ROOM NO: 50, BANJETIA BERHAMPORE, MURSHIDABAD, PIN: 742102</li>
            </ul>
            <form action="contact_form.php" method="POST">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="4" required></textarea>
                
                <input type="submit" value="Send Message">
            </form>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Online Examination System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="assest/scripts.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
 



    <!-- <script src="assest/js/smooth-scroll.js" defer></script> -->
</body>
</html>
