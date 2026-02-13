<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('registrar');

$student_id = intval($_GET['student_id'] ?? 0);
$conn = getDBConnection();

$stmt = $conn->prepare("
    SELECT sl.id as load_id, s.id as subject_id, s.subject_code, s.subject_name, s.units, sl.status
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    WHERE sl.student_id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$load = [];
while ($row = $result->fetch_assoc()) $load[] = $row;

echo json_encode(['success' => true, 'load' => $load]);
$conn->close();
?>
