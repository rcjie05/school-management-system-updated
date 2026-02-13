<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('student');

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get study load
$stmt = $conn->prepare("
    SELECT s.subject_code, s.subject_name, s.units, sl.section, sl.status,
           u.name as teacher_name,
           GROUP_CONCAT(CONCAT(sch.day_of_week, ' ', 
               DATE_FORMAT(sch.start_time, '%h:%i%p'), '-',
               DATE_FORMAT(sch.end_time, '%h:%i%p')) SEPARATOR ', ') as schedule,
           GROUP_CONCAT(CONCAT(sch.building, ' - ', sch.room) SEPARATOR ', ') as room
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    LEFT JOIN users u ON sl.teacher_id = u.id
    LEFT JOIN schedules sch ON sch.study_load_id = sl.id
    WHERE sl.student_id = ?
    GROUP BY sl.id, s.subject_code, s.subject_name, s.units, sl.section, sl.status, u.name
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$subjects = [];
$totalUnits = 0;
$status = 'No Load';

while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
    $totalUnits += $row['units'];
    $status = ucfirst($row['status']);
}

echo json_encode([
    'success' => true,
    'stats' => [
        'total_subjects' => count($subjects),
        'total_units' => $totalUnits,
        'status' => $status
    ],
    'subjects' => $subjects
]);

$conn->close();
?>
