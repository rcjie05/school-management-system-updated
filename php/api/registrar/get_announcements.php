<?php
require_once '../../config.php';
requireRole('registrar');

header('Content-Type: application/json');

try {
    $target = $_GET['target'] ?? '';
    
    $sql = "SELECT 
                a.id,
                a.title,
                a.content,
                a.target_audience,
                a.priority,
                a.created_at as date,
                u.full_name as posted_by_name
            FROM announcements a
            JOIN users u ON a.posted_by = u.id
            WHERE (a.target_audience = 'all' OR a.target_audience = 'registrar')";
    
    $params = [];
    
    if ($target) {
        $sql = "SELECT 
                a.id,
                a.title,
                a.content,
                a.target_audience,
                a.priority,
                a.created_at as date,
                u.full_name as posted_by_name
            FROM announcements a
            JOIN users u ON a.posted_by = u.id
            WHERE a.target_audience = ?";
        $params[] = $target;
    }
    
    $sql .= " ORDER BY a.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $announcements = $stmt->fetchAll();
    
    // Format dates
    foreach ($announcements as &$announcement) {
        $announcement['date'] = date('M d, Y h:i A', strtotime($announcement['date']));
    }
    
    echo json_encode([
        'success' => true,
        'announcements' => $announcements
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching announcements: ' . $e->getMessage()
    ]);
}
?>
