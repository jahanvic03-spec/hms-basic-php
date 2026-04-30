<?php
include "db.php"; // Ensure this connects to `hospital_db`

$message = "";
$success = false;

// Fetch doctors
$doctors = [];
$docSql = "SELECT doctor_id, doctor_name, specialty FROM doctors ORDER BY doctor_name ASC";
$docResult = $conn->query($docSql);
if ($docResult) {
    while ($row = $docResult->fetch_assoc()) {
        $doctors[] = $row;
    }
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_name = $_POST["patient_name"];
    $patient_email = $_POST["patient_email"];
    $doctor_id = $_POST["doctor_id"];
    $appointment_date = $_POST["appointment_date"];
    $appointment_time = $_POST["appointment_time"];
    $symptom = $_POST["symptom"];

    // Validate
    if (
        empty($patient_name) || empty($patient_email) || empty($doctor_id) ||
        empty($appointment_date) || empty($appointment_time)
    ) {
        $message = "❌ Please fill in all required fields.";
    } else {
        $sql = "INSERT INTO appointments (patient_name, patient_email, doctor_id, appointment_date, appointment_time, symptom) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("ssisss", $patient_name, $patient_email, $doctor_id, $appointment_date, $appointment_time, $symptom);
            if ($stmt->execute()) {
                $message = " Your appointment has been booked successfully! You will be redirected to feedback shortly.";
                $success = true;
            } else {
                $message = "❌ Execute error: " . $stmt->error;
            }
        } else {
            $message = "❌ Prepare failed: " . $conn->error;
        }
    }
}
?>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        <nav class="nav-links">
           
        </nav>
    </header>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="styles.css">
  
    <link rel="stylesheet" href="styles.css">
  
</head>
    <?php if ($success): ?>
    <script>
        // Redirect after 2 seconds to feedback.php
        setTimeout(function() {
            window.location.href = "feedback.php";
        }, 2000);
    </script>
    <?php endif; ?>
</head>
<body>

    <h2>Book an Appointment</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="post" <?php echo $success ? 'style="display:none;"' : ''; ?>>
        <label>Full Name:</label>
        <input type="text" name="patient_name" required>

        <label>Email:</label>
        <input type="email" name="patient_email" required>

        <label>Select Doctor:</label>
        <select name="doctor_id" required>
            <option value="">-- Select Doctor --</option>
            <?php foreach ($doctors as $doc): ?>
                <option value="<?php echo $doc['doctor_id']; ?>">
                    <?php echo htmlspecialchars($doc['doctor_name'] . " (" . $doc['specialty'] . ")"); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Appointment Date:</label>
        <input type="date" name="appointment_date" required>

        <label>Appointment Time:</label>
        <input type="time" name="appointment_time" required>

        <label>Symptoms (optional):</label>
        <textarea name="symptom" rows="4"></textarea>

        <button type="submit">Book Appointment</button>
    </form>

</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>

</html>
