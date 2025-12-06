<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$message = '';
$message_type = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $new_status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE appointments SET Status = ? WHERE Appointment_ID = ?");
    $stmt->bind_param("si", $new_status, $appointment_id);
    
    if ($stmt->execute()) {
        $message = 'Appointment status updated successfully!';
        $message_type = 'success';
    } else {
        $message = 'Failed to update appointment status.';
        $message_type = 'danger';
    }
    
    $stmt->close();
}

// Get filter
$filter = $_GET['filter'] ?? 'all';
$date_filter = $_GET['date'] ?? '';
$doctor_filter = $_GET['doctor'] ?? '';

// Build query
$query = "
    SELECT a.*, p.Name as Patient_Name, p.Email as Patient_Email, p.Phone as Patient_Phone,
           d.Name as Doctor_Name, d.Specialization, d.Email as Doctor_Email
    FROM appointments a
    JOIN patients p ON a.Patient_ID = p.Patient_ID
    JOIN doctors d ON a.Doctor_ID = d.Doctor_ID
    WHERE 1=1
";

if ($filter == 'pending') {
    $query .= " AND a.Status = 'Pending'";
} elseif ($filter == 'approved') {
    $query .= " AND a.Status = 'Approved'";
} elseif ($filter == 'cancelled') {
    $query .= " AND a.Status = 'Cancelled'";
}

if (!empty($date_filter)) {
    $query .= " AND a.Appointment_Date = '$date_filter'";
}

if (!empty($doctor_filter)) {
    $query .= " AND a.Doctor_ID = " . intval($doctor_filter);
}

$query .= " ORDER BY a.Appointment_Date DESC, a.Start_Time DESC";

$result = $conn->query($query);

// Get all doctors for filter
$doctors_result = $conn->query("SELECT Doctor_ID, Name FROM doctors ORDER BY Name");
$doctors = [];
while ($row = $doctors_result->fetch_assoc()) {
    $doctors[] = $row;
}

// Get doctor availability for a specific date (for check availability feature)
$check_date = $_GET['check_date'] ?? '';
$check_doctor_id = $_GET['check_doctor'] ?? '';
$doctor_schedule = null;

if (!empty($check_date) && !empty($check_doctor_id)) {
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE Doctor_ID = ?");
    $stmt->bind_param("i", $check_doctor_id);
    $stmt->execute();
    $doctor_result = $stmt->get_result();
    
    if ($doctor_result->num_rows > 0) {
        $doctor = $doctor_result->fetch_assoc();
        $day_of_week = date('l', strtotime($check_date));
        $availability = json_decode($doctor['Availability_JSON'], true);
        
        // Get booked appointments
        $stmt2 = $conn->prepare("
            SELECT Start_Time, End_Time, p.Name as Patient_Name 
            FROM appointments 
            JOIN patients p ON appointments.Patient_ID = p.Patient_ID
            WHERE Doctor_ID = ? AND Appointment_Date = ? AND Status != 'Cancelled'
        ");
        $stmt2->bind_param("is", $check_doctor_id, $check_date);
        $stmt2->execute();
        $booked_result = $stmt2->get_result();
        
        $booked_appointments = [];
        while ($booking = $booked_result->fetch_assoc()) {
            $booked_appointments[] = $booking;
        }
        
        $doctor_schedule = [
            'doctor' => $doctor,
            'day' => $day_of_week,
            'availability' => $availability[$day_of_week] ?? [],
            'booked' => $booked_appointments
        ];
        
        $stmt2->close();
    }
    $stmt->close();
}

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - Luxury HMS</title>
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
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="appointments.php">Appointments</a>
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
                <h2 class="fw-bold text-dark-custom"><i class="bi bi-calendar-check"></i> Manage Appointments</h2>
                <p class="text-muted">View, filter, and update appointment statuses</p>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-funnel"></i> Filters</h4>
            </div>
            <div class="card-body p-4">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="filter" class="form-select">
                                <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All</option>
                                <option value="pending" <?php echo $filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="approved" <?php echo $filter == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                <option value="cancelled" <?php echo $filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($date_filter); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Doctor</label>
                            <select name="doctor" class="form-select">
                                <option value="">All Doctors</option>
                                <?php foreach ($doctors as $doc): ?>
                                    <option value="<?php echo $doc['Doctor_ID']; ?>" <?php echo $doctor_filter == $doc['Doctor_ID'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($doc['Name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Check Doctor Availability -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-clock"></i> Check Doctor Availability</h4>
            </div>
            <div class="card-body p-4">
                <form method="GET" action="" class="row g-3">
                    <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                    <div class="col-md-4">
                        <label class="form-label">Select Doctor</label>
                        <select name="check_doctor" class="form-select" required>
                            <option value="">Select Doctor</option>
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?php echo $doc['Doctor_ID']; ?>" <?php echo $check_doctor_id == $doc['Doctor_ID'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($doc['Name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Select Date</label>
                        <input type="date" name="check_date" class="form-control" value="<?php echo htmlspecialchars($check_date); ?>" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">Check Availability</button>
                    </div>
                </form>

                <?php if ($doctor_schedule): ?>
                    <div class="mt-4">
                        <h5>Schedule for <?php echo htmlspecialchars($doctor_schedule['doctor']['Name']); ?> on <?php echo date('M d, Y', strtotime($check_date)); ?></h5>
                        <p><strong>Day:</strong> <?php echo $doctor_schedule['day']; ?></p>
                        <p><strong>Available Hours:</strong> <?php echo implode(', ', $doctor_schedule['availability']); ?></p>
                        
                        <?php if (!empty($doctor_schedule['booked'])): ?>
                            <h6 class="mt-3">Booked Appointments:</h6>
                            <ul class="list-group">
                                <?php foreach ($doctor_schedule['booked'] as $booking): ?>
                                    <li class="list-group-item">
                                        <?php echo date('h:i A', strtotime($booking['Start_Time'])); ?> - 
                                        <?php echo date('h:i A', strtotime($booking['End_Time'])); ?> - 
                                        Patient: <?php echo htmlspecialchars($booking['Patient_Name']); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-success mt-3">No appointments booked for this date.</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Appointments Table -->
        <div class="card shadow-lg border-0">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-list-ul"></i> Appointments List</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Disease/Ailment</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($appointment = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $appointment['Appointment_ID']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($appointment['Appointment_Date'])); ?></td>
                                        <td>
                                            <?php echo date('h:i A', strtotime($appointment['Start_Time'])); ?> - 
                                            <?php echo date('h:i A', strtotime($appointment['End_Time'])); ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($appointment['Patient_Name']); ?></strong><br>
                                            <small class="text-muted">
                                                <?php echo htmlspecialchars($appointment['Patient_Email']); ?><br>
                                                <?php echo htmlspecialchars($appointment['Patient_Phone']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($appointment['Doctor_Name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($appointment['Doctor_Email']); ?></small>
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
                                            <?php if ($status == 'Pending'): ?>
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['Appointment_ID']; ?>">
                                                    <input type="hidden" name="status" value="Approved">
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-success" 
                                                            onclick="return confirm('Approve this appointment?')">
                                                        <i class="bi bi-check"></i> Approve
                                                    </button>
                                                </form>
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['Appointment_ID']; ?>">
                                                    <input type="hidden" name="status" value="Cancelled">
                                                    <button type="submit" name="update_status" class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Cancel this appointment?')">
                                                        <i class="bi bi-x"></i> Cancel
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-muted">No actions</span>
                                            <?php endif; ?>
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
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



