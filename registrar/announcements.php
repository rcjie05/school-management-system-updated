<?php
require_once '../php/config.php';
requireRole('registrar');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - Registrar Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; padding: 2rem; border-radius: var(--radius-lg); max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: var(--radius-md); }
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
                    <a href="announcements.php" class="nav-item active">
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
                    <a href="settings.php" class="nav-item">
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
                    <h1>Announcements</h1>
                    <p class="page-subtitle">Post and manage announcements</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="openAddModal()">📢 Post Announcement</button>
                </div>
            </header>
            
            <div class="content-card">
                <div class="card-header" style="display: flex; gap: 1rem;">
                    <select id="targetFilter" onchange="loadAnnouncements()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Audiences</option>
                        <option value="all">Everyone</option>
                        <option value="students">Students Only</option>
                        <option value="teachers">Teachers Only</option>
                        <option value="registrar">Registrars Only</option>
                    </select>
                </div>
                <div id="announcementsTable">Loading...</div>
            </div>
        </main>
    </div>

    <div id="announcementModal" class="modal">
        <div class="modal-content">
            <h2 id="modalTitle">Post Announcement</h2>
            <form id="announcementForm" onsubmit="saveAnnouncement(event)">
                <input type="hidden" id="announcementId">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" id="title" required>
                </div>
                <div class="form-group">
                    <label>Content *</label>
                    <textarea id="content" rows="6" required></textarea>
                </div>
                <div class="form-group">
                    <label>Target Audience *</label>
                    <select id="targetAudience" required>
                        <option value="all">Everyone</option>
                        <option value="students">Students Only</option>
                        <option value="teachers">Teachers Only</option>
                        <option value="registrar">Registrars Only</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Priority</label>
                    <select id="priority">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Post</button>
                    <button type="button" class="btn" onclick="closeModal()" style="flex: 1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        async function loadAnnouncements() {
            const target = document.getElementById('targetFilter').value;
            const params = target ? `?target=${target}` : '';
            
            const response = await fetch(`../php/api/registrar/get_announcements.php${params}`);
            const data = await response.json();
            
            if (data.success) {
                let html = '<div style="display: flex; flex-direction: column; gap: 1rem; padding: 1rem;">';
                data.announcements.forEach(a => {
                    const priorityColor = a.priority === 'high' ? 'var(--status-rejected)' : a.priority === 'medium' ? 'var(--status-pending)' : 'var(--text-secondary)';
                    html += `
                        <div style="padding: 1.5rem; background: var(--background-main); border-radius: var(--radius-md); border-left: 4px solid ${priorityColor};">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                                <div>
                                    <h3 style="margin: 0; font-size: 1.125rem;">${a.title}</h3>
                                    <div style="display: flex; gap: 1rem; margin-top: 0.5rem; font-size: 0.875rem; color: var(--text-secondary);">
                                        <span>👤 ${a.posted_by_name}</span>
                                        <span>📅 ${a.date}</span>
                                        <span class="status-badge">${a.target_audience}</span>
                                        <span style="color: ${priorityColor}; font-weight: 600;">${a.priority.toUpperCase()}</span>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn btn-sm" onclick='editAnnouncement(${JSON.stringify(a)})'>Edit</button>
                                    <button class="btn btn-sm" onclick="deleteAnnouncement(${a.id}, '${a.title}')" style="background: var(--status-rejected);">Delete</button>
                                </div>
                            </div>
                            <p style="margin: 0; color: var(--text-primary);">${a.content}</p>
                        </div>
                    `;
                });
                html += '</div>';
                document.getElementById('announcementsTable').innerHTML = data.announcements.length > 0 ? html : '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No announcements found</p>';
            }
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Post Announcement';
            document.getElementById('announcementForm').reset();
            document.getElementById('announcementId').value = '';
            document.getElementById('announcementModal').classList.add('active');
        }

        function editAnnouncement(announcement) {
            document.getElementById('modalTitle').textContent = 'Edit Announcement';
            document.getElementById('announcementId').value = announcement.id;
            document.getElementById('title').value = announcement.title;
            document.getElementById('content').value = announcement.content;
            document.getElementById('targetAudience').value = announcement.target_audience;
            document.getElementById('priority').value = announcement.priority;
            document.getElementById('announcementModal').classList.add('active');
        }

        function closeModal() { document.getElementById('announcementModal').classList.remove('active'); }

        async function saveAnnouncement(e) {
            e.preventDefault();
            const data = {
                announcement_id: document.getElementById('announcementId').value || null,
                title: document.getElementById('title').value,
                content: document.getElementById('content').value,
                target_audience: document.getElementById('targetAudience').value,
                priority: document.getElementById('priority').value
            };
            
            const response = await fetch('../php/api/registrar/save_announcement.php', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) { alert(result.message); closeModal(); loadAnnouncements(); } 
            else { alert('Error: ' + result.message); }
        }

        async function deleteAnnouncement(id, title) {
            if (!confirm(`Delete "${title}"?`)) return;
            const response = await fetch('../php/api/registrar/delete_announcement.php', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({announcement_id: id})
            });
            const result = await response.json();
            if (result.success) { alert(result.message); loadAnnouncements(); } 
            else { alert('Error: ' + result.message); }
        }

        loadAnnouncements();
    </script>
</body>
</html>
