<?php
session_start();
require_once '../config/database.php';

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit;
}

$patient_id = $_SESSION['patient_id'];
$filter = $_GET['filter'] ?? 'all';

$conn = getDBConnection();

// Build query based on filter
$query = "
    SELECT a.*, d.Name as Doctor_Name, d.Specialization, d.Email as Doctor_Email, d.Phone as Doctor_Phone 
    FROM appointments a 
    JOIN doctors d ON a.Doctor_ID = d.Doctor_ID 
    WHERE a.Patient_ID = ?
";

if ($filter == 'pending') {
    $query .= " AND a.Status = 'Pending'";
} elseif ($filter == 'approved') {
    $query .= " AND a.Status = 'Approved'";
} elseif ($filter == 'cancelled') {
    $query .= " AND a.Status = 'Cancelled'";
}

$query .= " ORDER BY a.Appointment_Date DESC, a.Start_Time DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Luxury HMS</title>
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
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="appointments.php">My Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="book_appointment.php">Book Appointment</a>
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
                <h2 class="fw-bold text-dark-custom"><i class="bi bi-calendar-check"></i> My Appointments</h2>
                <p class="text-muted">View and manage your appointment history</p>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-body p-3">
                <div class="btn-group" role="group">
                    <a href="?filter=all" class="btn <?php echo $filter == 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                        All Appointments
                    </a>
                    <a href="?filter=pending" class="btn <?php echo $filter == 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
                        Pending
                    </a>
                    <a href="?filter=approved" class="btn <?php echo $filter == 'approved' ? 'btn-success' : 'btn-outline-success'; ?>">
                        Approved
                    </a>
                    <a href="?filter=cancelled" class="btn <?php echo $filter == 'cancelled' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                        Cancelled
                    </a>
                </div>
            </div>
        </div>

        <!-- Appointments Table -->
        <div class="card shadow-lg border-0">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-list-ul"></i> Appointment List</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($result->num_rows > 0): ?>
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
                                    <th>Contact</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($appointment = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo date('M d, Y', strtotime($appointment['Appointment_Date'])); ?></strong>
                                        </td>
                                        <td>
                                            <?php echo date('h:i A', strtotime($appointment['Start_Time'])); ?> - 
                                            <?php echo date('h:i A', strtotime($appointment['End_Time'])); ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($appointment['Doctor_Name']); ?></strong>
                                        </td>
                                        <td><?php echo htmlspecialchars($appointment['Specialization']); ?></td>
                                        <td><?php echo htmlspecialchars($appointment['Disease_Ailment']); ?></td>
                                        <td>
                                            <?php
                                            $status = $appointment['Status'];
                                            $badge_class = $status == 'Approved' ? 'bg-success' : ($status == 'Pending' ? 'bg-warning' : 'bg-danger');
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                        </td>
                                        <td>
                                            <small>
                                                <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($appointment['Doctor_Email']); ?><br>
                                                <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($appointment['Doctor_Phone']); ?>
                                            </small>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 4rem; color: #cbd5e1;"></i>
                        <p class="text-muted mt-3">No appointments found.</p>
                        <a href="book_appointment.php" class="btn btn-primary mt-2">Book Your First Appointment</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php
    $stmt->close();
    closeDBConnection($conn);
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



