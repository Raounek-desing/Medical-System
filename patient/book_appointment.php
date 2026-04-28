<?php
// 1. بدء الجلسة بشكل ذكي لتجنب التنبيهات
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db.php';
// 2. استدعاء ملف الإيميل (تأكدي أن اسم الدالة بداخله هو sendConfirmationEmail)
include '../includes/send_email.php';

// Security: التحقق من الصلاحيات
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'patient') {
    header("Location: ../login.php");
    exit();
}

// جلب قائمة الأطباء
$doctors = mysqli_query($conn, "SELECT * FROM users WHERE role='doctor'");

// معالجة طلب الحجز
if (isset($_POST['book_btn'])) {
    $patient_id = $_SESSION['user_id'];
    
    // جلب بيانات المريض من الجلسة (مع قيم افتراضية للحماية)
    $patient_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Patient'; 
    $patient_email = isset($_SESSION['email']) ? $_SESSION['email'] : ''; 

    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $app_date = mysqli_real_escape_string($conn, $_POST['app_date']);
    $app_time = mysqli_real_escape_string($conn, $_POST['app_time']);

    // جلب اسم الطبيب لعرضه في محتوى الإيميل
    $doc_res = mysqli_query($conn, "SELECT full_name FROM users WHERE id = '$doctor_id'");
    $doc_data = mysqli_fetch_assoc($doc_res);
    $doctor_name = ($doc_data) ? $doc_data['full_name'] : "the doctor";

    $query = "INSERT INTO appointments (patient_id, doctor_id, app_date, app_time, status) 
              VALUES ('$patient_id', '$doctor_id', '$app_date', '$app_time', 'pending')";
    
    if(mysqli_query($conn, $query)) {
        
        $emailSent = false;
        // التأكد من وجود إيميل للمريض قبل محاولة الإرسال
        if (!empty($patient_email)) {
            // استدعاء الدالة الموحدة الاسم
            $emailSent = sendConfirmationEmail($patient_email, $patient_name, $doctor_name, $app_date, $app_time);
        }
        
        if($emailSent) {
            $msg = "Appointment requested successfully! A confirmation email has been sent to your inbox.";
        } else {
            $msg = "Appointment requested successfully, but we couldn't send the confirmation email. Please check your settings.";
        }
    } else {
        $msg = "Error: Could not process booking. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | Health Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f0f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        .btn-book {
            border-radius: 15px;
            padding: 15px;
            font-weight: bold;
            letter-spacing: 1px;
            transition: 0.3s;
            background: linear-gradient(45deg, #0d6efd, #0043a8);
            border: none;
        }
        .btn-book:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3); }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card glass-card p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white d-inline-block rounded-circle p-3 mb-3 shadow-sm">
                            <i class="bi bi-calendar2-check fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Quick Booking</h3>
                        <p class="text-muted small">Choose your specialist and preferred time</p>
                    </div>
                    
                    <?php if(isset($msg)): ?>
                        <div class="alert <?php echo (strpos($msg, 'successfully') !== false && strpos($msg, 'couldn\'t') === false) ? 'alert-success' : 'alert-info'; ?> border-0 shadow-sm mb-4 rounded-3">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <?php echo $msg; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Select Doctor</label>
                            <select name="doctor_id" class="form-select" required>
                                <option value="">Choose your specialist...</option>
                                <?php while($doc = mysqli_fetch_assoc($doctors)): ?>
                                    <option value="<?php echo $doc['id']; ?>">Dr. <?php echo $doc['full_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Date</label>
                                <input type="date" name="app_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Time</label>
                                <input type="time" name="app_time" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" name="book_btn" class="btn btn-primary w-100 btn-book mt-4 text-uppercase">
                            Confirm Appointment
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="dashboard.php" class="text-decoration-none text-secondary small fw-bold">
                            <i class="bi bi-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>