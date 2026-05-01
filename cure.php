<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Options - Healthcare</title>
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

    <div class="treatments-container">
        <div class="container">
            <h2>Treatment & Cure Options</h2>
            <div class="treatments-grid">
                <div class="treatment-card">
                    <h3>Cardiology</h3>
                    <p>Heart disease treatment, angioplasty, bypass surgery, and cardiac rehabilitation</p>
                </div>
                <div class="treatment-card">
                    <h3>Neurology</h3>
                    <p>Stroke treatment, epilepsy management, Parkinson's care, and neurosurgery</p>
                </div>
                <div class="treatment-card">
                    <h3>Orthopedics</h3>
                    <p>Joint replacement, fracture treatment, sports medicine, and physical therapy</p>
                </div>
                <div class="treatment-card">
                    <h3>Oncology</h3>
                    <p>Cancer treatment including chemotherapy, radiation, and immunotherapy</p>
                </div>
                <div class="treatment-card">
                    <h3>Pediatrics</h3>
                    <p>Child healthcare, vaccinations, growth monitoring, and developmental assessments</p>
                </div>
                <div class="treatment-card">
                    <h3>Gynecology</h3>
                    <p>Women's health, pregnancy care, fertility treatments, and reproductive health</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>