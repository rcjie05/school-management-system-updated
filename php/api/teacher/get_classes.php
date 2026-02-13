<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('teacher');

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get detailed class information with student lists
$stmt = $conn->prepare("
    SELECT 
        s.subject_code,
        s.subject_name,
        s.units,
        sl.section,
        sl.id as study_load_id,
        GROUP_CONCAT(DISTINCT CONCAT(sch.day_of_week, ' ', 
            DATE_FORMAT(sch.start_time, '%h:%i%p'), '-',
            DATE_FORMAT(sch.end_time, '%h:%i%p')) SEPARATOR ', ') as schedule,
        GROUP_CONCAT(DISTINCT CONCAT(sch.building, ' - ', sch.room) SEPARATOR ', ') as rooms
    FROM study_loads sl
    JOIN subjects s ON sl.subject_id = s.id
    LEFT JOIN schedules sch ON sch.study_load_id = sl.id
    WHERE sl.teacher_id = ? AND sl.status = 'finalized'
    GROUP BY sl.id, s.subject_code, s.subject_name, s.units, sl.section
    ORDER BY s.subject_code, sl.section
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$classes_result = $stmt->get_result();

$classes = [];
while ($class_row = $classes_result->fetch_assoc()) {
    // Get students enrolled in this specific class
    $stmt2 = $conn->prepare("
        SELECT 
            u.id,
            u.name,
            u.student_id,
            u.email,
            u.course,
            u.year_level,
            COALESCE(g.midterm_grade, 0) as midterm_grade,
            COALESCE(g.final_grade, 0) as final_grade
        FROM study_loads sl
        JOIN users u ON sl.student_id = u.id
        LEFT JOIN grades g ON g.student_id = u.id AND g.subject_id = sl.subject_id
        WHERE sl.subject_id = (SELECT subject_id FROM study_loads WHERE id = ?)
        AND sl.section = ?
        AND sl.status = 'finalized'
        ORDER BY u.name
    ");
    $stmt2->bind_param("is", $class_row['study_load_id'], $class_row['section']);
    $stmt2->execute();
    $students_result = $stmt2->get_result();
    
    $students = [];
    while ($student = $students_result->fetch_assoc()) {
        $students[] = [
            'id' => $student['id'],
            'name' => $student['name'],
            'student_id' => $student['student_id'],
            'email' => $student['email'],
            'course' => $student['course'],
            'year_level' => $student['year_level'],
            'midterm_grade' => $student['midterm_grade'] ?: null,
            'final_grade' => $student['final_grade'] ?: null
        ];
    }
    
    $classes[] = [
        'subject_code' => $class_row['subject_code'],
        'subject_name' => $class_row['subject_name'],
        'section' => $class_row['section'],
        'units' => $class_row['units'],
        'schedule' => $class_row['schedule'] ?: 'TBA',
        'rooms' => $class_row['rooms'] ?: 'TBA',
        'student_count' => count($students),
        'students' => $students
    ];
}

echo json_encode([
    'success' => true,
    'classes' => $classes,
    'total_classes' => count($classes),
    'total_students' => array_sum(array_column($classes, 'student_count'))
]);

$conn->close();
?>
