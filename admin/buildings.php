<?php
require_once '../php/config.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buildings Management - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: white; padding: 2rem; border-radius: var(--radius-lg); max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: var(--radius-md); }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <aside class="sidebar">
            <div class="sidebar-logo"><div class="logo-icon">OL</div><div class="logo-text">Other Level's<span>Smart Schools</span></div></div>
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <a href="dashboard.php" class="nav-item"><span class="nav-icon">📊</span><span>Dashboard</span></a>
                    <a href="users.php" class="nav-item"><span class="nav-icon">👥</span><span>User Management</span></a>
                    <a href="buildings.php" class="nav-item active"><span class="nav-icon">🏢</span><span>Buildings & Rooms</span></a>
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
                    <h1>Buildings & Rooms</h1>
                    <p class="page-subtitle">Manage campus buildings</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-primary" onclick="openAddModal()">➕ Add Building</button>
                </div>
            </header>
            
            <div class="content-card">
                <div id="buildingsTable">Loading...</div>
            </div>
        </main>
    </div>

    <div id="buildingModal" class="modal">
        <div class="modal-content">
            <h2 id="modalTitle">Add Building</h2>
            <form id="buildingForm" onsubmit="saveBuilding(event)">
                <input type="hidden" id="buildingId">
                <div class="form-group"><label>Building Name *</label><input type="text" id="buildingName" required></div>
                <div class="form-group"><label>Building Code *</label><input type="text" id="buildingCode" required></div>
                <div class="form-group"><label>Description</label><textarea id="description" rows="3"></textarea></div>
                <div class="form-group"><label>Location</label><input type="text" id="location"></div>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Save</button>
                    <button type="button" class="btn" onclick="closeModal()" style="flex: 1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        async function loadBuildings() {
            const response = await fetch('../php/api/admin/get_buildings.php');
            const data = await response.json();
            if (data.success) {
                let html = '<table class="data-table"><thead><tr><th>Building Name</th><th>Code</th><th>Location</th><th>Rooms</th><th>Actions</th></tr></thead><tbody>';
                data.buildings.forEach(b => {
                    html += `<tr><td>${b.building_name}</td><td>${b.building_code}</td><td>${b.location || 'N/A'}</td><td>${b.room_count}</td>
                        <td><button class="btn btn-sm" onclick='editBuilding(${JSON.stringify(b)})'>Edit</button>
                        <button class="btn btn-sm" onclick="deleteBuilding(${b.id}, '${b.building_name}')" style="background: var(--status-rejected);">Delete</button></td></tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('buildingsTable').innerHTML = html;
            }
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add Building';
            document.getElementById('buildingForm').reset();
            document.getElementById('buildingId').value = '';
            document.getElementById('buildingModal').classList.add('active');
        }

        function editBuilding(building) {
            document.getElementById('modalTitle').textContent = 'Edit Building';
            document.getElementById('buildingId').value = building.id;
            document.getElementById('buildingName').value = building.building_name;
            document.getElementById('buildingCode').value = building.building_code;
            document.getElementById('description').value = building.description || '';
            document.getElementById('location').value = building.location || '';
            document.getElementById('buildingModal').classList.add('active');
        }

        function closeModal() { document.getElementById('buildingModal').classList.remove('active'); }

        async function saveBuilding(e) {
            e.preventDefault();
            const data = {
                building_id: document.getElementById('buildingId').value || null,
                building_name: document.getElementById('buildingName').value,
                building_code: document.getElementById('buildingCode').value,
                description: document.getElementById('description').value,
                location: document.getElementById('location').value
            };
            
            const response = await fetch('../php/api/admin/save_building.php', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) { alert(result.message); closeModal(); loadBuildings(); } 
            else { alert('Error: ' + result.message); }
        }

        async function deleteBuilding(id, name) {
            if (!confirm(`Delete ${name}?`)) return;
            const response = await fetch('../php/api/admin/delete_building.php', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({building_id: id})
            });
            const result = await response.json();
            if (result.success) { alert(result.message); loadBuildings(); } 
            else { alert('Error: ' + result.message); }
        }

        loadBuildings();
    </script>
</body>
</html>
