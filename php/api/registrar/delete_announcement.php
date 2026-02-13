<?php
require_once '../../config.php';
requireRole('registrar');

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    $announcement_id = $input['announcement_id'] ?? null;
    
    if (!$announcement_id) {
        throw new Exception('Announcement ID is required');
    }
    
    // Only allow deleting own announcements
    $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ? AND posted_by = ?");
    $stmt->execute([$announcement_id, $_SESSION['user_id']]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Announcement deleted successfully'
        ]);
    } else {
        throw new Exception('Announcement not found or you do not have permission to delete it');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error deleting announcement: ' . $e->getMessage()
    ]);
}
?>
