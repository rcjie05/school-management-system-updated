<?php
require_once '../php/config.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Load - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="logo-icon">OL</div>
                <div class="logo-text">Other Level's<span>Smart Schools</span></div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="schedule.php" class="nav-item"><span class="nav-icon">📅</span><span>My Schedule</span></a>
                    <a href="subjects.php" class="nav-item active"><span class="nav-icon">📚</span><span>Study Load</span></a>
                    <a href="grades.php" class="nav-item"><span class="nav-icon">🎓</span><span>Grades</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Resources</div>
                    <a href="map.php" class="nav-item"><span class="nav-icon">🗺️</span><span>Campus Map</span></a>
                    <a href="faculty.php" class="nav-item"><span class="nav-icon">👥</span><span>Faculty Directory</span></a>
                    <a href="announcements.php" class="nav-item"><span class="nav-icon">📢</span><span>Announcements</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a>
                </div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title"><h1>My Study Load</h1></div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="downloadCOR()">📄 Download COR</button>
                </div>
            </header>
            
            <div class="stats-grid">
                <div class="stat-card purple">
                    <div class="stat-icon">📚</div>
                    <div class="stat-label">Total Subjects</div>
                    <div class="stat-value" id="totalSubjects">0</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon">⚖️</div>
                    <div class="stat-label">Total Units</div>
                    <div class="stat-value" id="totalUnits">0</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-icon">📊</div>
                    <div class="stat-label">Status</div>
                    <div class="stat-value" id="loadStatus" style="font-size: 1.25rem;">Pending</div>
                </div>
            </div>
            
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Enrolled Subjects</h2>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Units</th>
                                <th>Section</th>
                                <th>Teacher</th>
                                <th>Schedule</th>
                                <th>Room</th>
                            </tr>
                        </thead>
                        <tbody id="subjectsTable">
                            <tr><td colspan="7" style="text-align: center; padding: 2rem;">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        async function loadStudyLoad() {
            try {
                const response = await fetch('../php/api/student/get_study_load.php');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('totalSubjects').textContent = data.stats.total_subjects;
                    document.getElementById('totalUnits').textContent = data.stats.total_units;
                    document.getElementById('loadStatus').textContent = data.stats.status;
                    
                    let html = '';
                    if (data.subjects.length === 0) {
                        html = '<tr><td colspan="7" style="text-align: center; padding: 2rem;">No subjects assigned yet</td></tr>';
                    } else {
                        data.subjects.forEach(subj => {
                            html += `<tr>
                                <td><strong>${subj.subject_code}</strong></td>
                                <td>${subj.subject_name}</td>
                                <td>${subj.units}</td>
                                <td>${subj.section || 'TBA'}</td>
                                <td>${subj.teacher || 'TBA'}</td>
                                <td>${subj.schedule || 'TBA'}</td>
                                <td>${subj.room || 'TBA'}</td>
                            </tr>`;
                        });
                    }
                    document.getElementById('subjectsTable').innerHTML = html;
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function downloadCOR() {
            window.location.href = '../php/api/student/download_cor.php';
        }
        
        loadStudyLoad();
    </script>
</body>
</html>
