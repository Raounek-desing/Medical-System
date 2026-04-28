<?php
include '../includes/db.php';
// تأكدي أن من يدخل هنا هو الأدمن فقط
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// جلب عدد الأطباء من قاعدة البيانات
$doc_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='doctor'"));
$pat_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='patient'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Admin Panel | Health Clinic</title>
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-4 vh-100" style="width: 250px;">
            <h4 class="fw-bold mb-5">Admin Panel</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-3"><a href="dashboard.php" class="nav-link text-white">Dashboard</a></li>
                <li class="nav-item mb-3"><a href="manage_doctors.php" class="nav-link text-white">Manage Doctors</a></li>
                <li class="nav-item mb-3"><a href="manage_patients.php" class="nav-link text-white">Manage Patients</a></li>
                <li class="nav-item mt-5"><a href="../logout.php" class="btn btn-danger w-100">Logout</a></li>
            </ul>
        </div>

        <div class="p-5 w-100">
            <h2>Welcome Admin, <?php echo $_SESSION['user_name']; ?></h2>
            <hr>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 p-4 bg-primary text-white">
                        <h3><?php echo $doc_count; ?></h3>
                        <p>Total Doctors</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 p-4 bg-success text-white">
                        <h3><?php echo $pat_count; ?></h3>
                        <p>Total Patients</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>