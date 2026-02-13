<?php
require_once '../php/config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: var(--radius-lg);
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: var(--radius-md);
        }
    </style>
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
                    <a href="users.php" class="nav-item active"><span class="nav-icon">👥</span><span>User Management</span></a>
                    <a href="buildings.php" class="nav-item"><span class="nav-icon">🏢</span><span>Buildings & Rooms</span></a>
                    <a href="departments.php" class="nav-item"><span class="nav-icon">🏛️</span><span>Departments</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <a href="audit_logs.php" class="nav-item"><span class="nav-icon">📋</span><span>Audit Logs</span></a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <a href="../php/logout.php" class="nav-item"><span class="nav-icon">🚪</span><span>Logout</span></a>
                </div>
            </nav>
        </aside>
        
        <main class="main-content">
            <header class="page-header">
                <div class="header-title">
                    <h1>User Management</h1>
                    <p class="page-subtitle">Manage system users and accounts</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="openAddUserModal()">➕ Add New User</button>
                </div>
            </header>
            
            <div class="content-card">
                <div class="card-header" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <select id="roleFilter" onchange="loadUsers()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Roles</option>
                        <option value="student">Students</option>
                        <option value="teacher">Teachers</option>
                        <option value="registrar">Registrars</option>
                        <option value="admin">Admins</option>
                    </select>
                    <select id="statusFilter" onchange="loadUsers()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd;">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    <input type="text" id="searchInput" placeholder="Search users..." onkeyup="loadUsers()" style="padding: 0.5rem; border-radius: var(--radius-md); border: 1px solid #ddd; flex: 1; min-width: 200px;">
                </div>
                <div id="usersTable">Loading...</div>
            </div>
        </main>
    </div>

    <!-- Add/Edit User Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <h2 id="modalTitle">Add New User</h2>
            <form id="userForm" onsubmit="saveUser(event)">
                <input type="hidden" id="userId">
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" id="userName" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="userEmail" required>
                </div>
                <div class="form-group">
                    <label>Password * <small>(Leave empty to keep current password when editing)</small></label>
                    <input type="password" id="userPassword">
                </div>
                <div class="form-group">
                    <label>Role *</label>
                    <select id="userRole" required onchange="toggleRoleFields()">
                        <option value="">Select Role</option>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                        <option value="registrar">Registrar</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="userStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>
                <div id="studentFields" style="display: none;">
                    <div class="form-group">
                        <label>Student ID</label>
                        <input type="text" id="studentId">
                    </div>
                    <div class="form-group">
                        <label>Course</label>
                        <input type="text" id="course">
                    </div>
                    <div class="form-group">
                        <label>Year Level</label>
                        <input type="text" id="yearLevel">
                    </div>
                </div>
                <div id="teacherFields" style="display: none;">
                    <div class="form-group">
                        <label>Department</label>
                        <select id="department">
                            <option value="">Select Department</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Office Location</label>
                        <input type="text" id="officeLocation">
                    </div>
                    <div class="form-group">
                        <label>Office Hours</label>
                        <input type="text" id="officeHours">
                    </div>
                </div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Save</button>
                    <button type="button" class="btn" onclick="closeModal()" style="flex: 1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Suspension Modal -->
    <div id="suspensionModal" class="modal">
        <div class="modal-content">
            <h2>Suspend/Deactivate User</h2>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Suspending a user will prevent them from logging in and accessing any system features.</p>
            
            <form id="suspensionForm" onsubmit="confirmSuspension(event)">
                <input type="hidden" id="suspendUserId">
                <input type="hidden" id="suspendUserName">
                
                <div class="form-group">
                    <label>Suspension Type *</label>
                    <select id="suspensionType" onchange="toggleSuspensionDuration()" required>
                        <option value="temporary">Temporary (Time-limited)</option>
                        <option value="permanent">Permanent (Indefinite)</option>
                    </select>
                </div>
                
                <div class="form-group" id="suspensionDurationGroup">
                    <label>Suspend Until *</label>
                    <input type="datetime-local" id="suspensionEndDate" class="form-input">
                    <small style="color: var(--text-secondary); display: block; margin-top: 0.5rem;">
                        User will be automatically reactivated after this date
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Reason for Suspension *</label>
                    <textarea id="suspensionReason" rows="4" required placeholder="Enter the reason for deactivation (e.g., Policy violation, Non-payment, etc.)"></textarea>
                </div>
                
                <div style="background: #FFF3CD; border: 1px solid #FFC107; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                    <strong style="color: #856404;">⚠️ Warning:</strong>
                    <p style="color: #856404; margin: 0.5rem 0 0 0; font-size: 0.875rem;">
                        The user will be immediately logged out and unable to access any system features until reactivated.
                    </p>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; background: var(--status-rejected);">
                        Suspend User
                    </button>
                    <button type="button" class="btn" onclick="closeSuspensionModal()" style="flex: 1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let departments = [];

        async function loadDepartments() {
            const response = await fetch('../php/api/admin/get_departments.php');
            const data = await response.json();
            if (data.success) {
                departments = data.departments;
                populateDepartmentSelect();
            }
        }

        function populateDepartmentSelect() {
            const select = document.getElementById('department');
            select.innerHTML = '<option value="">Select Department</option>';
            departments.forEach(dept => {
                select.innerHTML += `<option value="${dept.department_name}">${dept.department_name}</option>`;
            });
        }

        function toggleRoleFields() {
            const role = document.getElementById('userRole').value;
            document.getElementById('studentFields').style.display = role === 'student' ? 'block' : 'none';
            const showTeacherFields = (role === 'teacher' || role === 'registrar');
            document.getElementById('teacherFields').style.display = showTeacherFields ? 'block' : 'none';
            
            if (showTeacherFields) {
                populateDepartmentSelect();
            }
        }

        async function loadUsers() {
            const role = document.getElementById('roleFilter').value;
            const status = document.getElementById('statusFilter').value;
            const search = document.getElementById('searchInput').value;
            
            const params = new URLSearchParams();
            if (role) params.append('role', role);
            if (status) params.append('status', status);
            if (search) params.append('search', search);
            
            const response = await fetch(`../php/api/admin/get_users.php?${params}`);
            const data = await response.json();
            
            if (data.success) {
                let html = '<table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Suspension Info</th><th>Created</th><th>Actions</th></tr></thead><tbody>';
                data.users.forEach(user => {
                    const isActive = user.status === 'active';
                    const isInactive = user.status === 'inactive';
                    
                    // Show suspension info
                    let suspensionInfo = '—';
                    if (isInactive && user.deactivated_until) {
                        const until = new Date(user.deactivated_until);
                        const now = new Date();
                        if (until > now) {
                            suspensionInfo = `<span style="color: var(--status-rejected); font-size: 0.75rem;">Until: ${until.toLocaleDateString()} ${until.toLocaleTimeString()}</span>`;
                        } else {
                            suspensionInfo = '<span style="color: var(--text-secondary); font-size: 0.75rem;">Expired</span>';
                        }
                    } else if (isInactive) {
                        suspensionInfo = '<span style="color: var(--status-rejected); font-size: 0.75rem;">Permanent</span>';
                    }
                    
                    const deactivateBtn = isActive 
                        ? `<button class="btn btn-sm" onclick="openSuspensionModal(${user.id}, '${user.name.replace(/'/g, "\\'")}', 'inactive')" style="background: var(--status-pending);">Suspend</button>`
                        : `<button class="btn btn-sm" onclick="toggleUserStatus(${user.id}, '${user.name.replace(/'/g, "\\'")}', 'active')" style="background: var(--status-approved);">Activate</button>`;
                    
                    html += `<tr>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td><span class="status-badge">${user.role}</span></td>
                        <td><span class="status-badge status-${user.status}">${user.status}</span></td>
                        <td>${suspensionInfo}</td>
                        <td>${user.created_date}</td>
                        <td>
                            <button class="btn btn-sm" onclick='editUser(${JSON.stringify(user)})'>Edit</button>
                            ${deactivateBtn}
                            <button class="btn btn-sm" onclick="deleteUser(${user.id}, '${user.name.replace(/'/g, "\\'")}')" style="background: var(--status-rejected);">Delete</button>
                        </td>
                    </tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('usersTable').innerHTML = html;
            }
        }

        function openAddUserModal() {
            document.getElementById('modalTitle').textContent = 'Add New User';
            document.getElementById('userForm').reset();
            document.getElementById('userId').value = '';
            document.getElementById('userPassword').required = true;
            document.getElementById('userModal').classList.add('active');
        }

        function editUser(user) {
            document.getElementById('modalTitle').textContent = 'Edit User';
            document.getElementById('userId').value = user.id;
            document.getElementById('userName').value = user.name;
            document.getElementById('userEmail').value = user.email;
            document.getElementById('userPassword').required = false;
            document.getElementById('userPassword').value = '';
            document.getElementById('userRole').value = user.role;
            document.getElementById('userStatus').value = user.status;
            document.getElementById('studentId').value = user.student_id || '';
            document.getElementById('course').value = user.course || '';
            document.getElementById('yearLevel').value = user.year_level || '';
            document.getElementById('department').value = user.department || '';
            document.getElementById('officeLocation').value = user.office_location || '';
            document.getElementById('officeHours').value = user.office_hours || '';
            toggleRoleFields();
            document.getElementById('userModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('userModal').classList.remove('active');
        }

        async function saveUser(e) {
            e.preventDefault();
            const userId = document.getElementById('userId').value;
            const data = {
                name: document.getElementById('userName').value,
                email: document.getElementById('userEmail').value,
                role: document.getElementById('userRole').value,
                status: document.getElementById('userStatus').value,
                student_id: document.getElementById('studentId').value,
                course: document.getElementById('course').value,
                year_level: document.getElementById('yearLevel').value,
                department: document.getElementById('department').value,
                office_location: document.getElementById('officeLocation').value,
                office_hours: document.getElementById('officeHours').value
            };
            
            const password = document.getElementById('userPassword').value;
            if (password) data.password = password;
            
            if (userId) data.user_id = userId;
            
            const url = userId ? '../php/api/admin/update_user.php' : '../php/api/admin/add_user.php';
            const response = await fetch(url, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                closeModal();
                loadUsers();
            } else {
                alert('Error: ' + result.message);
            }
        }

        async function deleteUser(userId, userName) {
            if (!confirm(`Are you sure you want to delete ${userName}?`)) return;
            
            const response = await fetch('../php/api/admin/delete_user.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({user_id: userId})
            });
            
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                loadUsers();
            } else {
                alert('Error: ' + result.message);
            }
        }

        async function toggleUserStatus(userId, userName, newStatus) {
            const action = newStatus === 'inactive' ? 'deactivate' : 'activate';
            if (!confirm(`Are you sure you want to ${action} ${userName}?`)) return;
            
            const response = await fetch('../php/api/admin/toggle_user_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({user_id: userId, status: newStatus})
            });
            
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                loadUsers();
            } else {
                alert('Error: ' + result.message);
            }
        }

        function openSuspensionModal(userId, userName) {
            document.getElementById('suspendUserId').value = userId;
            document.getElementById('suspendUserName').value = userName;
            document.getElementById('suspensionForm').reset();
            document.getElementById('suspendUserId').value = userId;
            document.getElementById('suspendUserName').value = userName;
            
            // Set minimum date to now
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            document.getElementById('suspensionEndDate').min = now.toISOString().slice(0, 16);
            
            toggleSuspensionDuration();
            document.getElementById('suspensionModal').classList.add('active');
        }

        function closeSuspensionModal() {
            document.getElementById('suspensionModal').classList.remove('active');
        }

        function toggleSuspensionDuration() {
            const type = document.getElementById('suspensionType').value;
            const durationGroup = document.getElementById('suspensionDurationGroup');
            const endDateInput = document.getElementById('suspensionEndDate');
            
            if (type === 'temporary') {
                durationGroup.style.display = 'block';
                endDateInput.required = true;
            } else {
                durationGroup.style.display = 'none';
                endDateInput.required = false;
                endDateInput.value = '';
            }
        }

        async function confirmSuspension(e) {
            e.preventDefault();
            
            const userId = document.getElementById('suspendUserId').value;
            const userName = document.getElementById('suspendUserName').value;
            const suspensionType = document.getElementById('suspensionType').value;
            const endDate = document.getElementById('suspensionEndDate').value;
            const reason = document.getElementById('suspensionReason').value;
            
            // Validate
            if (suspensionType === 'temporary' && !endDate) {
                alert('Please select an end date for temporary suspension');
                return;
            }
            
            if (!reason.trim()) {
                alert('Please provide a reason for suspension');
                return;
            }
            
            const data = {
                user_id: userId,
                status: 'inactive',
                deactivation_reason: reason
            };
            
            if (suspensionType === 'temporary') {
                data.deactivated_until = endDate;
            }
            
            const response = await fetch('../php/api/admin/toggle_user_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                closeSuspensionModal();
                loadUsers();
            } else {
                alert('Error: ' + result.message);
            }
        }

        loadDepartments();
        loadUsers();
    </script>
</body>
</html>
