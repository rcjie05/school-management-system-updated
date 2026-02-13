<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('registrar');

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id, name, email, student_id, course, year_level FROM users WHERE role = 'student' AND status IN ('approved', 'active') ORDER BY name");
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) $students[] = $row;

echo json_encode(['success' => true, 'students' => $students]);
$conn->close();
?>
