<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('student');

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        s.subject_code, s.subject_name, s.units,
        sl.section,
        sch.day_of_week, sch.start_time, sch.end_time, sch.room, sch.building,
        u.name as teacher_name
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    LEFT JOIN schedules sch ON sch.study_load_id = sl.id
    LEFT JOIN users u ON sl.teacher_id = u.id
    WHERE sl.student_id = ? AND sl.status = 'finalized'
    ORDER BY sch.day_of_week, sch.start_time
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$schedule = [];
$classes = [];
$classesMap = [];

while ($row = $result->fetch_assoc()) {
    $key = $row['subject_code'];
    if (!isset($classesMap[$key])) {
        $classesMap[$key] = [
            'subject_code' => $row['subject_code'],
            'subject_name' => $row['subject_name'],
            'units' => $row['units'],
            'section' => $row['section'],
            'teacher_name' => $row['teacher_name'] ?: 'TBA',
            'schedule' => '',
            'room' => $row['building'] . ' - ' . $row['room']
        ];
    }
    
    if ($row['day_of_week']) {
        $time = date('g:i A', strtotime($row['start_time']));
        $schedule[] = [
            'day' => $row['day_of_week'],
            'time' => $time,
            'subject' => $row['subject_code'],
            'room' => $row['building'] . ' - ' . $row['room'],
            'teacher' => $row['teacher_name'] ?: 'TBA'
        ];
        
        $classesMap[$key]['schedule'] .= $row['day_of_week'] . ' ' . 
            date('g:iA', strtotime($row['start_time'])) . '-' . 
            date('g:iA', strtotime($row['end_time'])) . ', ';
    }
}

foreach ($classesMap as $class) {
    $class['schedule'] = rtrim($class['schedule'], ', ');
    $classes[] = $class;
}

echo json_encode(['success' => true, 'schedule' => $schedule, 'classes' => $classes]);
$conn->close();
?>
