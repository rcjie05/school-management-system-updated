<?php require_once '../php/config.php'; requireRole('registrar'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Applications - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo"><div class="logo-icon">OL</div><div class="logo-text">Other Level's<span>Smart Schools</span></div></div>
            <nav class="sidebar-nav">
                <div class="nav-section"><div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="applications.php" class="nav-item active"><span class="nav-icon">📋</span><span>Applications</span></a>
                    <a href="manage_loads.php" class="nav-item"><span class="nav-icon">📚</span><span>Study Loads</span></a>
                    <a href="manage_schedules.php" class="nav-item"><span class="nav-icon">📅</span><span>Schedules</span></a>
                </div>
                <div class="nav-section"><a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a></div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title"><h1>Student Applications</h1></div>
                <div class="header-actions">
                    <select id="statusFilter" class="form-select" style="width: 180px;" onchange="filterApplications()">
                        <option value="all">All Applications</option>
                        <option value="pending" selected>Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </header>
            
            <div class="content-card">
                <div class="card-header"><h2 class="card-title">Applications List</h2></div>
                <div class="table-container">
                    <table class="data-table">
                        <thead><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Course</th><th>Year</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="applicationsTable"><tr><td colspan="7" style="text-align:center;padding:2rem;">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <div class="modal" id="reviewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Review Application</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>

    <script>
        let currentApplicationId = null;
        let allApplications = [];
        
        async function loadApplications() {
            const response = await fetch('../php/api/registrar/get_all_applications.php');
            const data = await response.json();
            if (data.success) {
                allApplications = data.applications;
                filterApplications();
            }
        }
        
        function filterApplications() {
            const filter = document.getElementById('statusFilter').value;
            const filtered = filter === 'all' ? allApplications : allApplications.filter(a => a.status === filter);
            
            let html = '';
            filtered.forEach(app => {
                const statusClass = app.status === 'pending' ? 'status-pending' : 
                                   app.status === 'approved' ? 'status-approved' : 'status-rejected';
                html += `<tr>
                    <td>${app.student_id}</td><td><strong>${app.name}</strong></td><td>${app.email}</td>
                    <td>${app.course}</td><td>${app.year_level}</td>
                    <td><span class="status-badge ${statusClass}">${app.status.toUpperCase()}</span></td>
                    <td>${app.status === 'pending' ? 
                        `<button class="btn btn-primary" style="padding:0.5rem 1rem;font-size:0.75rem;" onclick="reviewApplication(${app.id})">Review</button>` : 
                        '—'}</td>
                </tr>`;
            });
            document.getElementById('applicationsTable').innerHTML = html || '<tr><td colspan="7" style="text-align:center;padding:2rem;">No applications found</td></tr>';
        }
        
        async function reviewApplication(id) {
            currentApplicationId = id;
            const app = allApplications.find(a => a.id === id);
            document.getElementById('modalBody').innerHTML = `
                <div style="display:flex;flex-direction:column;gap:1.5rem;">
                    <div><h3>Student Information</h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem;">
                            <div><strong>Name:</strong> ${app.name}</div>
                            <div><strong>Student ID:</strong> ${app.student_id}</div>
                            <div><strong>Email:</strong> ${app.email}</div>
                            <div><strong>Course:</strong> ${app.course}</div>
                            <div><strong>Year Level:</strong> ${app.year_level}</div>
                        </div>
                    </div>
                    <div style="display:flex;gap:1rem;">
                        <button class="btn btn-primary" style="flex:1;" onclick="approveApplication()">✓ Approve</button>
                        <button class="btn btn-secondary" style="flex:1;" onclick="rejectApplication()">✗ Reject</button>
                    </div>
                </div>
            `;
            document.getElementById('reviewModal').classList.add('active');
        }
        
        async function approveApplication() {
            const response = await fetch('../php/api/registrar/approve_application.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({application_id: currentApplicationId})
            });
            const data = await response.json();
            alert(data.success ? 'Application approved!' : 'Error: ' + data.message);
            if (data.success) { closeModal(); loadApplications(); }
        }
        
        async function rejectApplication() {
            const reason = prompt('Enter rejection reason:');
            if (!reason) return;
            const response = await fetch('../php/api/registrar/reject_application.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({application_id: currentApplicationId, reason})
            });
            const data = await response.json();
            alert(data.success ? 'Application rejected' : 'Error: ' + data.message);
            if (data.success) { closeModal(); loadApplications(); }
        }
        
        function closeModal() {
            document.getElementById('reviewModal').classList.remove('active');
        }
        
        loadApplications();
    </script>
</body>
</html>
