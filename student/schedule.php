<?php
require_once '../php/config.php';
requireRole('student');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <div class="logo-icon">OL</div>
                <div class="logo-text">Other Level's<span>Smart Schools</span></div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="schedule.php" class="nav-item active"><span class="nav-icon">📅</span><span>My Schedule</span></a>
                    <a href="subjects.php" class="nav-item"><span class="nav-icon">📚</span><span>Study Load</span></a>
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
                    <a href="profile.php" class="nav-item"><span class="nav-icon">⚙️</span><span>Settings</span></a>
                    <a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a>
                </div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title"><h1>My Class Schedule</h1></div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="printSchedule()">🖨️ Print Schedule</button>
                    <div class="school-year-badge"><span>📚</span><span>SY 2024-2025</span></div>
                </div>
            </header>
            
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Weekly Schedule</h2>
                    <select id="semesterFilter" class="form-select" style="width: 200px;">
                        <option>First Semester</option>
                        <option>Second Semester</option>
                    </select>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table" id="scheduleTable">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody id="scheduleBody">
                            <tr><td colspan="7" style="text-align: center; padding: 3rem;">Loading schedule...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="content-card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Class List</h2>
                </div>
                <div id="classList"></div>
            </div>
        </main>
    </div>

    <script>
        async function loadSchedule() {
            try {
                const response = await fetch('../php/api/student/get_schedule.php');
                const data = await response.json();
                
                if (data.success) {
                    renderScheduleGrid(data.schedule);
                    renderClassList(data.classes);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function renderScheduleGrid(schedule) {
            const timeSlots = ['7:00 AM', '8:00 AM', '9:00 AM', '10:00 AM', '11:00 AM', '12:00 PM', 
                              '1:00 PM', '2:00 PM', '3:00 PM', '4:00 PM', '5:00 PM', '6:00 PM'];
            const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            
            let html = '';
            timeSlots.forEach(time => {
                html += `<tr><td style="font-weight: 600;">${time}</td>`;
                days.forEach(day => {
                    const classData = schedule.find(s => s.day === day && s.time === time);
                    if (classData) {
                        html += `<td style="background: linear-gradient(135deg, rgba(91, 78, 155, 0.1), rgba(91, 78, 155, 0.2)); padding: 1rem;">
                            <div style="font-weight: 700; font-size: 0.875rem;">${classData.subject}</div>
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">${classData.room}</div>
                            <div style="font-size: 0.75rem; color: var(--text-secondary);">${classData.teacher}</div>
                        </td>`;
                    } else {
                        html += '<td></td>';
                    }
                });
                html += '</tr>';
            });
            
            document.getElementById('scheduleBody').innerHTML = html;
        }
        
        function renderClassList(classes) {
            let html = '<div style="display: grid; gap: 1rem; padding: 1rem;">';
            classes.forEach(cls => {
                html += `
                    <div style="padding: 1.5rem; background: var(--background-main); border-radius: var(--radius-md); border-left: 4px solid var(--primary-purple);">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 0.5rem;">${cls.subject_name}</h3>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                    <strong>Code:</strong> ${cls.subject_code} | <strong>Units:</strong> ${cls.units}
                                </p>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.25rem;">
                                    <strong>Teacher:</strong> ${cls.teacher_name}
                                </p>
                                <p style="font-size: 0.875rem; color: var(--text-secondary);">
                                    <strong>Schedule:</strong> ${cls.schedule}
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <div style="background: var(--secondary-pink); color: white; padding: 0.5rem 1rem; border-radius: var(--radius-md); font-weight: 600; margin-bottom: 0.5rem;">
                                    ${cls.section}
                                </div>
                                <button class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.75rem;" onclick="viewRoom('${cls.room}')">
                                    📍 View Room
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            document.getElementById('classList').innerHTML = html;
        }
        
        function viewRoom(room) {
            window.location.href = 'map.php?room=' + encodeURIComponent(room);
        }
        
        function printSchedule() {
            window.print();
        }
        
        loadSchedule();
    </script>
</body>
</html>
