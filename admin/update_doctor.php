<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $consultation_fee = floatval($_POST['consultation_fee'] ?? 0);
    $availability_json = trim($_POST['availability_json'] ?? '');
    
    // Validate JSON
    $availability = json_decode($availability_json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $_SESSION['error'] = 'Invalid JSON format for availability.';
        header('Location: doctors.php');
        exit;
    }
    
    if ($doctor_id <= 0 || empty($name) || empty($specialization) || empty($email) || empty($phone) || $consultation_fee <= 0) {
        $_SESSION['error'] = 'All fields are required and consultation fee must be greater than 0.';
        header('Location: doctors.php');
        exit;
    }
    
    $conn = getDBConnection();
    
    // Check if email already exists for another doctor
    $stmt = $conn->prepare("SELECT Doctor_ID FROM doctors WHERE Email = ? AND Doctor_ID != ?");
    $stmt->bind_param("si", $email, $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error'] = 'Email already exists for another doctor.';
        $stmt->close();
        closeDBConnection($conn);
        header('Location: doctors.php');
        exit;
    }
    $stmt->close();
    
    // Update doctor
    $stmt = $conn->prepare("UPDATE doctors SET Name = ?, Specialization = ?, Email = ?, Phone = ?, Consultation_Fee = ?, Availability_JSON = ? WHERE Doctor_ID = ?");
    $stmt->bind_param("ssssdsi", $name, $specialization, $email, $phone, $consultation_fee, $availability_json, $doctor_id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Doctor updated successfully!';
    } else {
        $_SESSION['error'] = 'Failed to update doctor.';
    }
    
    $stmt->close();
    closeDBConnection($conn);
}

header('Location: doctors.php');
exit;
?>



