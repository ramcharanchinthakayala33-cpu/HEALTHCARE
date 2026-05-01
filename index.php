<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Healthcare - Your Health Our Priority</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="container">
            <div class="logo">
                <h1>🏥 Healthcare</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="care.php">Care</a></li>
                <li><a href="cure.php">Cure</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <h1>Your Health, Our Priority</h1>
            <p>24/7 Advanced Healthcare Services with Modern Technology</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Get Started</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="features">
        <div class="container">
            <h2>Why Choose Us?</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <h3>🏥 Expert Doctors</h3>
                    <p>Highly qualified and experienced medical professionals</p>
                </div>
                <div class="feature-card">
                    <h3>🚑 24/7 Emergency</h3>
                    <p>Round the clock emergency services available</p>
                </div>
                <div class="feature-card">
                    <h3>💊 Advanced Equipment</h3>
                    <p>State-of-the-art medical technology</p>
                </div>
                <div class="feature-card">
                    <h3>❤️ Patient Care</h3>
                    <p>Compassionate and personalized care</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Healthcare. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>