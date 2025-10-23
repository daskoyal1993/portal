<?php
// functions.php
include('dbConfig.php');


// Fetch patients from a given state
function getPatientsByState($state) {
    global $con;
    $query = "SELECT * FROM beluga_user_info WHERE state = ? AND role = 'user'";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $state);
    $stmt->execute();
    return $stmt->get_result();
}

// Fetch doctors who operate in a given state
function getDoctorsByState($state) {
    global $con;
    $query = "SELECT * FROM beluga_user_info WHERE FIND_IN_SET(?, state) AND role = 'doc'";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $state);
    $stmt->execute();
    return $stmt->get_result();
}
?>
