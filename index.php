<!DOCTYPE html>
<?php 
// هذا السطر هو الأهم، بدونه لن يعمل أي كود PHP متعلق بقاعدة البيانات
include 'includes/db.php'; 
?>
<html lang="en" >
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Clinic | Gastro & Colon Specialist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">HEALTH<span class="text-primary">CLINIC</span></a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link px-3" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#doctors">Doctors</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#contact">Contact</a></li>
            </ul>
            
            <div class="d-flex align-items-center">
                <a href="login.php" class="text-primary text-decoration-none fw-bold me-4">Login</a>
                <a href="register.php" class="btn btn-primary rounded-pill px-4 shadow-sm">Book Now</a>
            </div>
        </div>
    </div>
</nav>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- TEXT -->
            <div class="col-md-6 hero-text">
                <h1 class="display-4 fw-bold">
                    Your Health,<br>
                    <span class="text-primary">Our Priority</span>
                </h1>

                <p class="lead text-secondary mt-3">
                    Expert care for Gastrointestinal and Colon health.
                    Compassionate treatment for you and your family.
                </p>

                <div class="glass-box p-2 mt-3">
                    <a href="login.php" class="btn btn-dark rounded-pill px-4 py-2">
                        Book Now
                    </a>
                </div>
            </div>

            <!-- IMAGE -->
            <div class="col-md-6 text-center">
                <img src="assets/images/dc.png"
                     class="hero-img img-fluid rounded-4 shadow"
                     alt="Doctor">
            </div>

        </div>
    </div>
</section>
<section id="services" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">What We Offer</h6>
            <h2 class="fw-bold">Featured Services</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm glass-card">
                    <img src="assets/images/sr1.png" class="card-img-top" alt="Advanced Diagnostics" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Advanced Diagnostics</h5>
                        <p class="text-muted small">Advanced diagnostics with beat modern imaging machines.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm glass-card">
                    <img src="assets/images/sr2.png" class="card-img-top" alt="Specialized Surgeries" style="object-fit: cover;">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold">Specialized Surgeries</h5>
                        <p class="text-muted small">Specialized surgeries with modern medical cart equipments.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm glass-card">
                    <img src="assets/images/sr3.png" class="card-img-top" alt="Colonoscopy" style=" object-fit: cover;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Colonoscopy</h5>
                        <p class="text-muted small">Expert colon screening for inflammatory bowel diseases.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="doctors" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Professional Doctors</h2>
            <hr class="mx-auto bg-primary" style="width: 80px; height: 4px; border: none;">
        </div>

        <div class="row g-4 justify-content-center">
            <?php
            $get_docs = mysqli_query($conn, "SELECT * FROM users WHERE role='doctor'");
            while($doc = mysqli_fetch_assoc($get_docs)) {
            ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm doctor-card h-100">
                    <div class="doctor-img-wrapper">
                        <img src="assets/images/<?php echo $doc['image']; ?>" 
                        onerror="this.src='assets/images/default.png'" 
                        class="card-img-top">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Dr. <?php echo $doc['full_name']; ?></h5>
                        <p class="text-muted small">Specialist Gastroenterologist</p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Patients Say</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="testimonial-card p-5 shadow-sm bg-white rounded-4">
                    <i class="bi bi-quote fs-1 text-primary"></i>
                    <p class="fs-4 italic">"The care I received at ProHealth was exceptional. The booking was fast, and the doctors were very professional."</p>
                    <h5 class="fw-bold mt-4">Ahmed Ali</h5>
                    <span class="text-muted">Patient since 2024</span>
                </div>
            </div>
        </div>
    </div>
</section>
<footer id="contact" class="py-5  text-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h4 class="fw-bold mb-4">HEALTH<span class="text-primary">CLINIC</span></h4>
                <p class="text-secondary">Providing the best medical care for your family with a focus on digestive and colon health.</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-secondary text-decoration-none">Our Services</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none">Book Appointment</a></li>
                    <li><a href="#" class="text-secondary text-decoration-none">About Us</a></li>
                </ul>
            </div>
            <div  class="col-md-4">
                <h5 class="fw-bold mb-4">Contact Us</h5>
                <div class="d-flex mb-2">
                    <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                    <p class="text-secondary mb-0">Ain L Qadi Rue de Cherchel, Ténès, Algeria</p>
                </div>
                <div   class="d-flex mb-2">
                    <i class="bi bi-envelope-fill text-primary me-2"></i>
                    <p class="text-secondary mb-0">kobziliraounak@gmail.com</p>
                </div>
                <div class="d-flex mb-2">
                    <i class="bi bi-telephone-fill text-primary me-2"></i>
                    <p class="text-secondary mb-0">+213 675713256</p>
                </div>
            </div>
        </div>
        <hr class="my-4 border-secondary">
        <p class="text-center text-secondary mb-0">&copy; 2026 Health Clinic. All rights reserved.</p>
    </div>
</footer>



</body>
</html>