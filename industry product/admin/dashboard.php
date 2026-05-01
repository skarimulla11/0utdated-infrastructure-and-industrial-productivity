<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - GreenBlue CivicConnect</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23059669'/%3E%3Cpath fill='%233b82f6' d='M32 28h36v8H32zm0 14h36v8H32zm0 14h36v8H32z'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <div id="navbar-placeholder"></div>
  
  <main class="container">
    <h1>⚙️ Admin Dashboard</h1>
    <p id="welcomeMessage" style="margin-bottom: 2rem;"></p>
    
    <div class="grid-3" id="statsCards"></div>
    
    <div class="grid-2">
      <div class="card">
        <h3>👥 User Management</h3>
        <p>Manage user accounts, update statuses, and oversee platform access.</p>
        <a href="/admin/manage-users.html" class="btn btn-secondary">Manage Users →</a>
      </div>
      
      <div class="card">
        <h3>📋 Request Management</h3>
        <p>Review and update citizen requests, change statuses, and track progress.</p>
        <a href="/admin/manage-data.html" class="btn btn-secondary">Manage Requests →</a>
      </div>
      
      <div class="card">
        <h3>🔄 Activity Logs</h3>
        <p>View all user activities, updates, and system events.</p>
        <a href="/admin/user-updates.html" class="btn btn-secondary">View Logs →</a>
      </div>
    </div>
  </main>
  
  <footer>
    <p>&copy; 2025 GreenBlue CivicConnect — Empowering Communities</p>
  </footer>
  
  <script src="/assets/js/auth.js"></script>
  <script src="/assets/js/script.js"></script>
  <script src="/assets/js/admin.js"></script>
  <script>
    if (!requireRole('admin')) return;
    
    const user = getCurrentUser();
    document.getElementById('welcomeMessage').innerHTML = `Welcome back, <strong>${user.name}</strong>! System overview.`;
    
    const stats = getAdminStats();
    const statsDiv = document.getElementById('statsCards');
    
    statsDiv.innerHTML = `
      <div class="card" style="text-align: center;">
        <h3 style="font-size: 2rem; color: var(--green-primary);">${stats.totalUsers}</h3>
        <p>Total Users</p>
      </div>
      <div class="card" style="text-align: center;">
        <h3 style="font-size: 2rem; color: var(--blue-primary);">${stats.activeUsers}</h3>
        <p>Active Users</p>
      </div>
      <div class="card" style="text-align: center;">
        <h3 style="font-size: 2rem; color: var(--green-primary);">${stats.totalRequests}</h3>
        <p>Total Requests</p>
      </div>
      <div class="card" style="text-align: center;">
        <h3 style="font-size: 2rem; color: #d97706;">${stats.pendingRequests}</h3>
        <p>Pending Requests</p>
      </div>
    `;
  </script>
</body>
</html>