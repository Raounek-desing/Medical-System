<?php
include '../includes/db.php';

// Security: Only Admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Logic: Add Doctor
if (isset($_POST['add_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 

    $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$password', 'doctor')";
    mysqli_query($conn, $sql);
}

// Logic: Delete Doctor
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id AND role='doctor'");
    header("Location: manage_doctors.php");
}

// Fetch all doctors
$doctors = mysqli_query($conn, "SELECT * FROM users WHERE role='doctor'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors | Health Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Manage Doctors</h2>
            <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-5" style="background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px); border-radius: 20px;">
            <h5 class="mb-4">Add New Doctor</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="name" class="form-control" placeholder="Doctor Full Name" required>
                </div>
                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="col-md-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="add_doctor" class="btn btn-primary w-100">Add Doctor</button>
                </div>
            </form>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
            <table class="table table-hover mb-0">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($doctors)) { ?>
                    <tr class="align-middle">
                        <td class="ps-4 fw-bold"><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><span class="badge bg-info text-dark">Gastroenterologist</span></td>
                        <td class="text-center">
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger px-3" onclick="return confirm('Delete this doctor?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>