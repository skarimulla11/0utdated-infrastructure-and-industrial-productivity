// Main Script - Shared utilities and DOM helpers

// DOM Ready helper
function domReady(callback) {
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', callback);
  } else {
    callback();
  }
}

// Toast notification system
function showToast(message, type = 'info') {
  const toastContainer = document.getElementById('toast-container');
  if (!toastContainer) {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.style.cssText = `
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 9999;
    `;
    document.body.appendChild(container);
  }
  
  const toast = document.createElement('div');
  const colors = {
    success: '#059669',
    error: '#dc2626',
    info: '#3b82f6',
    warning: '#ea580c'
  };
  
  toast.style.cssText = `
    background: white;
    color: ${colors[type] || colors.info};
    padding: 12px 20px;
    margin-top: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-left: 4px solid ${colors[type] || colors.info};
    font-weight: 500;
    animation: slideIn 0.3s ease;
    cursor: pointer;
  `;
  
  toast.textContent = message;
  document.getElementById('toast-container').appendChild(toast);
  
  setTimeout(() => {
    toast.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
  
  toast.onclick = () => toast.remove();
}

// Add animation styles
const styleSheet = document.createElement('style');
styleSheet.textContent = `
  @keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
  @keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
  }
`;
document.head.appendChild(styleSheet);

// Format date
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

// Format currency
function formatCurrency(amount) {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 0
  }).format(amount);
}

// Load navbar dynamically
function loadNavbar() {
  const user = getCurrentUser ? getCurrentUser() : null;
  const navbarPlaceholder = document.getElementById('navbar-placeholder');
  
  if (!navbarPlaceholder) return;
  
  let navHtml = `
    <nav class="navbar">
      <div class="container">
        <a href="/index.html" class="logo">
          <div class="logo-icon">GB</div>
          <span class="logo-text-green">Green</span><span class="logo-text-blue">Blue</span>
          <span style="font-weight:400; color:var(--gray-600)"> | CivicConnect</span>
        </a>
        <div class="nav-links">
  `;
  
  if (!user) {
    navHtml += `
      <a href="/login.html" class="btn btn-outline">Login</a>
      <a href="/register-user.html" class="btn btn-primary">User Signup</a>
      <a href="/register-admin.html" class="btn btn-outline-blue">Admin Signup</a>
      <a href="/register-government.html" class="btn btn-outline-blue">Gov Signup</a>
    `;
  } else {
    let dashboardLink = '';
    if (user.role === 'user') dashboardLink = '/user/dashboard.html';
    else if (user.role === 'admin') dashboardLink = '/admin/dashboard.html';
    else if (user.role === 'government') dashboardLink = '/government/dashboard.html';
    
    navHtml += `
      <span class="badge" style="background:var(--green-primary);color:white;padding:0.5rem 1rem;border-radius:2rem;">
        ${user.role.toUpperCase()} : ${user.email}
      </span>
      <a href="${dashboardLink}" class="btn btn-ghost">Dashboard</a>
      <button onclick="logout()" class="btn btn-outline">Logout</button>
    `;
  }
  
  navHtml += `
        </div>
      </div>
    </nav>
  `;
  
  navbarPlaceholder.innerHTML = navHtml;
}

// Initialize on page load
domReady(() => {
  loadNavbar();
});