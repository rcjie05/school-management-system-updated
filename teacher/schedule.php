<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - Teacher Dashboard</title>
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
                    <a href="schedule.php" class="nav-item active">
                        <span class="nav-icon">📅</span>
                        <span>My Schedule</span>
                    </a>
                    <a href="classes.php" class="nav-item">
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
                    <h1>My Schedule</h1>
                    <p class="page-subtitle">View your weekly class schedule</p>
                </div>
                <div class="header-actions">
                    <div class="school-year-badge">
                        <span>📚</span>
                        <span>School Year 2024 - 2025</span>
                    </div>
                </div>
            </header>
            
            <!-- Weekly Schedule -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Weekly Schedule</h2>
                </div>
                <div id="weeklySchedule">
                    <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                        Loading schedule...
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script>
        async function loadSchedule() {
            try {
                const response = await fetch('../php/api/teacher/get_schedule.php');
                const data = await response.json();
                
                if (data.success) {
                    const scheduleDiv = document.getElementById('weeklySchedule');
                    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    
                    let html = '<div style="display: grid; gap: 1.5rem;">';
                    
                    days.forEach(day => {
                        const classes = data.schedule[day];
                        html += `
                            <div>
                                <div style="font-weight: 700; font-size: 1.125rem; margin-bottom: 1rem; color: var(--primary-purple);">${day}</div>
                                <div style="display: grid; gap: 0.75rem;">
                        `;
                        
                        if (classes.length > 0) {
                            classes.forEach(cls => {
                                html += `
                                    <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md); border-left: 4px solid var(--primary-purple);">
                                        <div style="display: flex; justify-content: space-between; align-items: start;">
                                            <div style="flex: 1;">
                                                <div style="font-weight: 600; margin-bottom: 0.25rem;">${cls.subject_code} - ${cls.subject_name}</div>
                                                <div style="font-size: 0.875rem; color: var(--text-secondary);">Section ${cls.section} • ${cls.student_count} students • ${cls.units} units</div>
                                            </div>
                                            <div style="text-align: right;">
                                                <div style="font-weight: 600; color: var(--primary-purple); margin-bottom: 0.25rem;">${cls.time}</div>
                                                <div style="font-size: 0.875rem; color: var(--text-secondary);">${cls.room}</div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            html += '<div style="padding: 1rem; text-align: center; color: var(--text-secondary); font-style: italic;">No classes scheduled</div>';
                        }
                        
                        html += '</div></div>';
                    });
                    
                    html += '</div>';
                    scheduleDiv.innerHTML = html;
                } else {
                    console.error('Failed to load schedule:', data.message);
                }
            } catch (error) {
                console.error('Error loading schedule:', error);
            }
        }
        
        loadSchedule();
    </script>
</body>
</html>
