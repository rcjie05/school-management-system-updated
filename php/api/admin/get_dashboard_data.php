<?php
require_once '../../config.php';

header('Content-Type: application/json');

requireRole('admin');

$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get total users
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$total_users = $stmt->get_result()->fetch_assoc()['count'];

// Get total students
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
$stmt->execute();
$total_students = $stmt->get_result()->fetch_assoc()['count'];

// Get total teachers
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'");
$stmt->execute();
$total_teachers = $stmt->get_result()->fetch_assoc()['count'];

// Get total buildings
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM buildings");
$stmt->execute();
$total_buildings = $stmt->get_result()->fetch_assoc()['count'];

// Get recent activity
$stmt = $conn->prepare("
    SELECT 
        al.action,
        u.name as user_name,
        DATE_FORMAT(al.created_at, '%M %d, %Y %h:%i %p') as date
    FROM audit_logs al
    JOIN users u ON al.user_id = u.id
    ORDER BY al.created_at DESC
    LIMIT 10
");
$stmt->execute();
$activity_result = $stmt->get_result();

$recent_activity = [];
while ($row = $activity_result->fetch_assoc()) {
    $recent_activity[] = $row;
}

echo json_encode([
    'success' => true,
    'stats' => [
        'total_users' => $total_users,
        'total_students' => $total_students,
        'total_teachers' => $total_teachers,
        'total_buildings' => $total_buildings
    ],
    'recent_activity' => $recent_activity
]);

$conn->close();
?>
