<?php require_once '../php/config.php'; requireRole('student'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo"><div class="logo-icon">OL</div><div class="logo-text">Other Level's<span>Smart Schools</span></div></div>
            <nav class="sidebar-nav">
                <div class="nav-section"><div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="schedule.php" class="nav-item"><span class="nav-icon">📅</span><span>My Schedule</span></a>
                    <a href="subjects.php" class="nav-item"><span class="nav-icon">📚</span><span>Study Load</span></a>
                    <a href="grades.php" class="nav-item active"><span class="nav-icon">🎓</span><span>Grades</span></a>
                </div>
                <div class="nav-section"><div class="nav-section-title">Resources</div>
                    <a href="map.php" class="nav-item"><span class="nav-icon">🗺️</span><span>Campus Map</span></a>
                    <a href="faculty.php" class="nav-item"><span class="nav-icon">👥</span><span>Faculty Directory</span></a>
                </div>
                <div class="nav-section"><a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a></div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title"><h1>My Grades</h1></div>
                <div class="header-actions"><button class="btn btn-primary" onclick="window.print()">🖨️ Print</button></div>
            </header>
            
            <div class="stats-grid">
                <div class="stat-card purple"><div class="stat-icon">📊</div><div class="stat-label">Current GPA</div><div class="stat-value" id="gpa">—</div></div>
                <div class="stat-card green"><div class="stat-icon">✅</div><div class="stat-label">Passed Subjects</div><div class="stat-value" id="passed">0</div></div>
                <div class="stat-card yellow"><div class="stat-icon">📚</div><div class="stat-label">Total Units Earned</div><div class="stat-value" id="units">0</div></div>
            </div>
            
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header"><h2 class="card-title">Academic Performance</h2>
                    <select id="semesterFilter" class="form-select" style="width: 200px;"><option>First Semester</option><option>Second Semester</option></select>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead><tr><th>Subject Code</th><th>Subject Name</th><th>Units</th><th>Midterm</th><th>Final</th><th>Remarks</th></tr></thead>
                        <tbody id="gradesTable"><tr><td colspan="6" style="text-align:center;padding:2rem;">Loading...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script>
        async function loadGrades() {
            const response = await fetch('../php/api/student/get_grades.php');
            const data = await response.json();
            if (data.success) {
                document.getElementById('gpa').textContent = data.stats.gpa || '—';
                document.getElementById('passed').textContent = data.stats.passed;
                document.getElementById('units').textContent = data.stats.units;
                let html = '';
                data.grades.forEach(g => {
                    const remark = g.final_grade >= 75 ? '<span class="status-badge status-approved">PASSED</span>' : 
                                   g.final_grade ? '<span class="status-badge status-rejected">FAILED</span>' : '—';
                    html += `<tr><td><strong>${g.subject_code}</strong></td><td>${g.subject_name}</td><td>${g.units}</td>
                             <td>${g.midterm || '—'}</td><td>${g.final || '—'}</td><td>${remark}</td></tr>`;
                });
                document.getElementById('gradesTable').innerHTML = html || '<tr><td colspan="6" style="text-align:center;padding:2rem;">No grades available</td></tr>';
            }
        }
        loadGrades();
    </script>
</body>
</html>
