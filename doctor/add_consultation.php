<?php
include '../includes/db.php';

// Security check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../login.php");
    exit();
}

$app_id = $_GET['app_id']; // نأخذ رقم الموعد من الرابط

if (isset($_POST['save_consultation'])) {
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription']);

    $query = "INSERT INTO consultations (appointment_id, diagnosis, prescription) VALUES ('$app_id', '$diagnosis', '$prescription')";
    
    if(mysqli_query($conn, $query)) {
        // تحديث حالة الموعد إلى 'completed' (اختياري)
        mysqli_query($conn, "UPDATE appointments SET status='completed' WHERE id='$app_id'");
        header("Location: dashboard.php?msg=Consultation Saved");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Write Consultation | Health Clinic</title>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card glass-box p-4 border-0 shadow mx-auto" style="max-width: 700px; border-radius: 20px;">
            <h3 class="fw-bold text-primary mb-4">Medical Consultation</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Diagnosis (Specialized for Colon & Gastro)</label>
                    <textarea name="diagnosis" class="form-control" rows="4" placeholder="Describe the patient's condition..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Prescription (Medications)</label>
                    <textarea name="prescription" class="form-control" rows="4" placeholder="List the required medications..." required></textarea>
                </div>
                <button type="submit" name="save_consultation" class="btn btn-success w-100 py-3 fw-bold shadow-sm" style="border-radius: 15px;">Save & Complete Appointment</button>
            </form>
        </div>
    </div>
</body>
</html>