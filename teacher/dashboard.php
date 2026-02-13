<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - School Management System</title>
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
                    <a href="dashboard.php" class="nav-item active">
                        <span class="nav-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="schedule.php" class="nav-item">
                        <span class="nav-icon">📅</span>
                        <span>My Schedule</span>
                    </a>
                    <a href="classes.php" class="nav-item">
                        <span class="nav-icon">📚</span>
                        <span>My Classes</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Resources</div>
                    <a href="map.php" class="nav-item">
                        <span class="nav-icon">🗺️</span>
                        <span>Campus Map</span>
                    </a>
                    <a href="announcements.php" class="nav-item">
                        <span class="nav-icon">📢</span>
                        <span>Announcements</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a href="profile.php" class="nav-item">
                        <span class="nav-icon">⚙️</span>
                        <span>Profile</span>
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
                    <h1>Teacher Dashboard</h1>
                </div>
                <div class="header-actions">
                    <div class="school-year-badge">
                        <span>📚</span>
                        <span>School Year 2024 - 2025</span>
                    </div>
                    <div class="user-profile">
                        <div class="user-avatar">T</div>
                        <div class="user-info">
                            <div class="user-name" id="userName">Teacher Name</div>
                            <div class="user-role">Teacher</div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon">📚</div>
                    </div>
                    <div class="stat-label">Total Classes</div>
                    <div class="stat-value" id="totalClasses">0</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon">👥</div>
                    </div>
                    <div class="stat-label">Total Students</div>
                    <div class="stat-value" id="totalStudents">0</div>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-header">
                        <div class="stat-icon">⏰</div>
                    </div>
                    <div class="stat-label">Today's Classes</div>
                    <div class="stat-value" id="todayClasses">0</div>
                </div>
                
                <div class="stat-card pink">
                    <div class="stat-header">
                        <div class="stat-icon">🏢</div>
                    </div>
                    <div class="stat-label">Office</div>
                    <div class="stat-value" id="office" style="font-size: 1.25rem;">—</div>
                </div>
            </div>
            
            <!-- Today's Schedule -->
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Today's Schedule</h2>
                    <a href="schedule.php" class="view-all-btn">View Full Schedule</a>
                </div>
                <div id="todaySchedule">
                    <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                        Loading schedule...
                    </p>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="content-grid" style="margin-top: 2rem;">
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">My Classes</h2>
                        <a href="classes.php" class="view-all-btn">View All</a>
                    </div>
                    <div id="classesList">
                        <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                            Loading classes...
                        </p>
                    </div>
                </div>
                
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Announcements</h2>
                    </div>
                    <div id="announcements">
                        <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                            Loading announcements...
                        </p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        async function loadDashboardData() {
            try {
                const response = await fetch('../php/api/teacher/get_dashboard_data.php');
                const data = await response.json();
                
                if (data.success) {
                    // Update user info
                    document.getElementById('userName').textContent = data.user.name;
                    
                    // Update stats
                    document.getElementById('totalClasses').textContent = data.stats.total_classes;
                    document.getElementById('totalStudents').textContent = data.stats.total_students;
                    document.getElementById('todayClasses').textContent = data.stats.today_classes;
                    document.getElementById('office').textContent = data.stats.office;
                    
                    // Load today's schedule
                    const scheduleDiv = document.getElementById('todaySchedule');
                    if (data.today_schedule.length > 0) {
                        scheduleDiv.innerHTML = '<div style="display: flex; flex-direction: column; gap: 1rem;">' +
                            data.today_schedule.map(item => `
                                <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md); border-left: 4px solid var(--primary-purple);">
                                    <div style="display: flex; justify-content: space-between;">
                                        <div>
                                            <div style="font-weight: 700;">${item.subject_code} - ${item.subject_name}</div>
                                            <div style="font-size: 0.875rem; color: var(--text-secondary);">Section ${item.section} • ${item.student_count} students</div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-weight: 600; color: var(--primary-purple);">${item.time}</div>
                                            <div style="font-size: 0.875rem; color: var(--text-secondary);">${item.room}</div>
                                        </div>
                                    </div>
                                </div>
                            `).join('') +
                            '</div>';
                    } else {
                        scheduleDiv.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No classes scheduled for today</p>';
                    }
                    
                    // Load classes list
                    const classesDiv = document.getElementById('classesList');
                    if (data.classes.length > 0) {
                        classesDiv.innerHTML = '<div style="display: flex; flex-direction: column; gap: 0.75rem;">' +
                            data.classes.slice(0, 5).map(cls => `
                                <div style="padding: 0.75rem; background: var(--background-main); border-radius: var(--radius-sm);">
                                    <div style="font-weight: 600;">${cls.subject_code} - ${cls.subject_name}</div>
                                    <div style="font-size: 0.875rem; color: var(--text-secondary);">Section ${cls.section} • ${cls.student_count} students • ${cls.units} units</div>
                                </div>
                            `).join('') +
                            '</div>';
                    } else {
                        classesDiv.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No classes assigned</p>';
                    }
                    
                    // Load announcements
                    const announcementsDiv = document.getElementById('announcements');
                    if (data.announcements.length > 0) {
                        announcementsDiv.innerHTML = '<div style="display: flex; flex-direction: column; gap: 1rem;">' +
                            data.announcements.map(ann => `
                                <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md);">
                                    <div style="font-weight: 600; margin-bottom: 0.5rem;">${ann.title}</div>
                                    <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.5rem;">${ann.content}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-tertiary);">${ann.date}</div>
                                </div>
                            `).join('') +
                            '</div>';
                    } else {
                        announcementsDiv.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No announcements</p>';
                    }
                } else {
                    console.error('Failed to load dashboard data:', data.message);
                }
            } catch (error) {
                console.error('Error loading dashboard:', error);
            }
        }
        
        loadDashboardData();
    </script>
</body>
</html>
