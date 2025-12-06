<?php
session_start();
require_once '../config/database.php';

// Check if patient is logged in
if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit;
}

$patient_id = $_SESSION['patient_id'];
$specialization = $_GET['specialization'] ?? '';
$appointment_date = $_GET['appointment_date'] ?? '';
$error = '';
$success = '';

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $appointment_date = $_POST['appointment_date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $disease_ailment = trim($_POST['disease_ailment'] ?? '');
    
    if (empty($doctor_id) || empty($appointment_date) || empty($start_time) || empty($disease_ailment)) {
        $error = 'All fields are required.';
    } else {
        $conn = getDBConnection();
        
        // Calculate end time (assuming 1 hour slots)
        $end_time = date('H:i:s', strtotime($start_time . ' +1 hour'));
        
        // Check if slot is already booked
        $stmt = $conn->prepare("
            SELECT Appointment_ID FROM appointments 
            WHERE Doctor_ID = ? AND Appointment_Date = ? AND Start_Time = ? AND Status != 'Cancelled'
        ");
        $stmt->bind_param("iss", $doctor_id, $appointment_date, $start_time);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'This time slot is already booked. Please select another time.';
        } else {
            // Insert appointment
            $stmt = $conn->prepare("
                INSERT INTO appointments (Patient_ID, Doctor_ID, Appointment_Date, Start_Time, End_Time, Disease_Ailment, Status) 
                VALUES (?, ?, ?, ?, ?, ?, 'Pending')
            ");
            $stmt->bind_param("iissss", $patient_id, $doctor_id, $appointment_date, $start_time, $end_time, $disease_ailment);
            
            if ($stmt->execute()) {
                $success = 'Appointment booked successfully! It is pending approval.';
                // Reset form
                $specialization = '';
                $appointment_date = '';
            } else {
                $error = 'Failed to book appointment. Please try again.';
            }
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}

// Get available doctors
$available_doctors = [];
if (!empty($specialization) && !empty($appointment_date)) {
    $conn = getDBConnection();
    
    // Get day of week
    $day_of_week = date('l', strtotime($appointment_date));
    
    // Get all doctors with matching specialization
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE Specialization = ?");
    $stmt->bind_param("s", $specialization);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($doctor = $result->fetch_assoc()) {
        $availability = json_decode($doctor['Availability_JSON'], true);
        
        if (isset($availability[$day_of_week])) {
            // Get booked slots for this doctor on this date
            $stmt2 = $conn->prepare("
                SELECT Start_Time, End_Time FROM appointments 
                WHERE Doctor_ID = ? AND Appointment_Date = ? AND Status != 'Cancelled'
            ");
            $stmt2->bind_param("is", $doctor['Doctor_ID'], $appointment_date);
            $stmt2->execute();
            $booked_result = $stmt2->get_result();
            
            $booked_slots = [];
            while ($booking = $booked_result->fetch_assoc()) {
                $booked_slots[] = [
                    'start' => $booking['Start_Time'],
                    'end' => $booking['End_Time']
                ];
            }
            $stmt2->close();
            
            // Parse available time slots
            $available_slots = [];
            foreach ($availability[$day_of_week] as $slot) {
                list($start, $end) = explode('-', $slot);
                $start_time = strtotime($start);
                $end_time = strtotime($end);
                
                // Generate 1-hour slots
                $current = $start_time;
                while ($current < $end_time) {
                    $slot_start = date('H:i:s', $current);
                    $slot_end = date('H:i:s', $current + 3600);
                    
                    // Check if slot is not booked
                    $is_available = true;
                    foreach ($booked_slots as $booked) {
                        if (!($slot_end <= $booked['start'] || $slot_start >= $booked['end'])) {
                            $is_available = false;
                            break;
                        }
                    }
                    
                    if ($is_available) {
                        $available_slots[] = [
                            'start' => date('H:i', $current),
                            'start_db' => $slot_start
                        ];
                    }
                    
                    $current += 3600; // Add 1 hour
                }
            }
            
            if (!empty($available_slots)) {
                $doctor['available_slots'] = $available_slots;
                $available_doctors[] = $doctor;
            }
        }
    }
    
    $stmt->close();
    closeDBConnection($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Luxury HMS</title>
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
                        <a class="nav-link active" href="book_appointment.php">Book Appointment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="appointments.php">My Appointments</a>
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
                <h2 class="fw-bold text-dark-custom"><i class="bi bi-calendar-plus"></i> Book Appointment</h2>
                <p class="text-muted">Select a doctor and time slot for your appointment</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Search Form -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-search"></i> Find Available Doctors</h4>
            </div>
            <div class="card-body p-4">
                <form method="GET" action="">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="specialization" class="form-label">Disease/Ailment (Specialization)</label>
                            <select class="form-select" id="specialization" name="specialization" required>
                                <option value="">Select Specialization</option>
                                <option value="Cardiology" <?php echo $specialization == 'Cardiology' ? 'selected' : ''; ?>>Cardiology</option>
                                <option value="Dermatology" <?php echo $specialization == 'Dermatology' ? 'selected' : ''; ?>>Dermatology</option>
                                <option value="Neurology" <?php echo $specialization == 'Neurology' ? 'selected' : ''; ?>>Neurology</option>
                                <option value="Orthopedics" <?php echo $specialization == 'Orthopedics' ? 'selected' : ''; ?>>Orthopedics</option>
                                <option value="Pediatrics" <?php echo $specialization == 'Pediatrics' ? 'selected' : ''; ?>>Pediatrics</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="appointment_date" class="form-label">Desired Date</label>
                            <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                   min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($appointment_date); ?>" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Available Doctors -->
        <?php if (!empty($available_doctors)): ?>
            <div class="row g-4">
                <?php foreach ($available_doctors as $doctor): ?>
                    <div class="col-md-6">
                        <div class="card shadow-lg border-0 h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($doctor['Name']); ?></h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-briefcase"></i> <?php echo htmlspecialchars($doctor['Specialization']); ?>
                                </p>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($doctor['Email']); ?>
                                </p>
                                <p class="text-muted mb-3">
                                    <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($doctor['Phone']); ?>
                                </p>
                                <p class="fw-bold text-primary mb-3">
                                    <i class="bi bi-currency-dollar"></i> Consultation Fee: $<?php echo number_format($doctor['Consultation_Fee'], 2); ?>
                                </p>
                                
                                <hr>
                                
                                <h6 class="fw-bold mb-3">Available Time Slots:</h6>
                                <div class="row g-2 mb-3">
                                    <?php foreach ($doctor['available_slots'] as $slot): ?>
                                        <div class="col-6 col-md-4">
                                            <button type="button" class="btn btn-outline-primary w-100 slot-btn" 
                                                    data-doctor-id="<?php echo $doctor['Doctor_ID']; ?>"
                                                    data-slot-time="<?php echo $slot['start_db']; ?>"
                                                    data-doctor-name="<?php echo htmlspecialchars($doctor['Name']); ?>">
                                                <?php echo $slot['start']; ?>
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (!empty($specialization) && !empty($appointment_date)): ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> No available doctors found for the selected specialization and date. Please try another date or specialization.
            </div>
        <?php endif; ?>

        <!-- Booking Modal -->
        <div class="modal fade" id="bookingModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Appointment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="">
                        <div class="modal-body">
                            <input type="hidden" id="modal_doctor_id" name="doctor_id">
                            <input type="hidden" name="appointment_date" value="<?php echo htmlspecialchars($appointment_date); ?>">
                            <input type="hidden" id="modal_start_time" name="start_time">
                            
                            <p><strong>Doctor:</strong> <span id="modal_doctor_name"></span></p>
                            <p><strong>Date:</strong> <?php echo $appointment_date ? date('M d, Y', strtotime($appointment_date)) : ''; ?></p>
                            <p><strong>Time:</strong> <span id="modal_time_display"></span></p>
                            
                            <div class="mb-3">
                                <label for="disease_ailment" class="form-label">Disease/Ailment Description</label>
                                <textarea class="form-control" id="disease_ailment" name="disease_ailment" rows="3" required 
                                          placeholder="Describe your condition or symptoms..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Confirm Booking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.slot-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const doctorId = this.dataset.doctorId;
                const slotTime = this.dataset.slotTime;
                const doctorName = this.dataset.doctorName;
                const timeDisplay = this.textContent;
                
                document.getElementById('modal_doctor_id').value = doctorId;
                document.getElementById('modal_start_time').value = slotTime;
                document.getElementById('modal_doctor_name').textContent = doctorName;
                document.getElementById('modal_time_display').textContent = timeDisplay;
                
                const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
                modal.show();
            });
        });
    </script>
</body>
</html>



