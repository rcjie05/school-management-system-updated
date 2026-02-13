<?php
require_once '../php/config.php';
requireRole('admin');

// Get current admin info
$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .setting-section { 
            padding: 1.5rem; 
            background: var(--background-main); 
            border-radius: var(--radius-md); 
            margin-bottom: 1rem; 
        }
        .setting-label { 
            font-weight: 600; 
            margin-bottom: 0.5rem; 
            display: block;
        }
        .setting-input { 
            width: 100%; 
            padding: 0.75rem; 
            border: 1px solid #ddd; 
            border-radius: var(--radius-md); 
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="logo-icon">OL</div>
                <div class="logo-text">Other Level's<span>Smart Schools</span></div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="users.php" class="nav-item"><span class="nav-icon">👥</span><span>User Management</span></a>
                    <a href="buildings.php" class="nav-item"><span class="nav-icon">🏢</span><span>Buildings & Rooms</span></a>
                    <a href="departments.php" class="nav-item"><span class="nav-icon">🏛️</span><span>Departments</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="audit_logs.php" class="nav-item"><span class="nav-icon">📋</span><span>Audit Logs</span></a>
                    <a href="settings.php" class="nav-item"><span class="nav-icon">⚙️</span><span>System Settings</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a href="account_settings.php" class="nav-item active"><span class="nav-icon">👤</span><span>My Account</span></a>
                    <a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a>
                </div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title">
                    <h1>My Account</h1>
                    <p class="page-subtitle">Manage your personal account settings</p>
                </div>
            </header>
            
            <!-- Profile Settings -->
            <div class="content-card" style="margin-bottom: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Profile Information</h2>
                </div>
                <form id="profileForm" onsubmit="saveProfile(event)">
                    <div class="setting-section">
                        <label class="setting-label">Full Name</label>
                        <input type="text" class="setting-input" id="fullName" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        
                        <label class="setting-label">Email</label>
                        <input type="email" class="setting-input" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        
                        <button type="submit" class="btn btn-primary">💾 Update Profile</button>
                    </div>
                </form>
            </div>
            
            <!-- Change Password -->
            <div class="content-card" style="margin-bottom: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Change Password</h2>
                </div>
                <form id="passwordForm" onsubmit="changePassword(event)">
                    <div class="setting-section">
                        <label class="setting-label">Current Password</label>
                        <input type="password" class="setting-input" id="currentPassword" required>
                        
                        <label class="setting-label">New Password</label>
                        <input type="password" class="setting-input" id="newPassword" required minlength="6">
                        
                        <label class="setting-label">Confirm New Password</label>
                        <input type="password" class="setting-input" id="confirmPassword" required minlength="6">
                        
                        <button type="submit" class="btn btn-primary">🔒 Update Password</button>
                    </div>
                </form>
            </div>
            
            <!-- Account Information -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Account Information</h2>
                </div>
                <div class="setting-section">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <strong>Role:</strong> Administrator
                        </div>
                        <div>
                            <strong>User ID:</strong> <?php echo $user['id']; ?>
                        </div>
                        <div>
                            <strong>Status:</strong> <?php echo ucfirst($user['status']); ?>
                        </div>
                        <div>
                            <strong>Account Created:</strong> <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        async function saveProfile(e) {
            e.preventDefault();
            
            const data = {
                name: document.getElementById('fullName').value,
                email: document.getElementById('email').value
            };
            
            const response = await fetch('../php/api/admin/update_profile.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            if (result.success) {
                alert('Profile updated successfully!');
            } else {
                alert('Error: ' + result.message);
            }
        }

        async function changePassword(e) {
            e.preventDefault();
            
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (newPassword !== confirmPassword) {
                alert('New passwords do not match!');
                return;
            }
            
            const data = {
                current_password: document.getElementById('currentPassword').value,
                new_password: newPassword
            };
            
            const response = await fetch('../php/api/admin/change_password.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            if (result.success) {
                alert('Password changed successfully!');
                document.getElementById('passwordForm').reset();
            } else {
                alert('Error: ' + result.message);
            }
        }
    </script>
</body>
</html>
