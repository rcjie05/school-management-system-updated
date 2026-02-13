<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('admin');

$conn = getDBConnection();

$target = isset($_GET['target']) ? $_GET['target'] : null;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;

$sql = "
    SELECT 
        a.id,
        a.title,
        a.content,
        a.target_audience,
        a.priority,
        u.name as posted_by_name,
        DATE_FORMAT(a.created_at, '%M %d, %Y %h:%i %p') as date,
        a.created_at as timestamp
    FROM announcements a
    JOIN users u ON a.posted_by = u.id
    WHERE 1=1
";

$params = [];
$types = "";

if ($target) {
    $sql .= " AND a.target_audience = ?";
    $params[] = $target;
    $types .= "s";
}

$sql .= " ORDER BY a.created_at DESC LIMIT ?";
$params[] = $limit;
$types .= "i";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$announcements = [];
while ($row = $result->fetch_assoc()) {
    $announcements[] = $row;
}

echo json_encode([
    'success' => true,
    'announcements' => $announcements,
    'total' => count($announcements)
]);

$conn->close();
?>
