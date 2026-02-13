<?php
require_once '../../config.php';
requireRole('registrar');

header('Content-Type: application/json');

try {
    $semester = $_GET['semester'] ?? '';
    $school_year = $_GET['school_year'] ?? '';
    
    $sql = "SELECT 
                g.id,
                s.student_number,
                u.full_name as student_name,
                s.course,
                s.year_level,
                sub.subject_code,
                sub.subject_name,
                sub.units,
                g.midterm_grade,
                g.final_grade,
                g.remarks,
                g.semester,
                g.school_year
            FROM grades g
            JOIN students s ON g.student_id = s.id
            JOIN users u ON s.user_id = u.id
            JOIN subjects sub ON g.subject_id = sub.id
            WHERE 1=1";
    
    $params = [];
    
    if ($semester) {
        $sql .= " AND g.semester = ?";
        $params[] = $semester;
    }
    
    if ($school_year) {
        $sql .= " AND g.school_year = ?";
        $params[] = $school_year;
    }
    
    $sql .= " ORDER BY s.student_number, sub.subject_code";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $grades = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'grades' => $grades
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching grades: ' . $e->getMessage()
    ]);
}
?>
