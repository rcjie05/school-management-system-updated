<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('admin');

$conn = getDBConnection();
$admin_id = $_SESSION['user_id'];

$input = json_decode(file_get_contents('php://input'), true);

$announcement_id = isset($input['announcement_id']) ? intval($input['announcement_id']) : null;
$title = isset($input['title']) ? sanitizeInput($input['title']) : null;
$content = isset($input['content']) ? sanitizeInput($input['content']) : null;
$target_audience = isset($input['target_audience']) ? $input['target_audience'] : 'all';
$priority = isset($input['priority']) ? $input['priority'] : 'medium';

if (!$title || !$content) {
    echo json_encode(['success' => false, 'message' => 'Title and content are required']);
    exit();
}

if ($announcement_id) {
    // Update existing
    $stmt = $conn->prepare("
        UPDATE announcements 
        SET title = ?, content = ?, target_audience = ?, priority = ?
        WHERE id = ?
    ");
    $stmt->bind_param("ssssi", $title, $content, $target_audience, $priority, $announcement_id);
    
    if ($stmt->execute()) {
        logAction($conn, $admin_id, "Updated announcement: $title", 'announcements', $announcement_id);
        echo json_encode(['success' => true, 'message' => 'Announcement updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update announcement']);
    }
} else {
    // Create new
    $stmt = $conn->prepare("
        INSERT INTO announcements (title, content, target_audience, priority, posted_by)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssi", $title, $content, $target_audience, $priority, $admin_id);
    
    if ($stmt->execute()) {
        $new_id = $conn->insert_id;
        logAction($conn, $admin_id, "Posted announcement: $title", 'announcements', $new_id);
        
        // Create notifications for target users
        $target_roles = ($target_audience === 'all') ? ['student', 'teacher', 'registrar', 'admin'] : [$target_audience];
        
        foreach ($target_roles as $role) {
            $stmt2 = $conn->prepare("SELECT id FROM users WHERE role = ? AND status IN ('active', 'approved')");
            $stmt2->bind_param("s", $role);
            $stmt2->execute();
            $users = $stmt2->get_result();
            
            while ($user = $users->fetch_assoc()) {
                createNotification($conn, $user['id'], "New Announcement: $title", substr($content, 0, 100));
            }
        }
        
        echo json_encode(['success' => true, 'message' => 'Announcement posted successfully', 'announcement_id' => $new_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to post announcement']);
    }
}

$conn->close();
?>
