<?php
require_once "dbConfig.php";// your DB connection
global $con;

$id = intval($_POST['id']);

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'Missing doctor ID.']);
    exit;
}

// Begin transaction
$con->begin_transaction();

try {
    // Step 1: Delete from beluga_doctor_patient_assignments
    $stmt1 = $con->prepare("DELETE FROM beluga_doctor_patient_assignments WHERE doctor_id = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    

    // Step 3: Delete from beluga_user_info (the doctor entry)
    $stmt3 = $con->prepare("DELETE FROM beluga_user_info WHERE id = ?");
    $stmt3->bind_param("i", $id);
    $stmt3->execute();
    $stmt3->close();

    // Commit if all succeeded
    $con->commit();

    echo json_encode(['status' => 'success', 'message' => 'Doctor and related data deleted successfully.']);

} catch (Exception $e) {
    $con->rollback();
    echo json_encode(['status' => 'error', 'message' => 'Failed to delete doctor: ' . $e->getMessage()]);
}
