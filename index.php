<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mero Swasthya Sathi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-hospital"></i> Luxury HMS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <?php if (isset($_SESSION['patient_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="patient/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="patient/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="patient/login.php">Patient Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="patient/register.php">Register</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Carousel -->
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-slide hero-slide-1">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                        <h1 class="display-3 fw-bold mb-4">World-Class Healthcare</h1>
                        <p class="lead mb-4">Experience excellence in medical care with our state-of-the-art facilities</p>
                        <a href="patient/register.php" class="btn btn-primary btn-lg px-5 py-3">Book Appointment</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide hero-slide-2">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                        <h1 class="display-3 fw-bold mb-4">Expert Medical Professionals</h1>
                        <p class="lead mb-4">Our team of specialists is dedicated to your health and well-being</p>
                        <a href="patient/register.php" class="btn btn-primary btn-lg px-5 py-3">Get Started</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide hero-slide-3">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                        <h1 class="display-3 fw-bold mb-4">Advanced Technology</h1>
                        <p class="lead mb-4">Cutting-edge medical equipment for accurate diagnosis and treatment</p>
                        <a href="patient/register.php" class="btn btn-primary btn-lg px-5 py-3">Schedule Visit</a>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4 fw-bold text-dark-custom">Our Services</h2>
                <p class="lead text-muted">Comprehensive healthcare solutions for all your needs</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="service-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                            <h4 class="fw-bold">Cardiology</h4>
                            <p class="text-muted">Expert heart care and cardiovascular treatments</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <h4 class="fw-bold">Dermatology</h4>
                            <p class="text-muted">Advanced skin care and dermatological solutions</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi bi-brain"></i>
                            </div>
                            <h4 class="fw-bold">Neurology</h4>
                            <p class="text-muted">Specialized neurological diagnosis and treatment</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi bi-bone"></i>
                            </div>
                            <h4 class="fw-bold">Orthopedics</h4>
                            <p class="text-muted">Bone and joint care with modern techniques</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi bi-emoji-smile-fill"></i>
                            </div>
                            <h4 class="fw-bold">Pediatrics</h4>
                            <p class="text-muted">Compassionate care for children and infants</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card card h-100 shadow-sm border-0">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <h4 class="fw-bold">Easy Booking</h4>
                            <p class="text-muted">Simple online appointment scheduling system</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-4 fw-bold text-dark-custom mb-4">About Our Hospital</h2>
                    <p class="lead text-muted mb-4">
                        We are committed to providing world-class healthcare services with a focus on patient care, 
                        advanced medical technology, and a team of highly qualified medical professionals.
                    </p>
                    <p class="text-muted">
                        Our state-of-the-art facilities and personalized approach ensure that every patient receives 
                        the best possible care. We combine medical excellence with compassionate service to create 
                        a healing environment for all.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="about-stats row g-4">
                        <div class="col-6">
                            <div class="stat-card text-center p-4 bg-light rounded">
                                <h3 class="fw-bold text-primary">50+</h3>
                                <p class="text-muted mb-0">Expert Doctors</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center p-4 bg-light rounded">
                                <h3 class="fw-bold text-primary">1000+</h3>
                                <p class="text-muted mb-0">Happy Patients</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center p-4 bg-light rounded">
                                <h3 class="fw-bold text-primary">15+</h3>
                                <p class="text-muted mb-0">Specializations</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center p-4 bg-light rounded">
                                <h3 class="fw-bold text-primary">24/7</h3>
                                <p class="text-muted mb-0">Emergency Care</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark-custom text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3"><i class="bi bi-hospital"></i> Luxury HMS</h5>
                    <p class="text-muted">Providing exceptional healthcare services with compassion and excellence.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">&copy; <?php echo date('Y'); ?> Hospital Management System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



