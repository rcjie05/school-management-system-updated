<?php
require_once '../../config.php';
requireRole('registrar');

header('Content-Type: application/json');

try {
    $status = $_GET['status'] ?? '';
    $type = $_GET['type'] ?? '';
    
    // Get feedback
    $sql = "SELECT 
                f.id,
                f.subject,
                f.message,
                f.type,
                f.rating,
                f.status,
                f.created_at as date,
                u.full_name as submitted_by
            FROM feedback f
            JOIN users u ON f.user_id = u.id
            WHERE 1=1";
    
    $params = [];
    
    if ($status) {
        $sql .= " AND f.status = ?";
        $params[] = $status;
    }
    
    if ($type) {
        $sql .= " AND f.type = ?";
        $params[] = $type;
    }
    
    $sql .= " ORDER BY f.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $feedback = $stmt->fetchAll();
    
    // Format dates
    foreach ($feedback as &$item) {
        $item['date'] = date('M d, Y h:i A', strtotime($item['date']));
    }
    
    // Get stats
    $statsStmt = $pdo->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved,
        AVG(rating) as avg_rating
        FROM feedback");
    $stats = $statsStmt->fetch();
    
    echo json_encode([
        'success' => true,
        'feedback' => $feedback,
        'stats' => $stats
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching feedback: ' . $e->getMessage()
    ]);
}
?>
