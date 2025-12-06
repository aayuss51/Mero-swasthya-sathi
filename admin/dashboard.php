<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'];
$conn = getDBConnection();

// Get statistics
$stats = [];

// Total Doctors
$result = $conn->query("SELECT COUNT(*) as total FROM doctors");
$stats['total_doctors'] = $result->fetch_assoc()['total'];

// Total Patients
$result = $conn->query("SELECT COUNT(*) as total FROM patients");
$stats['total_patients'] = $result->fetch_assoc()['total'];

// Pending Appointments
$result = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE Status = 'Pending'");
$stats['pending_appointments'] = $result->fetch_assoc()['total'];

// Approved Appointments
$result = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE Status = 'Approved'");
$stats['approved_appointments'] = $result->fetch_assoc()['total'];

// Total Appointments
$result = $conn->query("SELECT COUNT(*) as total FROM appointments");
$stats['total_appointments'] = $result->fetch_assoc()['total'];

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Luxury HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">
                <i class="bi bi-hospital"></i> Luxury HMS - Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="appointments.php">Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="doctors.php">Doctors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold text-dark-custom">Admin Dashboard</h2>
                <p class="text-muted">Welcome, <?php echo htmlspecialchars($admin_username); ?>!</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="card-number"><?php echo $stats['total_doctors']; ?></div>
                    <div class="card-label">Total Doctors</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="card-number"><?php echo $stats['total_patients']; ?></div>
                    <div class="card-label">Total Patients</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="card-number"><?php echo $stats['pending_appointments']; ?></div>
                    <div class="card-label">Pending Appointments</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="card-number"><?php echo $stats['total_appointments']; ?></div>
                    <div class="card-label">Total Appointments</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-lightning-charge"></i> Quick Actions</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-grid gap-2">
                            <a href="appointments.php" class="btn btn-primary">
                                <i class="bi bi-calendar-check"></i> Manage Appointments
                            </a>
                            <a href="doctors.php" class="btn btn-success">
                                <i class="bi bi-person-plus"></i> Manage Doctors
                            </a>
                            <a href="appointments.php?filter=pending" class="btn btn-warning">
                                <i class="bi bi-exclamation-triangle"></i> View Pending Appointments
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-info-circle"></i> System Information</h4>
                    </div>
                    <div class="card-body p-4">
                        <p class="mb-2"><strong>System Status:</strong> <span class="badge bg-success">Operational</span></p>
                        <p class="mb-2"><strong>Database:</strong> Connected</p>
                        <p class="mb-2"><strong>Total Approved:</strong> <?php echo $stats['approved_appointments']; ?> appointments</p>
                        <p class="mb-0"><strong>Last Updated:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



