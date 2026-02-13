<?php
require_once '../php/config.php';
requireRole('registrar');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades Management - Registrar Dashboard</title>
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
                    <a href="grades.php" class="nav-item active">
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
                    <h1>Grades Management</h1>
                    <p class="page-subtitle">View and monitor all student grades</p>
                </div>
            </header>
            
            <div class="content-card">
                <div class="card-header" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <select id="semesterFilter" onchange="loadGrades()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Semesters</option>
                        <option value="First Semester">First Semester</option>
                        <option value="Second Semester">Second Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                    <select id="yearFilter" onchange="loadGrades()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All School Years</option>
                        <option value="2024-2025">2024-2025</option>
                        <option value="2023-2024">2023-2024</option>
                        <option value="2022-2023">2022-2023</option>
                    </select>
                </div>
                <div id="gradesTable">Loading...</div>
            </div>
        </main>
    </div>

    <script>
        async function loadGrades() {
            const semester = document.getElementById('semesterFilter').value;
            const schoolYear = document.getElementById('yearFilter').value;
            
            const params = new URLSearchParams();
            if (semester) params.append('semester', semester);
            if (schoolYear) params.append('school_year', schoolYear);
            
            const response = await fetch(`../php/api/registrar/get_grades.php?${params}`);
            const data = await response.json();
            
            if (data.success) {
                let html = '<div style="overflow-x: auto;"><table class="data-table"><thead><tr><th>Student ID</th><th>Student Name</th><th>Course</th><th>Year</th><th>Subject</th><th>Units</th><th>Midterm</th><th>Final</th><th>Remarks</th><th>Semester</th><th>SY</th></tr></thead><tbody>';
                data.grades.forEach(g => {
                    const midterm = g.midterm_grade ? g.midterm_grade : '—';
                    const final = g.final_grade ? g.final_grade : '—';
                    const remarksColor = g.remarks === 'Passed' ? 'var(--status-approved)' : g.remarks === 'Failed' ? 'var(--status-rejected)' : 'var(--text-secondary)';
                    html += `<tr>
                        <td>${g.student_number}</td>
                        <td>${g.student_name}</td>
                        <td>${g.course}</td>
                        <td>${g.year_level}</td>
                        <td>${g.subject_code} - ${g.subject_name}</td>
                        <td>${g.units}</td>
                        <td>${midterm}</td>
                        <td>${final}</td>
                        <td><span style="color: ${remarksColor}; font-weight: 600;">${g.remarks || '—'}</span></td>
                        <td>${g.semester}</td>
                        <td>${g.school_year}</td>
                    </tr>`;
                });
                html += '</tbody></table></div>';
                document.getElementById('gradesTable').innerHTML = data.grades.length > 0 ? html : '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No grades found</p>';
            }
        }

        loadGrades();
    </script>
</body>
</html>
