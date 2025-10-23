<?php
// assign_doctor.php
include('dbConfig.php');
include('functions.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patientId = $_POST['patient_id'];
    $doctorId = $_POST['doctor_id'];

    // Assign the doctor to the patient
    assignDoctorToPatient($patientId, $doctorId);

    // Redirect back to admin dashboard
    header('Location: admin_dashboard.php');
    exit();
}
?>
