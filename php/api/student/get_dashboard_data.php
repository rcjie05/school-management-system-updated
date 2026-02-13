<?php
require_once '../../config.php';

header('Content-Type: application/json');

requireRole('student');

$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $conn->prepare("SELECT name, email, student_id, course, year_level, status FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get enrollment stats
$enrollment_status = ucfirst($user['status']);

// Get enrolled subjects count and total units
$stmt = $conn->prepare("
    SELECT COUNT(DISTINCT sl.id) as subject_count, SUM(s.units) as total_units
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    WHERE sl.student_id = ? AND sl.status = 'finalized'
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$load_stats = $stmt->get_result()->fetch_assoc();

// Get GPA
$stmt = $conn->prepare("
    SELECT AVG(final_grade) as gpa
    FROM grades
    WHERE student_id = ? AND final_grade IS NOT NULL
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$gpa_result = $stmt->get_result()->fetch_assoc();
$gpa = $gpa_result['gpa'] ? number_format($gpa_result['gpa'], 2) : null;

// Get today's schedule
$today = date('l'); // Get day name
$stmt = $conn->prepare("
    SELECT 
        s.subject_name,
        s.subject_code,
        sch.start_time,
        sch.end_time,
        sch.room,
        sch.building,
        CONCAT(u.name) as teacher_name
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    JOIN schedules sch ON sch.study_load_id = sl.id
    LEFT JOIN users u ON sl.teacher_id = u.id
    WHERE sl.student_id = ? 
    AND sl.status = 'finalized'
    AND sch.day_of_week = ?
    ORDER BY sch.start_time
");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$schedule_result = $stmt->get_result();

$schedule = [];
while ($row = $schedule_result->fetch_assoc()) {
    $schedule[] = [
        'subject_name' => $row['subject_code'] . ' - ' . $row['subject_name'],
        'teacher_name' => $row['teacher_name'] ?: 'TBA',
        'time' => date('g:i A', strtotime($row['start_time'])) . ' - ' . date('g:i A', strtotime($row['end_time'])),
        'room' => $row['room'] ? $row['building'] . ' - ' . $row['room'] : 'TBA'
    ];
}

// Get recent announcements
$stmt = $conn->prepare("
    SELECT title, content, DATE_FORMAT(created_at, '%M %d, %Y') as date
    FROM announcements
    WHERE target_audience IN ('all', 'students')
    ORDER BY created_at DESC
    LIMIT 5
");
$stmt->execute();
$announcements_result = $stmt->get_result();

$announcements = [];
while ($row = $announcements_result->fetch_assoc()) {
    $announcements[] = $row;
}

echo json_encode([
    'success' => true,
    'user' => [
        'name' => $user['name'],
        'email' => $user['email'],
        'student_id' => $user['student_id'],
        'course' => $user['course'],
        'year_level' => $user['year_level']
    ],
    'stats' => [
        'enrollment_status' => $enrollment_status,
        'enrolled_subjects' => $load_stats['subject_count'] ?: 0,
        'total_units' => $load_stats['total_units'] ?: 0,
        'gpa' => $gpa
    ],
    'schedule' => $schedule,
    'announcements' => $announcements
]);

$conn->close();
?>
