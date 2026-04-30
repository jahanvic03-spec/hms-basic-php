<?php
$conn = new mysqli("localhost", "root", "", "hospital_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle Add, Update, Delete
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_doctor'])) {
       // header("Location: feedback.php");
        // Add doctor
        $doctor_name = $_POST["doctor_name"];
        $specialty = $_POST["specialty"];
        $degree = $_POST["degree"];

        $sql = "INSERT INTO doctors (doctor_name, specialty, degree) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("sss", $doctor_name, $specialty, $degree);
            if ($stmt->execute()) {
                $message = " Doctor added successfully.";
            } else {
                $message = " Execute error: " . $stmt->error;
            }
        } else {
            $message = " Prepare error: " . $conn->error;
        }
    } 
    elseif (isset($_POST['update_doctor'])) {
        // Update doctor
        $doctor_id = $_POST["doctor_id"];
        $doctor_name = $_POST["doctor_name"];
        $specialty = $_POST["specialty"];
        $degree = $_POST["degree"];

        $sql = "UPDATE doctors SET doctor_name = ?, specialty = ?, degree = ? WHERE doctor_id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("sssi", $doctor_name, $specialty, $degree, $doctor_id);
            if ($stmt->execute()) {
                $message = " Doctor updated successfully.";
            } else {
                $message = " Execute error: " . $stmt->error;
            }
        } else {
            $message = " Prepare error: " . $conn->error;
        }
    } 
    elseif (isset($_POST['delete_doctor'])) {
        // Delete doctor
        $doctor_id = $_POST["doctor_id"];

        // Step 1: Delete related appointments first
        $deleteAppointments = "DELETE FROM appointments WHERE doctor_id = ?";
        $stmt1 = $conn->prepare($deleteAppointments);
        if ($stmt1) {
            $stmt1->bind_param("i", $doctor_id);
            $stmt1->execute();
            $stmt1->close();
        }

        // Step 2: Delete doctor
        $sql = "DELETE FROM doctors WHERE doctor_id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("i", $doctor_id);
            if ($stmt->execute()) {
                $message = "✅ Doctor and related appointments deleted successfully.";
            } else {
                $message = "❌ Execute error: " . $stmt->error;
            }
        } else {
            $message = "❌ Prepare error: " . $conn->error;
        }
    }
}

// Fetch all doctors for display and editing
$fetchSql = "SELECT doctor_id, doctor_name, specialty, degree FROM doctors ORDER BY doctor_id ASC";
$result = $conn->query($fetchSql);
?>

<!DOCTYPE html>
<html>
<head>
    <header class="main-header">
        <div class="logo">
            <h1>Healthcare Hospital</h1>
        </div>
        
    </header>

    <title>Hospital Services (Doctors)</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <h2>Add Doctor</h2>
    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Doctor Name:</label><br>
        <input type="text" name="doctor_name" required><br>

        <label>Specialty:</label><br>
        <input type="text" name="specialty" required><br>

        <label>Degree:</label><br>
        <input type="text" name="degree" required><br>

        <button type="submit" name="add_doctor">Add Doctor</button>
         <a href="admin_feedback.php" class="feedback-btn">Feedback</a>

    </form>

    <h2>Doctors List</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Specialty</th>
                <th>Degree</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <form method="post" class="edit-form">
                        <td>
                            <?php echo htmlspecialchars($row['doctor_id']); ?>
                            <input type="hidden" name="doctor_id" value="<?php echo $row['doctor_id']; ?>">
                        </td>
                        <td>
                            <input type="text" name="doctor_name" value="<?php echo htmlspecialchars($row['doctor_name']); ?>" required>
                        </td>
                        <td>
                            <input type="text" name="specialty" value="<?php echo htmlspecialchars($row['specialty']); ?>" required>
                        </td>
                        <td>
                            <input type="text" name="degree" value="<?php echo htmlspecialchars($row['degree']); ?>" required>
                        </td>
                        <td class="action-buttons">
                            <button type="submit" name="update_doctor">Update</button>
                

                    <form method="post" class="delete-form" 
                          onsubmit="return confirm('This doctor’s appointments will also be deleted. Continue?');" 
                          style="display:inline;">
                        <input type="hidden" name="doctor_id" value="<?php echo $row['doctor_id']; ?>">
                        <button type="submit" name="delete_doctor" class="delete-btn">Delete</button>
                       
                    </form>
                        </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No doctors found.</p>
    <?php endif; ?>

</body>
<footer>
        <p>© 2025 Healthcare Hospital. All rights reserved.</p>
    </footer>
</html>
