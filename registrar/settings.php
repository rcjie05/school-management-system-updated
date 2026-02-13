<?php
require_once '../php/config.php';
requireRole('registrar');

// Get current user info
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Registrar Dashboard</title>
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
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="logo-icon">OL</div>
                <div class="logo-text">
                    Other Level's
                    <span>Smart Schools</span>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item">
                        <span class="nav-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="applications.php" class="nav-item">
                        <span class="nav-icon">📋</span>
                        <span>Applications</span>
                    </a>
                    <a href="manage_loads.php" class="nav-item">
                        <span class="nav-icon">📚</span>
                        <span>Study Loads</span>
                    </a>
                    <a href="manage_schedules.php" class="nav-item">
                        <span class="nav-icon">📅</span>
                        <span>Schedules</span>
                    </a>
                    <a href="grades.php" class="nav-item">
                        <span class="nav-icon">🎓</span>
                        <span>Grades</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <a href="announcements.php" class="nav-item">
                        <span class="nav-icon">📢</span>
                        <span>Announcements</span>
                    </a>
                    <a href="feedback.php" class="nav-item">
                        <span class="nav-icon">💬</span>
                        <span>Feedback</span>
                    </a>
                    <a href="reports.php" class="nav-item">
                        <span class="nav-icon">📈</span>
                        <span>Reports</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a href="settings.php" class="nav-item active">
                        <span class="nav-icon">⚙️</span>
                        <span>Settings</span>
                    </a>
                    <a href="../php/logout.php" class="nav-item">
                        <span class="nav-icon">🚪</span>
                        <span>Logout</span>
                    </a>
                </div>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="page-header">
                <div class="header-title">
                    <h1>Account Settings</h1>
                    <p class="page-subtitle">Manage your profile and preferences</p>
                </div>
            </header>
            
            <!-- Profile Settings -->
            <div class="content-card" style="margin-bottom: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Profile Information</h2>
                    <button class="btn btn-primary" onclick="saveProfile()">💾 Save Changes</button>
                </div>
                <form id="profileForm" onsubmit="saveProfile(event)">
                    <div class="setting-section">
                        <label class="setting-label">Full Name</label>
                        <input type="text" class="setting-input" id="fullName" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                        
                        <label class="setting-label">Email</label>
                        <input type="email" class="setting-input" id="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                        
                        <label class="setting-label">Username</label>
                        <input type="text" class="setting-input" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" disabled style="background: #f5f5f5;">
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
            
            <!-- System Preferences -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">System Information</h2>
                </div>
                <div class="setting-section">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <strong>Role:</strong> Registrar
                        </div>
                        <div>
                            <strong>User ID:</strong> <?php echo $user['id']; ?>
                        </div>
                        <div>
                            <strong>Account Created:</strong> <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                        </div>
                        <div>
                            <strong>Last Login:</strong> <?php echo date('M d, Y h:i A'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        async function saveProfile(e) {
            if (e) e.preventDefault();
            
            const data = {
                full_name: document.getElementById('fullName').value,
                email: document.getElementById('email').value
            };
            
            const response = await fetch('../php/api/registrar/update_profile.php', {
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
            
            const response = await fetch('../php/api/registrar/change_password.php', {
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
