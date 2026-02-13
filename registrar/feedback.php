<?php
require_once '../php/config.php';
requireRole('registrar');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Registrar Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; padding: 2rem; border-radius: var(--radius-lg); max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; }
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
                    <a href="feedback.php" class="nav-item active">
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
                    <h1>Student & Faculty Feedback</h1>
                    <p class="page-subtitle">Review feedback from students and teachers</p>
                </div>
            </header>
            
            <!-- Stats -->
            <div class="stats-grid" style="margin-bottom: 2rem;">
                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon">📬</div>
                    </div>
                    <div class="stat-label">Total Feedback</div>
                    <div class="stat-value" id="totalFeedback">0</div>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-header">
                        <div class="stat-icon">⏳</div>
                    </div>
                    <div class="stat-label">Pending Review</div>
                    <div class="stat-value" id="pendingFeedback">0</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon">✅</div>
                    </div>
                    <div class="stat-label">Resolved</div>
                    <div class="stat-value" id="resolvedFeedback">0</div>
                </div>
                
                <div class="stat-card pink">
                    <div class="stat-header">
                        <div class="stat-icon">⭐</div>
                    </div>
                    <div class="stat-label">Average Rating</div>
                    <div class="stat-value" id="avgRating">0.0</div>
                </div>
            </div>
            
            <div class="content-card">
                <div class="card-header" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <select id="statusFilter" onchange="loadFeedback()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="resolved">Resolved</option>
                    </select>
                    <select id="typeFilter" onchange="loadFeedback()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Types</option>
                        <option value="suggestion">Suggestion</option>
                        <option value="complaint">Complaint</option>
                        <option value="compliment">Compliment</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div id="feedbackTable">Loading...</div>
            </div>
        </main>
    </div>

    <!-- View Feedback Modal -->
    <div id="feedbackModal" class="modal">
        <div class="modal-content">
            <h2>Feedback Details</h2>
            <div id="feedbackDetails"></div>
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button class="btn btn-primary" onclick="markAsResolved()" id="resolveBtn" style="flex: 1;">Mark as Resolved</button>
                <button class="btn" onclick="closeModal()" style="flex: 1;">Close</button>
            </div>
        </div>
    </div>

    <script>
        let currentFeedbackId = null;

        async function loadFeedback() {
            const status = document.getElementById('statusFilter').value;
            const type = document.getElementById('typeFilter').value;
            
            const params = new URLSearchParams();
            if (status) params.append('status', status);
            if (type) params.append('type', type);
            
            const response = await fetch(`../php/api/registrar/get_feedback.php?${params}`);
            const data = await response.json();
            
            if (data.success) {
                // Update stats
                document.getElementById('totalFeedback').textContent = data.stats.total || 0;
                document.getElementById('pendingFeedback').textContent = data.stats.pending || 0;
                document.getElementById('resolvedFeedback').textContent = data.stats.resolved || 0;
                document.getElementById('avgRating').textContent = (data.stats.avg_rating || 0).toFixed(1);
                
                // Display feedback
                let html = '<div style="display: flex; flex-direction: column; gap: 1rem; padding: 1rem;">';
                data.feedback.forEach(f => {
                    const statusColor = f.status === 'resolved' ? 'var(--status-approved)' : 'var(--status-pending)';
                    const typeIcon = f.type === 'suggestion' ? '💡' : f.type === 'complaint' ? '⚠️' : f.type === 'compliment' ? '⭐' : '📝';
                    const stars = '⭐'.repeat(f.rating || 0);
                    
                    html += `
                        <div style="padding: 1.5rem; background: var(--background-main); border-radius: var(--radius-md); cursor: pointer;" onclick="viewFeedback(${f.id})">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                                <div style="flex: 1;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                        <span style="font-size: 1.25rem;">${typeIcon}</span>
                                        <h3 style="margin: 0; font-size: 1rem;">${f.subject}</h3>
                                    </div>
                                    <div style="display: flex; gap: 1rem; font-size: 0.875rem; color: var(--text-secondary);">
                                        <span>👤 ${f.submitted_by}</span>
                                        <span>📅 ${f.date}</span>
                                        ${f.rating ? `<span>${stars}</span>` : ''}
                                    </div>
                                </div>
                                <span class="status-badge" style="background: ${statusColor}; color: white; padding: 0.25rem 0.75rem; border-radius: var(--radius-md); font-size: 0.75rem;">${f.status.toUpperCase()}</span>
                            </div>
                            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">${f.message.substring(0, 150)}${f.message.length > 150 ? '...' : ''}</p>
                        </div>
                    `;
                });
                html += '</div>';
                document.getElementById('feedbackTable').innerHTML = data.feedback.length > 0 ? html : '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No feedback found</p>';
            }
        }

        async function viewFeedback(id) {
            currentFeedbackId = id;
            
            const response = await fetch(`../php/api/registrar/get_feedback_detail.php?id=${id}`);
            const data = await response.json();
            
            if (data.success) {
                const f = data.feedback;
                const typeIcon = f.type === 'suggestion' ? '💡' : f.type === 'complaint' ? '⚠️' : f.type === 'compliment' ? '⭐' : '📝';
                const stars = '⭐'.repeat(f.rating || 0);
                
                document.getElementById('feedbackDetails').innerHTML = `
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <span style="font-size: 1.5rem;">${typeIcon}</span>
                                <strong>Subject:</strong> ${f.subject}
                            </div>
                            ${f.rating ? `<div><strong>Rating:</strong> ${stars} (${f.rating}/5)</div>` : ''}
                            <div><strong>Type:</strong> ${f.type}</div>
                            <div><strong>Submitted by:</strong> ${f.submitted_by}</div>
                            <div><strong>Date:</strong> ${f.date}</div>
                            <div><strong>Status:</strong> <span class="status-badge">${f.status}</span></div>
                        </div>
                        <div>
                            <strong>Message:</strong>
                            <p style="margin-top: 0.5rem; padding: 1rem; background: var(--background-main); border-radius: var(--radius-md);">${f.message}</p>
                        </div>
                        ${f.response ? `
                        <div>
                            <strong>Response:</strong>
                            <p style="margin-top: 0.5rem; padding: 1rem; background: var(--background-main); border-radius: var(--radius-md);">${f.response}</p>
                        </div>
                        ` : ''}
                    </div>
                `;
                
                // Show/hide resolve button
                document.getElementById('resolveBtn').style.display = f.status === 'resolved' ? 'none' : 'block';
                document.getElementById('feedbackModal').classList.add('active');
            }
        }

        async function markAsResolved() {
            if (!currentFeedbackId) return;
            
            const response = await fetch('../php/api/registrar/resolve_feedback.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ feedback_id: currentFeedbackId })
            });
            
            const result = await response.json();
            if (result.success) {
                alert('Feedback marked as resolved');
                closeModal();
                loadFeedback();
            } else {
                alert('Error: ' + result.message);
            }
        }

        function closeModal() {
            document.getElementById('feedbackModal').classList.remove('active');
            currentFeedbackId = null;
        }

        loadFeedback();
    </script>
</body>
</html>
