<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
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
                    <a href="subjects.php" class="nav-item">
                        <span class="nav-icon">📚</span>
                        <span>Study Load</span>
                    </a>
                    <a href="grades.php" class="nav-item">
                        <span class="nav-icon">🎓</span>
                        <span>Grades</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Resources</div>
                    <a href="map.php" class="nav-item">
                        <span class="nav-icon">🗺️</span>
                        <span>Campus Map</span>
                    </a>
                    <a href="faculty.php" class="nav-item">
                        <span class="nav-icon">👥</span>
                        <span>Faculty Directory</span>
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
            <!-- Header -->
            <header class="page-header">
                <div class="header-title">
                    <h1>Welcome to Other Level's Smart Schools</h1>
                </div>
                <div class="header-actions">
                    <div class="school-year-badge">
                        <span>📚</span>
                        <span>School Year 2024 - 2025</span>
                    </div>
                    <div class="user-profile">
                        <div class="user-avatar" id="userAvatar">S</div>
                        <div class="user-info">
                            <div class="user-name" id="userName">Student Name</div>
                            <div class="user-role">Student</div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card purple">
                    <div class="stat-header">
                        <div class="stat-icon">🏫</div>
                    </div>
                    <div class="stat-label">Enrollment Status</div>
                    <div class="stat-value" id="enrollmentStatus">Pending</div>
                </div>
                
                <div class="stat-card pink">
                    <div class="stat-header">
                        <div class="stat-icon">📚</div>
                    </div>
                    <div class="stat-label">Enrolled Subjects</div>
                    <div class="stat-value" id="enrolledSubjects">0</div>
                </div>
                
                <div class="stat-card yellow">
                    <div class="stat-header">
                        <div class="stat-icon">⏰</div>
                    </div>
                    <div class="stat-label">Total Units</div>
                    <div class="stat-value" id="totalUnits">0</div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-header">
                        <div class="stat-icon">📊</div>
                    </div>
                    <div class="stat-label">Current GPA</div>
                    <div class="stat-value" id="currentGPA">—</div>
                </div>
            </div>
            
            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Today's Schedule -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Today's Schedule</h2>
                        <a href="schedule.php" class="view-all-btn">View All</a>
                    </div>
                    <div id="todaySchedule">
                        <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                            No classes scheduled for today
                        </p>
                    </div>
                </div>
                
                <!-- Recent Announcements -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Announcements</h2>
                        <a href="announcements.php" class="view-all-btn">View All</a>
                    </div>
                    <div id="announcements">
                        <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                            Loading announcements...
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Calendar & Activities -->
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Academic Calendar</h2>
                </div>
                <div class="calendar-container">
                    <div class="calendar-header">
                        <button class="btn btn-secondary" onclick="changeMonth(-1)">← Previous</button>
                        <h3 id="currentMonth">February 2025</h3>
                        <button class="btn btn-secondary" onclick="changeMonth(1)">Next →</button>
                    </div>
                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Fetch user data
        async function loadUserData() {
            try {
                const response = await fetch('../php/api/student/get_dashboard_data.php');
                const data = await response.json();
                
                if (data.success) {
                    // Update user info
                    document.getElementById('userName').textContent = data.user.name;
                    document.getElementById('userAvatar').textContent = data.user.name.charAt(0).toUpperCase();
                    
                    // Update stats
                    document.getElementById('enrollmentStatus').textContent = data.stats.enrollment_status;
                    document.getElementById('enrolledSubjects').textContent = data.stats.enrolled_subjects;
                    document.getElementById('totalUnits').textContent = data.stats.total_units;
                    document.getElementById('currentGPA').textContent = data.stats.gpa || '—';
                    
                    // Load schedule
                    loadTodaySchedule(data.schedule);
                    
                    // Load announcements
                    loadAnnouncements(data.announcements);
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }
        
        function loadTodaySchedule(schedule) {
            const container = document.getElementById('todaySchedule');
            
            if (!schedule || schedule.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No classes scheduled for today</p>';
                return;
            }
            
            let html = '<div style="display: flex; flex-direction: column; gap: 1rem;">';
            schedule.forEach(item => {
                html += `
                    <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md); border-left: 4px solid var(--primary-purple);">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                            <div>
                                <div style="font-weight: 700; color: var(--text-primary);">${item.subject_name}</div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary);">${item.teacher_name}</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 600; color: var(--primary-purple);">${item.time}</div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary);">${item.room}</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        }
        
        function loadAnnouncements(announcements) {
            const container = document.getElementById('announcements');
            
            if (!announcements || announcements.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem;">No announcements</p>';
                return;
            }
            
            let html = '<div style="display: flex; flex-direction: column; gap: 1rem;">';
            announcements.forEach(item => {
                html += `
                    <div style="padding: 1rem; background: var(--background-main); border-radius: var(--radius-md);">
                        <div style="font-weight: 700; color: var(--text-primary); margin-bottom: 0.25rem;">${item.title}</div>
                        <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.5rem;">${item.content}</div>
                        <div style="font-size: 0.75rem; color: var(--text-light);">${item.date}</div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        }
        
        // Calendar functionality
        let currentDate = new Date();
        
        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            
            document.getElementById('currentMonth').textContent = 
                currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
            
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            const calendarGrid = document.getElementById('calendarGrid');
            let html = '';
            
            // Day headers
            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            days.forEach(day => {
                html += `<div style="text-align: center; font-weight: 700; padding: 0.5rem; color: var(--text-secondary);">${day}</div>`;
            });
            
            // Empty cells before first day
            for (let i = 0; i < firstDay; i++) {
                html += '<div></div>';
            }
            
            // Days
            const today = new Date();
            for (let day = 1; day <= daysInMonth; day++) {
                const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();
                html += `<div class="calendar-day ${isToday ? 'active' : ''}">${day}</div>`;
            }
            
            calendarGrid.innerHTML = html;
        }
        
        function changeMonth(direction) {
            currentDate.setMonth(currentDate.getMonth() + direction);
            renderCalendar();
        }
        
        // Initialize
        loadUserData();
        renderCalendar();
    </script>
</body>
</html>
