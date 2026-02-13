<?php
require_once '../../config.php';
requireRole('registrar');

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $announcement_id = $input['announcement_id'] ?? null;
    $title = $input['title'] ?? '';
    $content = $input['content'] ?? '';
    $target_audience = $input['target_audience'] ?? 'all';
    $priority = $input['priority'] ?? 'medium';
    
    if (empty($title) || empty($content)) {
        throw new Exception('Title and content are required');
    }
    
    if ($announcement_id) {
        // Update existing announcement
        $stmt = $pdo->prepare("UPDATE announcements 
                               SET title = ?, content = ?, target_audience = ?, priority = ?
                               WHERE id = ? AND posted_by = ?");
        $stmt->execute([$title, $content, $target_audience, $priority, $announcement_id, $_SESSION['user_id']]);
        $message = 'Announcement updated successfully';
    } else {
        // Create new announcement
        $stmt = $pdo->prepare("INSERT INTO announcements (title, content, target_audience, priority, posted_by, created_at) 
                               VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$title, $content, $target_audience, $priority, $_SESSION['user_id']]);
        $message = 'Announcement posted successfully';
    }
    
    echo json_encode([
        'success' => true,
        'message' => $message
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error saving announcement: ' . $e->getMessage()
    ]);
}
?>
