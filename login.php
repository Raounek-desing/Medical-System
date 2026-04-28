<?php
include 'includes/db.php'; 

if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if ($password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email']; 
            $_SESSION['full_name'] = $user['full_name']; 
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') { header("Location: admin/dashboard.php"); }
            elseif ($user['role'] == 'doctor') { header("Location: doctor/dashboard.php"); }
            else { header("Location: patient/dashboard.php"); }
            exit(); 
        } else { $error = "Invalid Password!"; }
    } else { $error = "Email not found!"; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <title>HEALTHCLINIC | Login</title>
    <style>
        :root {
            --primary-blue: #0062ff;
            --glass-bg: rgba(255, 255, 255, 0.85);
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* خلفية طبية متدرجة مع دوائر ضوئية */
            background: #eef2f7;
            background-image: 
                radial-gradient(at 0% 0%, rgba(0, 98, 255, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(0, 212, 255, 0.15) 0px, transparent 50%);
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 35px;
            width: 450px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
            text-align: center;
            margin: 20px; /* لضمان عدم التصاقها بالحواف في الجوال */
        }

        .logo-area {
            margin-bottom: 30px;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: var(--primary-blue);
            margin-bottom: 10px;
        }

        h2 {
            font-weight: 800;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 8px;
            padding-left: 5px;
        }

        .input-group {
            background: #f1f4f9;
            border-radius: 15px;
            border: 1.5px solid transparent;
            transition: 0.3s;
            overflow: hidden;
        }

        .input-group:focus-within {
            border-color: var(--primary-blue);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(0, 98, 255, 0.1);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #adb5bd;
            padding-left: 20px;
        }

        .form-control {
            background: transparent;
            border: none;
            padding: 15px 15px 15px 5px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }

        .btn-main {
            background: #1e293b;
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 15px;
            font-weight: 600;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-main:hover {
            background: #0f172a;
            transform: translateY(-2px);
        }

        .social-btn {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            width: 48%;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            color: #333;
            transition: 0.2s;
        }

        .social-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .divider {
            margin: 25px 0;
            position: relative;
            font-size: 0.75rem;
            color: #adb5bd;
            font-weight: 600;
        }

        .divider::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 1px;
            background: #e2e8f0;
            top: 50%;
            left: 0;
            z-index: 1;
        }

        .divider span {
            background: #fff; /* تطابق خلفية الكارد */
            padding: 0 15px;
            position: relative;
            z-index: 2;
        }
    </style>
</head>
<body>
      
    <div class="glass-card">
              <div class="visual-side">
      <a class="navbar-brand fw-bold fs-3" href="#">
 <b> HEALTH</b><span class="text-primary"><b>CLINIC</b></span>
</a>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small border-0 rounded-3 mb-4">
                <i class="bi bi-exclamation-circle me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">EMAIL ADDRESS</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">PASSWORD</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4 px-1">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Stay logged in</label>
                </div>
                <a href="#" class="small text-primary text-decoration-none fw-bold">Reset Password</a>
            </div>

            <button type="submit" name="login_btn" class="btn-main">
                Sign In to Dashboard
            </button>
        </form>

        <div class="divider">
            <span>OR CONTINUE WITH</span>
        </div>

        <div class="d-flex justify-content-between">
            <a href="https://accounts.google.com" class="social-btn">
                <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png" width="18"> Google
            </a>
            <a href="https://appleid.apple.com" class="social-btn">
                <i class="bi bi-apple fs-5"></i> Apple
            </a>
        </div>

        <p class="mt-4 mb-0 text-muted small">
            New here? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create Account</a>
        </p>
    </div>

</body>
</html>