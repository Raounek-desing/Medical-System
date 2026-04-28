<?php
include 'includes/db.php';
$message = "";

if (isset($_POST['register_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 
    $role = 'patient'; 

    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        $message = "<div class='alert-custom error'>This email is already part of our family.</div>";
    } else {
        $query = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            $message = "<div class='alert-custom success'>Welcome to the club! <a href='login.php'>Login Now</a></div>";
        } else {
            $message = "<div class='alert-custom error'>Something went wrong. Try again.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Health Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

        :root {
            --primary: #0070f3;
            --secondary: #7928ca;
            --glass: rgba(255, 255, 255, 0.7);
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            background-color: #f0f2f5;
            overflow: hidden;
            position: relative;
        }

        /* دوائر ضوئية متحركة في الخلفية */
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
            animation: move 20s infinite alternate;
            opacity: 0.4;
        }

        @keyframes move {
            from { transform: translate(-20%, -20%); }
            to { transform: translate(20%, 20%); }
        }

        .main-glass-card {
            background: var(--glass);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 40px;
            width: 900px;
            height: 600px;
            display: flex;
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* الجزء الأيسر: الهوية البصرية */
        .visual-side {
            flex: 1;
            background: rgba(0, 0, 0, 0.03);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-logo {
            font-weight: 800;
            font-size: 1.5rem;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo {
    font-weight: 800;
    font-size: 1.8rem;
    letter-spacing: 0 px;
}

.brand-logo .health {
    color: #000;
}

.brand-logo .clinic {
    color: #0070f3;
}

        /* الجزء الأيمن: النموذج */
        .form-side {
            flex: 1.2;
            padding: 50px 60px;
            background: rgba(255, 255, 255, 0.4);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .input-box {
            margin-bottom: 20px;
        }

        .input-box label {
            font-weight: 600;
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .custom-input {
            width: 100%;
            padding: 14px 20px;
            border-radius: 16px;
            border: 1px solid rgba(0,0,0,0.05);
            background: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 112, 243, 0.1);
            background: #fff;
        }

        .btn-grad {
            background: linear-gradient(135deg, #111 0%, #333 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 16px;
            width: 100%;
            font-weight: 700;
            margin-top: 20px;
            transition: 0.3s;
            cursor: pointer;
        }

        .btn-grad:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            background: var(--primary);
        }

        .alert-custom {
            padding: 12px 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .alert-custom.success { background: rgba(0, 200, 0, 0.1); color: #008000; }
        .alert-custom.error { background: rgba(200, 0, 0, 0.1); color: #c00000; }

        .footer-link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
            color: #777;
        }
        .footer-link a { color: var(--primary); font-weight: 700; text-decoration: none; }

        @media (max-width: 900px) {
            .visual-side { display: none; }
            .main-glass-card { width: 450px; height: auto; }
        }
    </style>
</head>
<body>

    <div class="blob"></div>

    <div class="main-glass-card">
        <div class="visual-side">
      <a class="navbar-brand fw-bold fs-3" href="#">
  HEALTH<span class="text-primary">CLINIC</span>
</a>
            
            <div class="visual-content">
        <h1><b>Your Gut Health Matters.</b></h1>
         <p>Our specialized clinic offers personalized care for digestive and colon disorders with modern techniques and trusted expertise.</p>
            </div>

            <div class="text-muted small">
                High-Performance Healthcare Portal v3.0
            </div>
        </div>

        <div class="form-side">
            <div class="mb-4">
                <h2 class="fw-bold m-0" style="font-size: 1.8rem;">Create Account</h2>
                <p class="text-muted small">Please fill in your details to get started.</p>
            </div>

            <?php echo $message; ?>

            <form method="POST">
                <div class="input-box">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="custom-input" placeholder="e.g. Sarah Connor" required>
                </div>

                <div class="input-box">
                    <label>Email Address</label>
                    <input type="email" name="email" class="custom-input" placeholder="sarah@example.com" required>
                </div>

                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" class="custom-input" placeholder="••••••••" required>
                </div>

                <button type="submit" name="register_btn" class="btn-grad">
                    Create My Profile
                </button>
            </form>

            <div class="footer-link">
                Already registered? <a href="login.php">Sign In</a>
            </div>
        </div>
    </div>

</body>
</html>