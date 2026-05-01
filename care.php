<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Care Services - Healthcare</title>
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

    <div class="services-container">
        <div class="container">
            <h2>Our Healthcare Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <h3>🏥 Emergency Care</h3>
                    <p>24/7 emergency services with rapid response team</p>
                </div>
                <div class="service-card">
                    <h3>🩺 Primary Care</h3>
                    <p>Regular check-ups and preventive healthcare</p>
                </div>
                <div class="service-card">
                    <h3>💉 Vaccination</h3>
                    <p>Complete vaccination programs for all ages</p>
                </div>
                <div class="service-card">
                    <h3>🧪 Laboratory Services</h3>
                    <p>Advanced diagnostic and pathology services</p>
                </div>
                <div class="service-card">
                    <h3>🏠 Home Healthcare</h3>
                    <p>Medical care at the comfort of your home</p>
                </div>
                <div class="service-card">
                    <h3>🧠 Mental Health</h3>
                    <p>Counseling and psychiatric services</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>