<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Classes - Teacher Dashboard</title>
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
                    <a href="schedule.php" class="nav-item">
                        <span class="nav-icon">📅</span>
                        <span>My Schedule</span>
                    </a>
                    <a href="classes.php" class="nav-item active">
                        <span class="nav-icon">📚</span>
                        <span>My Classes</span>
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
                    <h1>My Classes</h1>
                    <p class="page-subtitle">Manage your classes and view student rosters</p>
                </div>
                <div class="header-actions">
                    <div class="school-year-badge">
                        <span>📚</span>
                        <span>School Year 2024 - 2025</span>
                    </div>
                </div>
            </header>
            
            <!-- Classes List -->
            <div id="classesList">
                <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                    Loading classes...
                </p>
            </div>
        </main>
    </div>

    <script>
        async function loadClasses() {
            try {
                const response = await fetch('../php/api/teacher/get_classes.php');
                const data = await response.json();
                
                if (data.success) {
                    const classesDiv = document.getElementById('classesList');
                    
                    if (data.classes.length > 0) {
                        let html = '<div style="display: grid; gap: 2rem;">';
                        
                        data.classes.forEach(cls => {
                            html += `
                                <div class="content-card">
                                    <div class="card-header">
                                        <div>
                                            <h2 class="card-title">${cls.subject_code} - ${cls.subject_name}</h2>
                                            <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                                Section ${cls.section} • ${cls.units} units • ${cls.student_count} students
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md); margin-bottom: 1rem;">
                                        <div style="display: grid; gap: 0.5rem;">
                                            <div style="display: flex; gap: 1rem;">
                                                <span style="font-weight: 600;">📅 Schedule:</span>
                                                <span>${cls.schedule}</span>
                                            </div>
                                            <div style="display: flex; gap: 1rem;">
                                                <span style="font-weight: 600;">📍 Room:</span>
                                                <span>${cls.rooms}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div style="overflow-x: auto;">
                                        <table class="data-table">
                                            <thead>
                                                <tr>
                                                    <th>Student ID</th>
                                                    <th>Name</th>
                                                    <th>Course</th>
                                                    <th>Year Level</th>
                                                    <th>Midterm Grade</th>
                                                    <th>Final Grade</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                            `;
                            
                            if (cls.students.length > 0) {
                                cls.students.forEach(student => {
                                    html += `
                                        <tr>
                                            <td>${student.student_id}</td>
                                            <td>${student.name}</td>
                                            <td>${student.course}</td>
                                            <td>${student.year_level}</td>
                                            <td>${student.midterm_grade || '—'}</td>
                                            <td>${student.final_grade || '—'}</td>
                                        </tr>
                                    `;
                                });
                            } else {
                                html += '<tr><td colspan="6" style="text-align: center; color: var(--text-secondary);">No students enrolled</td></tr>';
                            }
                            
                            html += `
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            `;
                        });
                        
                        html += '</div>';
                        classesDiv.innerHTML = html;
                    } else {
                        classesDiv.innerHTML = '<div class="content-card"><p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No classes assigned</p></div>';
                    }
                } else {
                    console.error('Failed to load classes:', data.message);
                }
            } catch (error) {
                console.error('Error loading classes:', error);
            }
        }
        
        loadClasses();
    </script>
</body>
</html>
