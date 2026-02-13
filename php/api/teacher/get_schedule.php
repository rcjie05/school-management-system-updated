<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('teacher');

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get full schedule for the teacher
$stmt = $conn->prepare("
    SELECT 
        s.subject_code,
        s.subject_name,
        s.units,
        sl.section,
        sch.day_of_week,
        sch.start_time,
        sch.end_time,
        sch.room,
        sch.building,
        COUNT(DISTINCT sl2.student_id) as student_count
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    JOIN schedules sch ON sch.study_load_id = sl.id
    LEFT JOIN study_loads sl2 ON sl2.subject_id = s.id AND sl2.section = sl.section AND sl2.status = 'finalized'
    WHERE sl.teacher_id = ? AND sl.status = 'finalized'
    GROUP BY sl.id, s.subject_code, s.subject_name, s.units, sl.section, sch.day_of_week, sch.start_time, sch.end_time, sch.room, sch.building
    ORDER BY 
        FIELD(sch.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
        sch.start_time
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$schedule_by_day = [
    'Monday' => [],
    'Tuesday' => [],
    'Wednesday' => [],
    'Thursday' => [],
    'Friday' => [],
    'Saturday' => [],
    'Sunday' => []
];

while ($row = $result->fetch_assoc()) {
    $day = $row['day_of_week'];
    $schedule_by_day[$day][] = [
        'subject_code' => $row['subject_code'],
        'subject_name' => $row['subject_name'],
        'section' => $row['section'],
        'time' => date('g:i A', strtotime($row['start_time'])) . ' - ' . date('g:i A', strtotime($row['end_time'])),
        'room' => $row['building'] . ' - ' . $row['room'],
        'student_count' => $row['student_count'],
        'units' => $row['units']
    ];
}

// Get summary statistics
$total_hours = 0;
$classes_per_day = [];
foreach ($schedule_by_day as $day => $classes) {
    $classes_per_day[$day] = count($classes);
    foreach ($classes as $class) {
        // Calculate hours (rough estimate: 1 class = varies by schedule)
        $total_hours += 2; // Assuming average 2 hours per class
    }
}

echo json_encode([
    'success' => true,
    'schedule' => $schedule_by_day,
    'summary' => [
        'total_weekly_hours' => $total_hours,
        'classes_per_day' => $classes_per_day
    ]
]);

$conn->close();
?>
