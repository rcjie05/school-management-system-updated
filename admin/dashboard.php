<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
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
                    <a href="dashboard.php" class="nav-item active">
                        <span class="nav-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="users.php" class="nav-item">
                        <span class="nav-icon">👥</span>
                        <span>User Management</span>
                    </a>
                    <a href="buildings.php" class="nav-item">
                        <span class="nav-icon">🏢</span>
                        <span>Buildings & Rooms</span>
                    </a>
                    <a href="departments.php" class="nav-item">
                        <span class="nav-icon">🏛️</span>
                        <span>Departments</span>
                    </a>
                    <a href="faculty.php" class="nav-item">
                        <span class="nav-icon">👨‍🏫</span>
                        <span>Faculty Directory</span>
                    </a>
                    <a href="grades.php" class="nav-item">
                        <span class="nav-icon">📝</span>
                        <span>Grades</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="announcements.php" class="nav-item">
                        <span class="nav-icon">📢</span>
                        <span>Announcements</span>
                    </a>
                    <a href="audit_logs.php" class="nav-item">
                        <span class="nav-icon">📋</span>
                        <span>Audit Logs</span>
                    </a>
                    <a href="settings.php" class="nav-item">
                        <span class="nav-icon">⚙️</span>
                        <span>System Settings</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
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
                    <h1>System Administration</h1>
                </div>
                <div class="header-actions">
                    <div class="school-year-badge">
                        <span>⚙️</span>
                        <span>Admin Panel</span>
                    </div>
                    <div class="user-profile">
                        <div class="user-avatar">A</div>
                        <div class="user-info">
                            <div class="user-name">Administrator</div>
                            <div class="user-role">Admin</div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon">👥</div>
                    </div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value" id="totalUsers">0</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon">🎓</div>
                    </div>
                    <div class="stat-label">Students</div>
                    <div class="stat-value" id="totalStudents">0</div>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-header">
                        <div class="stat-icon">👨‍🏫</div>
                    </div>
                    <div class="stat-label">Teachers</div>
                    <div class="stat-value" id="totalTeachers">0</div>
                </div>
                
                <div class="stat-card pink">
                    <div class="stat-header">
                        <div class="stat-icon">🏢</div>
                    </div>
                    <div class="stat-label">Buildings</div>
                    <div class="stat-value" id="totalBuildings">0</div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; padding: 1rem;">
                    <a href="users.php" class="btn btn-primary" style="justify-content: center; padding: 1.5rem; text-decoration: none;">
                        ➕ Add New User
                    </a>
                    <a href="buildings.php" class="btn btn-primary" style="justify-content: center; padding: 1.5rem; text-decoration: none;">
                        🏢 Add Building
                    </a>
                    <a href="announcements.php" class="btn btn-primary" style="justify-content: center; padding: 1.5rem; text-decoration: none;">
                        📢 Post Announcement
                    </a>
                    <a href="settings.php" class="btn btn-primary" style="justify-content: center; padding: 1.5rem; text-decoration: none;">
                        ⚙️ System Settings
                    </a>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="content-grid" style="margin-top: 2rem;">
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Recent System Activity</h2>
                        <a href="audit_logs.php" class="view-all-btn">View All</a>
                    </div>
                    <div id="recentActivity">
                        <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                            Loading activity...
                        </p>
                    </div>
                </div>
                
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">System Health</h2>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 1rem; padding: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span>Database Status</span>
                            <span class="status-badge status-approved">Online</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span>Server Status</span>
                            <span class="status-badge status-approved">Healthy</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span>Last Backup</span>
                            <span style="font-size: 0.875rem; color: var(--text-secondary);">Today, 2:00 AM</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        async function loadDashboardData() {
            try {
                const response = await fetch('../php/api/admin/get_dashboard_data.php');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('totalUsers').textContent = data.stats.total_users;
                    document.getElementById('totalStudents').textContent = data.stats.total_students;
                    document.getElementById('totalTeachers').textContent = data.stats.total_teachers;
                    document.getElementById('totalBuildings').textContent = data.stats.total_buildings;
                    
                    loadRecentActivity(data.recent_activity);
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }
        
        function loadRecentActivity(activities) {
            const container = document.getElementById('recentActivity');
            
            if (!activities || activities.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No recent activity</p>';
                return;
            }
            
            let html = '<div style="display: flex; flex-direction: column; gap: 1rem;">';
            activities.forEach(activity => {
                html += `
                    <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md);">
                        <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 0.25rem;">${activity.action}</div>
                        <div style="font-size: 0.875rem; color: var(--text-secondary);">${activity.user_name}</div>
                        <div style="font-size: 0.75rem; color: var(--text-light);">${activity.date}</div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        }
        
        loadDashboardData();
    </script>
</body>
</html>
