<?php
// notification_handler.php - Save this as a separate PHP file
header('Content-Type: application/json');
session_start();

// Database configuration - UPDATE THESE WITH YOUR ACTUAL CREDENTIALS
require_once 'config/config.php';
$host = $dbConfig['localhost'];
$username   = $dbConfig['username'];
$password   = $dbConfig['password'];
$dbname     = $dbConfig['dbname'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die(json_encode(['error' => 'Database connection failed']));
}

// Get current user ID - adjust this based on your auth system
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    die(json_encode(['error' => 'User not authenticated']));
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {
    case 'check_dismissed':
        checkNotificationDismissed($pdo, $userId);
        break;
    
    case 'dismiss':
        dismissNotification($pdo, $userId);
        break;
    
    default:
        echo json_encode(['error' => 'Invalid action']);
}

function checkNotificationDismissed($pdo, $userId) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notification_dismissals WHERE user_id = ? AND notification_type = 'chat_notification'");
    $stmt->execute([$userId]);
    $dismissed = $stmt->fetchColumn() > 0;
    
    echo json_encode(['dismissed' => $dismissed]);
}

function dismissNotification($pdo, $userId) {
    try {
        $stmt = $pdo->prepare("INSERT INTO notification_dismissals (user_id, notification_type) VALUES (?, 'chat_notification') ON DUPLICATE KEY UPDATE dismissed_at = CURRENT_TIMESTAMP");
        $stmt->execute([$userId]);
        
        echo json_encode(['success' => true]);
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Failed to dismiss notification']);
    }
}
?>