<?php
require_once '../php/config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Directory - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo"><div class="logo-icon">OL</div><div class="logo-text">Other Level's<span>Smart Schools</span></div></div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="users.php" class="nav-item"><span class="nav-icon">👥</span><span>User Management</span></a>
                    <a href="buildings.php" class="nav-item"><span class="nav-icon">🏢</span><span>Buildings & Rooms</span></a>
                    <a href="departments.php" class="nav-item"><span class="nav-icon">🏛️</span><span>Departments</span></a>
                    <a href="faculty.php" class="nav-item active"><span class="nav-icon">👨‍🏫</span><span>Faculty Directory</span></a>
                    <a href="grades.php" class="nav-item"><span class="nav-icon">📝</span><span>Grades</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="announcements.php" class="nav-item"><span class="nav-icon">📢</span><span>Announcements</span></a>
                    <a href="audit_logs.php" class="nav-item"><span class="nav-icon">📋</span><span>Audit Logs</span></a>
                    <a href="settings.php" class="nav-item"><span class="nav-icon">⚙️</span><span>System Settings</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a>
                </div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title">
                    <h1>Faculty Directory</h1>
                    <p class="page-subtitle">Teachers and registrar information</p>
                </div>
                <div class="header-actions">
                    <select id="deptFilter" onchange="loadFaculty()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Departments</option>
                    </select>
                </div>
            </header>
            
            <div class="content-card">
                <div id="facultyTable">Loading...</div>
            </div>
        </main>
    </div>

    <script>
        let allDepartments = [];

        async function loadFaculty() {
            const dept = document.getElementById('deptFilter').value;
            const params = dept ? `?department=${encodeURIComponent(dept)}` : '';
            
            const response = await fetch(`../php/api/admin/get_faculty.php${params}`);
            const data = await response.json();
            
            if (data.success) {
                // Update department filter if needed
                if (allDepartments.length === 0 && data.departments.length > 0) {
                    allDepartments = data.departments;
                    const deptFilter = document.getElementById('deptFilter');
                    data.departments.forEach(d => {
                        const option = document.createElement('option');
                        option.value = d;
                        option.textContent = d;
                        deptFilter.appendChild(option);
                    });
                }
                
                let html = '<table class="data-table"><thead><tr><th>Name</th><th>Department</th><th>Email</th><th>Office Location</th><th>Office Hours</th><th>Status</th></tr></thead><tbody>';
                data.faculty.forEach(f => {
                    html += `<tr>
                        <td>${f.name}</td>
                        <td>${f.department || 'N/A'}</td>
                        <td>${f.email}</td>
                        <td>${f.office_location || 'N/A'}</td>
                        <td>${f.office_hours || 'N/A'}</td>
                        <td><span class="status-badge status-${f.status}">${f.status}</span></td>
                    </tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('facultyTable').innerHTML = data.faculty.length > 0 ? html : '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No faculty members found</p>';
            }
        }

        loadFaculty();
    </script>
</body>
</html>
