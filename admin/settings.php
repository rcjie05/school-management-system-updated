<?php
require_once '../php/config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .setting-item { padding: 1.5rem; background: var(--background-main); border-radius: var(--radius-md); margin-bottom: 1rem; }
        .setting-label { font-weight: 600; margin-bottom: 0.5rem; }
        .setting-description { font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.75rem; }
        .setting-input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: var(--radius-md); }
    </style>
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
                    <a href="faculty.php" class="nav-item"><span class="nav-icon">👨‍🏫</span><span>Faculty Directory</span></a>
                    <a href="grades.php" class="nav-item"><span class="nav-icon">📝</span><span>Grades</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="announcements.php" class="nav-item"><span class="nav-icon">📢</span><span>Announcements</span></a>
                    <a href="audit_logs.php" class="nav-item"><span class="nav-icon">📋</span><span>Audit Logs</span></a>
                    <a href="settings.php" class="nav-item active"><span class="nav-icon">⚙️</span><span>System Settings</span></a>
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
                    <h1>System Settings</h1>
                    <p class="page-subtitle">Configure system-wide settings</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="saveSettings()">💾 Save Changes</button>
                </div>
            </header>
            
            <div class="content-card">
                <div id="settingsForm">Loading...</div>
            </div>
        </main>
    </div>

    <script>
        let currentSettings = {};

        async function loadSettings() {
            const response = await fetch('../php/api/admin/system_settings.php');
            const data = await response.json();
            
            if (data.success) {
                currentSettings = data.settings;
                displaySettings(data.settings);
            }
        }

        function displaySettings(settings) {
            const settingsMap = {
                'school_name': { label: 'School Name', type: 'text' },
                'current_semester': { 
                    label: 'Current Semester', 
                    type: 'select',
                    options: ['First Semester', 'Second Semester', 'Summer']
                },
                'current_school_year': { label: 'Current School Year', type: 'text' },
                'registration_open': { 
                    label: 'Student Registration', 
                    type: 'select',
                    options: [
                        { value: '1', label: 'Open' },
                        { value: '0', label: 'Closed' }
                    ]
                }
            };

            let html = '';
            for (const [key, config] of Object.entries(settingsMap)) {
                const setting = settings[key] || { value: '', description: '' };
                html += `
                    <div class="setting-item">
                        <div class="setting-label">${config.label}</div>
                        <div class="setting-description">${setting.description || ''}</div>
                `;
                
                if (config.type === 'select') {
                    html += `<select class="setting-input" data-key="${key}">`;
                    if (Array.isArray(config.options) && typeof config.options[0] === 'string') {
                        config.options.forEach(opt => {
                            html += `<option value="${opt}" ${setting.value === opt ? 'selected' : ''}>${opt}</option>`;
                        });
                    } else {
                        config.options.forEach(opt => {
                            html += `<option value="${opt.value}" ${setting.value == opt.value ? 'selected' : ''}>${opt.label}</option>`;
                        });
                    }
                    html += `</select>`;
                } else {
                    html += `<input type="${config.type}" class="setting-input" data-key="${key}" value="${setting.value}">`;
                }
                
                html += `</div>`;
            }

            document.getElementById('settingsForm').innerHTML = html;
        }

        async function saveSettings() {
            const inputs = document.querySelectorAll('.setting-input');
            const settings = {};
            
            inputs.forEach(input => {
                settings[input.dataset.key] = input.value;
            });

            const response = await fetch('../php/api/admin/system_settings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ settings })
            });

            const result = await response.json();
            if (result.success) {
                alert(result.message);
                loadSettings();
            } else {
                alert('Error: ' + result.message);
            }
        }

        loadSettings();
    </script>
</body>
</html>
