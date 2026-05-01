<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GreenBlue CivicConnect | Home</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%23059669'/%3E%3Cpath fill='%233b82f6' d='M32 28h36v8H32zm0 14h36v8H32zm0 14h36v8H32z'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <div id="navbar-placeholder"></div>
  
  <main class="container">
    <div class="hero">
      <h1>Green & Blue Civic Platform</h1>
      <p>Sustainable governance connecting Citizens, Administration & Government for transparent growth</p>
    </div>
    
    <div class="grid-3">
      <div class="card">
        <h3>🌱 For Citizens</h3>
        <p>Submit service requests, track their status in real-time, and manage your profile. Your voice matters!</p>
        <a href="/register-user.html" class="btn btn-primary" style="margin-top: 1rem;">Join as User →</a>
      </div>
      
      <div class="card">
        <h3>⚙️ Administration</h3>
        <p>Manage users, oversee citizen requests, update request statuses, and view system activity logs.</p>
        <a href="/register-admin.html" class="btn btn-secondary" style="margin-top: 1rem;">Admin Portal →</a>
      </div>
      
      <div class="card">
        <h3>🏛️ Government</h3>
        <p>Allocate budgets, approve funding requests, and manage financial resources for community projects.</p>
        <a href="/register-government.html" class="btn btn-secondary" style="margin-top: 1rem;">Gov Portal →</a>
      </div>
    </div>
    
    <div class="card" style="text-align: center; margin: 2rem 0;">
      <h3>✨ Demo Credentials</h3>
      <p><strong>User:</strong> alice@example.com / user123</p>
      <p><strong>Admin:</strong> bob@admin.com / admin123</p>
      <p><strong>Government:</strong> council@gov.org / gov123</p>
    </div>
  </main>
  
  <footer>
    <p>&copy; 2025 GreenBlue CivicConnect — Empowering Communities Through Transparency</p>
  </footer>
  
  <script src="/assets/js/auth.js"></script>
  <script src="/assets/js/script.js"></script>
  <script>
    domReady(() => {
      // Add animation to cards
      const cards = document.querySelectorAll('.card');
      cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
          card.style.transition = 'all 0.5s ease';
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, index * 100);
      });
    });
  </script>
</body>
</html>
