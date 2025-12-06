<?php
session_start();
require_once '../config/database.php';

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit;
}

$patient_id = $_SESSION['patient_id'];
$patient_name = $_SESSION['patient_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Luxury HMS</title>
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
                <i class="bi bi-hospital"></i> Luxury HMS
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
                        <a class="nav-link" href="appointments.php">My Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Home</a>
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
                <h2 class="fw-bold text-dark-custom">Welcome, <?php echo htmlspecialchars($patient_name); ?>!</h2>
                <p class="text-muted">Manage your appointments and find available doctors</p>
            </div>
        </div>

        <!-- Doctor Availability Check Section -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-search"></i> Check Doctor Availability</h4>
            </div>
            <div class="card-body p-4">
                <form id="availabilityForm" method="GET" action="book_appointment.php">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="specialization" class="form-label">Disease/Ailment (Specialization)</label>
                            <select class="form-select" id="specialization" name="specialization" required>
                                <option value="">Select Specialization</option>
                                <option value="Cardiology">Cardiology</option>
                                <option value="Dermatology">Dermatology</option>
                                <option value="Neurology">Neurology</option>
                                <option value="Orthopedics">Orthopedics</option>
                                <option value="Pediatrics">Pediatrics</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="appointment_date" class="form-label">Desired Date</label>
                            <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Find Available Doctors
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-4 mb-4">
            <?php
            $conn = getDBConnection();
            
            // Get total appointments
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE Patient_ID = ?");
            $stmt->bind_param("i", $patient_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $total_appointments = $result->fetch_assoc()['total'];
            $stmt->close();
            
            // Get pending appointments
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE Patient_ID = ? AND Status = 'Pending'");
            $stmt->bind_param("i", $patient_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $pending_appointments = $result->fetch_assoc()['total'];
            $stmt->close();
            
            // Get approved appointments
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE Patient_ID = ? AND Status = 'Approved'");
            $stmt->bind_param("i", $patient_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $approved_appointments = $result->fetch_assoc()['total'];
            $stmt->close();
            
            closeDBConnection($conn);
            ?>
            
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="card-number"><?php echo $total_appointments; ?></div>
                    <div class="card-label">Total Appointments</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="card-number"><?php echo $pending_appointments; ?></div>
                    <div class="card-label">Pending Appointments</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-card text-center">
                    <div class="card-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="card-number"><?php echo $approved_appointments; ?></div>
                    <div class="card-label">Approved Appointments</div>
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="card shadow-lg border-0">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-list-ul"></i> Recent Appointments</h4>
            </div>
            <div class="card-body p-4">
                <?php
                $conn = getDBConnection();
                $stmt = $conn->prepare("
                    SELECT a.*, d.Name as Doctor_Name, d.Specialization 
                    FROM appointments a 
                    JOIN doctors d ON a.Doctor_ID = d.Doctor_ID 
                    WHERE a.Patient_ID = ? 
                    ORDER BY a.Appointment_Date DESC, a.Start_Time DESC 
                    LIMIT 5
                ");
                $stmt->bind_param("i", $patient_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0):
                ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Disease/Ailment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($appointment = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($appointment['Appointment_Date'])); ?></td>
                                        <td><?php echo date('h:i A', strtotime($appointment['Start_Time'])); ?> - <?php echo date('h:i A', strtotime($appointment['End_Time'])); ?></td>
                                        <td><?php echo htmlspecialchars($appointment['Doctor_Name']); ?></td>
                                        <td><?php echo htmlspecialchars($appointment['Specialization']); ?></td>
                                        <td><?php echo htmlspecialchars($appointment['Disease_Ailment']); ?></td>
                                        <td>
                                            <?php
                                            $status = $appointment['Status'];
                                            $badge_class = $status == 'Approved' ? 'bg-success' : ($status == 'Pending' ? 'bg-warning' : 'bg-danger');
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="appointments.php" class="btn btn-primary">View All Appointments</a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x" style="font-size: 3rem; color: #cbd5e1;"></i>
                        <p class="text-muted mt-3">No appointments yet. Book your first appointment above!</p>
                    </div>
                <?php endif; ?>
                
                <?php
                $stmt->close();
                closeDBConnection($conn);
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



