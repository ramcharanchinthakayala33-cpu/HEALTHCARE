<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user appointments
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC");
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    $patient_name = $_POST['patient_name'];
    $patient_age = $_POST['patient_age'];
    $patient_gender = $_POST['patient_gender'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $department = $_POST['department'];
    $doctor_name = $_POST['doctor_name'];
    $symptoms = $_POST['symptoms'];
    
    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, patient_name, patient_age, patient_gender, appointment_date, appointment_time, department, doctor_name, symptoms) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $patient_name, $patient_age, $patient_gender, $appointment_date, $appointment_time, $department, $doctor_name, $symptoms]);
    
    header("Location: dashboard.php?msg=appointment_booked");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Healthcare</title>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="container">
            <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
            
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>📅 Book Appointment</h3>
                    <form method="POST" action="">
                        <input type="text" name="patient_name" placeholder="Patient Name" required>
                        <input type="number" name="patient_age" placeholder="Age" required>
                        <select name="patient_gender" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <input type="date" name="appointment_date" required>
                        <input type="time" name="appointment_time" required>
                        <select name="department" required>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Neurology">Neurology</option>
                            <option value="Pediatrics">Pediatrics</option>
                            <option value="Orthopedics">Orthopedics</option>
                            <option value="General Medicine">General Medicine</option>
                        </select>
                        <input type="text" name="doctor_name" placeholder="Preferred Doctor (Optional)">
                        <textarea name="symptoms" placeholder="Describe your symptoms" rows="3"></textarea>
                        <button type="submit" name="book_appointment" class="btn-primary">Book Appointment</button>
                    </form>
                </div>
                
                <div class="dashboard-card">
                    <h3>📋 Your Appointments</h3>
                    <?php if(count($appointments) > 0): ?>
                        <table class="appointments-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($appointments as $appointment): ?>
                                <tr>
                                    <td><?php echo $appointment['appointment_date']; ?></td>
                                    <td><?php echo $appointment['appointment_time']; ?></td>
                                    <td><?php echo $appointment['department']; ?></td>
                                    <td>
                                        <span class="status-<?php echo $appointment['status']; ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No appointments booked yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>