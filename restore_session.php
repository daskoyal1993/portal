<?php
session_start();
include_once('dbConfig.php'); // DB connection

if (!empty($_GET['email'])) {
    $email = $_GET['email'];

    $stmt = $con->prepare("SELECT session_data FROM nad_session_data WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($sessionDataJson);
    if ($stmt->fetch()) {
        $restoredSession = json_decode($sessionDataJson, true);
        if (is_array($restoredSession)) {
            $_SESSION = $restoredSession; // ✅ Restore session
            session_regenerate_id(); // Optional: helps prevent session fixation
            session_write_close();
            // ✅ Optional: redirect to desired page
            header("Location: https://inv-health.com/nad/v2-new-bkp/health-history.php");
            exit;
        }
    }
    $stmt->close();
}

// ❌ If not found or error
echo "Invalid or expired session.";
