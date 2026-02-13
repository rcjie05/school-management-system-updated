<?php
require_once '../../config.php';
header('Content-Type: application/json');
requireRole('admin');

$conn = getDBConnection();

// Get filter parameters
$role = isset($_GET['role']) ? $_GET['role'] : null;
$status = isset($_GET['status']) ? $_GET['status'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;

// Build query
$sql = "SELECT id, name, email, role, status, student_id, course, year_level, department, 
        office_location, deactivated_until, deactivation_reason, 
        DATE_FORMAT(created_at, '%M %d, %Y') as created_date 
        FROM users WHERE 1=1";

$params = [];
$types = "";

if ($role) {
    $sql .= " AND role = ?";
    $params[] = $role;
    $types .= "s";
}

if ($status) {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

if ($search) {
    $sql .= " AND (name LIKE ? OR email LIKE ? OR student_id LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "sss";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode([
    'success' => true,
    'users' => $users,
    'total' => count($users)
]);

$conn->close();
?>
