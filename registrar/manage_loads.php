<?php require_once '../php/config.php'; requireRole('registrar'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Study Loads - School Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo"><div class="logo-icon">OL</div><div class="logo-text">Other Level's<span>Smart Schools</span></div></div>
            <nav class="sidebar-nav">
                <div class="nav-section"><div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="applications.php" class="nav-item"><span class="nav-icon">📋</span><span>Applications</span></a>
                    <a href="manage_loads.php" class="nav-item active"><span class="nav-icon">📚</span><span>Study Loads</span></a>
                    <a href="manage_schedules.php" class="nav-item"><span class="nav-icon">📅</span><span>Schedules</span></a>
                </div>
                <div class="nav-section"><a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a></div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title"><h1>Manage Study Loads</h1></div>
            </header>
            
            <div class="content-grid">
                <div class="content-card">
                    <div class="card-header"><h2 class="card-title">Select Student</h2></div>
                    <div style="padding:1rem;">
                        <div class="form-group">
                            <label class="form-label">Search Student</label>
                            <input type="text" id="studentSearch" class="form-input" placeholder="Search by name or ID..." oninput="searchStudents()">
                        </div>
                        <div id="studentsList" style="max-height:400px;overflow-y:auto;"></div>
                    </div>
                </div>
                
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Student Load</h2>
                        <span id="studentName" style="font-size:0.875rem;color:var(--text-secondary);">No student selected</span>
                    </div>
                    <div id="currentLoad" style="padding:1rem;"></div>
                </div>
            </div>
            
            <div class="content-card" style="margin-top:2rem;" id="addSubjectsCard" style="display:none;">
                <div class="card-header"><h2 class="card-title">Add Subjects</h2></div>
                <div style="padding:1rem;">
                    <div class="form-group">
                        <label class="form-label">Available Subjects</label>
                        <select id="subjectSelect" class="form-select">
                            <option value="">Select subject...</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" onclick="addSubject()">Add Subject</button>
                    <button class="btn btn-secondary" onclick="finalizeLoad()">Finalize Load</button>
                </div>
            </div>
        </main>
    </div>

    <script>
        let selectedStudentId = null;
        let students = [];
        let subjects = [];
        let currentLoad = [];
        
        async function loadData() {
            const [studentsResp, subjectsResp] = await Promise.all([
                fetch('../php/api/registrar/get_students.php'),
                fetch('../php/api/registrar/get_subjects.php')
            ]);
            students = (await studentsResp.json()).students || [];
            subjects = (await subjectsResp.json()).subjects || [];
            displayStudents(students);
            populateSubjects();
        }
        
        function searchStudents() {
            const query = document.getElementById('studentSearch').value.toLowerCase();
            const filtered = students.filter(s => 
                s.name.toLowerCase().includes(query) || 
                s.student_id.toLowerCase().includes(query)
            );
            displayStudents(filtered);
        }
        
        function displayStudents(list) {
            const html = list.map(s => `
                <div style="padding:1rem;margin-bottom:0.5rem;background:var(--background-main);border-radius:var(--radius-md);cursor:pointer;" 
                     onclick="selectStudent(${s.id})">
                    <div style="font-weight:700;">${s.name}</div>
                    <div style="font-size:0.875rem;color:var(--text-secondary);">${s.student_id} - ${s.course} ${s.year_level}</div>
                </div>
            `).join('');
            document.getElementById('studentsList').innerHTML = html || '<p style="padding:2rem;text-align:center;">No students found</p>';
        }
        
        async function selectStudent(id) {
            selectedStudentId = id;
            const student = students.find(s => s.id === id);
            document.getElementById('studentName').textContent = student.name;
            document.getElementById('addSubjectsCard').style.display = 'block';
            
            const response = await fetch(`../php/api/registrar/get_student_load.php?student_id=${id}`);
            const data = await response.json();
            currentLoad = data.load || [];
            displayCurrentLoad();
        }
        
        function displayCurrentLoad() {
            const html = currentLoad.length ? currentLoad.map(s => `
                <div style="padding:1rem;margin-bottom:0.5rem;background:var(--background-main);border-radius:var(--radius-md);display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <div style="font-weight:700;">${s.subject_code} - ${s.subject_name}</div>
                        <div style="font-size:0.875rem;color:var(--text-secondary);">Units: ${s.units}</div>
                    </div>
                    <button class="btn btn-secondary" style="padding:0.5rem 1rem;font-size:0.75rem;" onclick="removeSubject(${s.subject_id})">Remove</button>
                </div>
            `).join('') : '<p style="padding:2rem;text-align:center;">No subjects added</p>';
            document.getElementById('currentLoad').innerHTML = html;
        }
        
        function populateSubjects() {
            const html = subjects.map(s => `<option value="${s.id}">${s.subject_code} - ${s.subject_name} (${s.units} units)</option>`).join('');
            document.getElementById('subjectSelect').innerHTML = '<option value="">Select subject...</option>' + html;
        }
        
        async function addSubject() {
            const subjectId = document.getElementById('subjectSelect').value;
            if (!subjectId || !selectedStudentId) return alert('Please select a subject');
            
            const response = await fetch('../php/api/registrar/add_subject_to_load.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({student_id: selectedStudentId, subject_id: parseInt(subjectId)})
            });
            const data = await response.json();
            if (data.success) {
                selectStudent(selectedStudentId);
                alert('Subject added!');
            } else alert('Error: ' + data.message);
        }
        
        async function removeSubject(subjectId) {
            if (!confirm('Remove this subject?')) return;
            const response = await fetch('../php/api/registrar/remove_subject_from_load.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({student_id: selectedStudentId, subject_id: subjectId})
            });
            const data = await response.json();
            if (data.success) selectStudent(selectedStudentId);
        }
        
        async function finalizeLoad() {
            if (!confirm('Finalize this study load? Student will be able to view it.')) return;
            const response = await fetch('../php/api/registrar/finalize_load.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({student_id: selectedStudentId})
            });
            const data = await response.json();
            alert(data.success ? 'Study load finalized!' : 'Error: ' + data.message);
        }
        
        loadData();
    </script>
</body>
</html>
