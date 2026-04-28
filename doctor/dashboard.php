<?php
include '../includes/db.php';

// Security: Only Doctors can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    header("Location: ../login.php");
    exit();
}

$doctor_id = $_SESSION['user_id'];

// Logic: Update Appointment Status (Confirm/Cancel)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = ($_GET['action'] == 'confirm') ? 'confirmed' : 'cancelled';
    
    $update_query = "UPDATE appointments SET status='$status' WHERE id='$id' AND doctor_id='$doctor_id'";
    mysqli_query($conn, $update_query);
    header("Location: dashboard.php"); // Refresh page
}

// Fetch Appointments for this specific doctor
$query = "SELECT appointments.*, users.full_name AS patient_name 
          FROM appointments 
          JOIN users ON appointments.patient_id = users.id 
          WHERE appointments.doctor_id = '$doctor_id' 
          ORDER BY app_date ASC";

$result = mysqli_query($conn, $query);
$total_appointments = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard | Health Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg shadow-sm bg-white mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">HEALTH CLINIC <span class="badge bg-info text-dark" style="font-size: 10px;">DOCTOR</span></a>
            <div class="d-flex align-items-center">
                <span class="me-3">Dr. <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center glass-box">
                    <h2 class="fw-bold text-primary"><?php echo $total_appointments; ?></h2>
                    <p class="text-muted mb-0">Total Appointments</p>
                </div>
            </div>
        </div>

        <h4 class="fw-bold mb-3">Patient Appointments</h4>
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="ps-4">Patient Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?php echo $row['patient_name']; ?></td>
                        <td><?php echo $row['app_date']; ?></td>
                        <td><?php echo $row['app_time']; ?></td>
                        <td>
                            <?php 
                            $badge_class = ($row['status'] == 'confirmed') ? 'bg-success' : (($row['status'] == 'pending') ? 'bg-warning text-dark' : 'bg-danger');
                            echo "<span class='badge $badge_class'>".ucfirst($row['status'])."</span>";
                            ?>
                        </td>
                       <td class="text-center">
    <?php if($row['status'] == 'pending') { ?>
        <a href="?action=confirm&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Confirm</a>
    <?php } elseif($row['status'] == 'confirmed') { ?>
        <a href="add_consultation.php?app_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Add Consultation</a>
    <?php } else { echo "<span class='text-muted'>Done</span>"; } ?>
</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>