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

// Handle session messages
if (isset($_SESSION['success'])) {
    $message = $_SESSION['success'];
    $message_type = 'success';
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $message = $_SESSION['error'];
    $message_type = 'danger';
    unset($_SESSION['error']);
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_doctor'])) {
    $doctor_id = intval($_POST['doctor_id']);
    
    $stmt = $conn->prepare("DELETE FROM doctors WHERE Doctor_ID = ?");
    $stmt->bind_param("i", $doctor_id);
    
    if ($stmt->execute()) {
        $message = 'Doctor deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Failed to delete doctor. They may have existing appointments.';
        $message_type = 'danger';
    }
    
    $stmt->close();
}

// Get all doctors
$result = $conn->query("SELECT * FROM doctors ORDER BY Name");

closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - Luxury HMS</title>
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
                        <a class="nav-link" href="appointments.php">Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="doctors.php">Doctors</a>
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
            <div class="col-md-8">
                <h2 class="fw-bold text-dark-custom"><i class="bi bi-person-badge"></i> Manage Doctors</h2>
                <p class="text-muted">Add, view, edit, and delete doctor records</p>
            </div>
            <div class="col-md-4 text-end">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                    <i class="bi bi-plus-circle"></i> Add New Doctor
                </button>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Doctors Table -->
        <div class="card shadow-lg border-0">
            <div class="card-header">
                <h4 class="mb-0"><i class="bi bi-list-ul"></i> Doctors List</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Specialization</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Consultation Fee</th>
                                    <th>Availability</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($doctor = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $doctor['Doctor_ID']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($doctor['Name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($doctor['Specialization']); ?></td>
                                        <td><?php echo htmlspecialchars($doctor['Email']); ?></td>
                                        <td><?php echo htmlspecialchars($doctor['Phone']); ?></td>
                                        <td>$<?php echo number_format($doctor['Consultation_Fee'], 2); ?></td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#viewAvailabilityModal"
                                                    data-doctor-name="<?php echo htmlspecialchars($doctor['Name']); ?>"
                                                    data-availability='<?php echo htmlspecialchars($doctor['Availability_JSON']); ?>'>
                                                <i class="bi bi-eye"></i> View
                                            </button>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editDoctorModal"
                                                    data-doctor-id="<?php echo $doctor['Doctor_ID']; ?>"
                                                    data-doctor-name="<?php echo htmlspecialchars($doctor['Name']); ?>"
                                                    data-specialization="<?php echo htmlspecialchars($doctor['Specialization']); ?>"
                                                    data-email="<?php echo htmlspecialchars($doctor['Email']); ?>"
                                                    data-phone="<?php echo htmlspecialchars($doctor['Phone']); ?>"
                                                    data-fee="<?php echo $doctor['Consultation_Fee']; ?>"
                                                    data-availability='<?php echo htmlspecialchars($doctor['Availability_JSON']); ?>'>
                                                <i class="bi bi-pencil"></i> Edit
                                            </button>
                                            <form method="POST" action="" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this doctor? This action cannot be undone.');">
                                                <input type="hidden" name="doctor_id" value="<?php echo $doctor['Doctor_ID']; ?>">
                                                <button type="submit" name="delete_doctor" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-person-x" style="font-size: 4rem; color: #cbd5e1;"></i>
                        <p class="text-muted mt-3">No doctors found. Add your first doctor above.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Doctor Modal -->
    <div class="modal fade" id="addDoctorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="add_doctor.php">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Specialization</label>
                                <select class="form-select" name="specialization" required>
                                    <option value="">Select Specialization</option>
                                    <option value="Cardiology">Cardiology</option>
                                    <option value="Dermatology">Dermatology</option>
                                    <option value="Neurology">Neurology</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Consultation Fee</label>
                                <input type="number" step="0.01" class="form-control" name="consultation_fee" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Availability (JSON Format)</label>
                                <textarea class="form-control" name="availability_json" rows="5" required 
                                          placeholder='{"Monday": ["09:00-12:00", "14:00-17:00"], "Tuesday": ["09:00-12:00"], ...}'></textarea>
                                <small class="text-muted">Format: {"Day": ["HH:MM-HH:MM", ...]}</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Doctor Modal -->
    <div class="modal fade" id="editDoctorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="update_doctor.php">
                    <div class="modal-body">
                        <input type="hidden" id="edit_doctor_id" name="doctor_id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Specialization</label>
                                <select class="form-select" id="edit_specialization" name="specialization" required>
                                    <option value="Cardiology">Cardiology</option>
                                    <option value="Dermatology">Dermatology</option>
                                    <option value="Neurology">Neurology</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="edit_phone" name="phone" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Consultation Fee</label>
                                <input type="number" step="0.01" class="form-control" id="edit_fee" name="consultation_fee" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Availability (JSON Format)</label>
                                <textarea class="form-control" id="edit_availability" name="availability_json" rows="5" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Doctor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Availability Modal -->
    <div class="modal fade" id="viewAvailabilityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Doctor Availability</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Doctor:</strong> <span id="view_doctor_name"></span></p>
                    <pre id="view_availability" class="bg-light p-3 rounded"></pre>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Edit modal handler
        const editModal = document.getElementById('editDoctorModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('edit_doctor_id').value = button.dataset.doctorId;
            document.getElementById('edit_name').value = button.dataset.doctorName;
            document.getElementById('edit_specialization').value = button.dataset.specialization;
            document.getElementById('edit_email').value = button.dataset.email;
            document.getElementById('edit_phone').value = button.dataset.phone;
            document.getElementById('edit_fee').value = button.dataset.fee;
            document.getElementById('edit_availability').value = JSON.stringify(JSON.parse(button.dataset.availability), null, 2);
        });

        // View availability modal handler
        const viewModal = document.getElementById('viewAvailabilityModal');
        viewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('view_doctor_name').textContent = button.dataset.doctorName;
            document.getElementById('view_availability').textContent = JSON.stringify(JSON.parse(button.dataset.availability), null, 2);
        });
    </script>
</body>
</html>

