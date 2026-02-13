<?php
require_once '../php/config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs - Admin Dashboard</title>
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
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="audit_logs.php" class="nav-item active"><span class="nav-icon">📋</span><span>Audit Logs</span></a>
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
                    <h1>Audit Logs</h1>
                    <p class="page-subtitle">System activity and action history</p>
                </div>
                <div class="header-actions">
                    <select id="limitSelect" onchange="loadLogs()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="50">Last 50 entries</option>
                        <option value="100">Last 100 entries</option>
                        <option value="200">Last 200 entries</option>
                        <option value="500">Last 500 entries</option>
                    </select>
                </div>
            </header>
            
            <div class="content-card">
                <div id="logsTable">Loading...</div>
            </div>
        </main>
    </div>

    <script>
        async function loadLogs() {
            const limit = document.getElementById('limitSelect').value;
            const response = await fetch(`../php/api/admin/get_audit_logs.php?limit=${limit}`);
            const data = await response.json();
            
            if (data.success) {
                let html = '<table class="data-table"><thead><tr><th>Date/Time</th><th>User</th><th>Role</th><th>Action</th><th>Table</th><th>Record ID</th></tr></thead><tbody>';
                data.logs.forEach(log => {
                    html += `<tr>
                        <td style="font-size: 0.875rem;">${log.date}</td>
                        <td>${log.user_name}<br><small style="color: var(--text-secondary);">${log.user_email}</small></td>
                        <td><span class="status-badge">${log.user_role}</span></td>
                        <td>${log.action}</td>
                        <td>${log.table_name || 'N/A'}</td>
                        <td>${log.record_id || 'N/A'}</td>
                    </tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('logsTable').innerHTML = html;
            }
        }

        loadLogs();
    </script>
</body>
</html>
