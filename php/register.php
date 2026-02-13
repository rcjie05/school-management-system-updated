<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$name = sanitizeInput($_POST['name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$student_id = sanitizeInput($_POST['student_id'] ?? '');
$course = sanitizeInput($_POST['course'] ?? '');
$year_level = sanitizeInput($_POST['year_level'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if (empty($name) || empty($email) || empty($student_id) || empty($course) || empty($year_level) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit();
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit();
}

$conn = getDBConnection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered']);
    exit();
}

// Check if student ID already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Student ID already registered']);
    exit();
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, email, student_id, course, year_level, password, role, status) VALUES (?, ?, ?, ?, ?, ?, 'student', 'pending')");
$stmt->bind_param("ssssss", $name, $email, $student_id, $course, $year_level, $hashed_password);

if ($stmt->execute()) {
    $user_id = $conn->insert_id;
    
    // Create notification for registrars
    $notification_message = "New student registration: $name ($student_id)";
    $registrar_stmt = $conn->prepare("SELECT id FROM users WHERE role = 'registrar'");
    $registrar_stmt->execute();
    $registrars = $registrar_stmt->get_result();
    
    while ($registrar = $registrars->fetch_assoc()) {
        createNotification($conn, $registrar['id'], 'New Registration', $notification_message);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful! Please wait for approval from the registrar.'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
}

$conn->close();
?>
