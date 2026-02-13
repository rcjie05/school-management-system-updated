<?php
require_once '../../config.php';

header('Content-Type: application/json');

requireRole('registrar');

$application_id = intval($_GET['id'] ?? 0);

if ($application_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid application ID']);
    exit();
}

$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$stmt = $conn->prepare("
    SELECT id, name, email, student_id, course, year_level, status, created_at
    FROM users
    WHERE id = ? AND role = 'student'
");
$stmt->bind_param("i", $application_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Application not found']);
    exit();
}

$application = $result->fetch_assoc();

echo json_encode([
    'success' => true,
    'application' => $application
]);

$conn->close();
?>
