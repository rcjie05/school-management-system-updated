<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('teacher');

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['student_id']) || !isset($input['subject_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

$student_id = intval($input['student_id']);
$subject_id = intval($input['subject_id']);
$midterm_grade = isset($input['midterm_grade']) ? floatval($input['midterm_grade']) : null;
$final_grade = isset($input['final_grade']) ? floatval($input['final_grade']) : null;
$semester = isset($input['semester']) ? $input['semester'] : 'First Semester';
$school_year = isset($input['school_year']) ? $input['school_year'] : '2024-2025';

// Verify that this teacher is assigned to teach this subject
$stmt = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM study_loads 
    WHERE teacher_id = ? AND subject_id = ? AND status = 'finalized'
");
$stmt->bind_param("ii", $user_id, $subject_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if ($result['count'] == 0) {
    echo json_encode(['success' => false, 'message' => 'You are not authorized to grade this subject']);
    exit();
}

// Validate grades
if ($midterm_grade !== null && ($midterm_grade < 0 || $midterm_grade > 100)) {
    echo json_encode(['success' => false, 'message' => 'Midterm grade must be between 0 and 100']);
    exit();
}

if ($final_grade !== null && ($final_grade < 0 || $final_grade > 100)) {
    echo json_encode(['success' => false, 'message' => 'Final grade must be between 0 and 100']);
    exit();
}

// Determine remarks based on final grade
$remarks = null;
if ($final_grade !== null) {
    if ($final_grade >= 75) {
        $remarks = 'Passed';
    } else {
        $remarks = 'Failed';
    }
}

// Check if grade record exists
$stmt = $conn->prepare("
    SELECT id FROM grades 
    WHERE student_id = ? AND subject_id = ? AND semester = ? AND school_year = ?
");
$stmt->bind_param("iiss", $student_id, $subject_id, $semester, $school_year);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    // Update existing grade
    $stmt = $conn->prepare("
        UPDATE grades 
        SET midterm_grade = COALESCE(?, midterm_grade),
            final_grade = COALESCE(?, final_grade),
            remarks = COALESCE(?, remarks)
        WHERE id = ?
    ");
    $stmt->bind_param("ddsi", $midterm_grade, $final_grade, $remarks, $existing['id']);
} else {
    // Insert new grade record
    $stmt = $conn->prepare("
        INSERT INTO grades (student_id, subject_id, midterm_grade, final_grade, semester, school_year, remarks)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iiddsss", $student_id, $subject_id, $midterm_grade, $final_grade, $semester, $school_year, $remarks);
}

if ($stmt->execute()) {
    // Log the action
    logAction($conn, $user_id, "Submitted grades for student ID $student_id", 'grades', $student_id);
    
    // Create notification for student
    createNotification($conn, $student_id, "New Grade Posted", "A new grade has been posted for your subject.");
    
    echo json_encode([
        'success' => true,
        'message' => 'Grade submitted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to submit grade: ' . $stmt->error
    ]);
}

$conn->close();
?>
