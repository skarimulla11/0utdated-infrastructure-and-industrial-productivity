// Admin Module - User and data management

// Get all users
function getAllUsers() {
  const MOCK_USERS = [
    { id: 1, name: 'Alice Johnson', email: 'alice@example.com', role: 'user', status: 'active', joined: '2025-01-15' },
    { id: 2, name: 'Bob Smith', email: 'bob@admin.com', role: 'admin', status: 'active', joined: '2025-01-10' },
    { id: 3, name: 'City Council', email: 'council@gov.org', role: 'government', status: 'active', joined: '2025-01-05' },
    { id: 4, name: 'David Brown', email: 'david@example.com', role: 'user', status: 'inactive', joined: '2025-02-20' }
  ];
  return MOCK_USERS;
}

// Update user status
async function updateUserStatus(userId, newStatus) {
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const users = getAllUsers();
  const user = users.find(u => u.id === parseInt(userId));
  if (user) {
    user.status = newStatus;
    showToast(`User ${user.name} status updated to ${newStatus}`, 'success');
    return true;
  }
  return false;
}

// Delete user
async function deleteUser(userId) {
  await new Promise(resolve => setTimeout(resolve, 500));
  showToast(`User deleted successfully`, 'success');
  return true;
}

// Update request status (admin)
async function adminUpdateRequestStatus(requestId, newStatus) {
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const requests = window.appData?.requests || [];
  const request = requests.find(r => r.id === requestId);
  if (request) {
    request.status = newStatus;
    if (window.appData) {
      window.appData.userUpdates.unshift({
        id: Date.now(),
        message: `Your request ${requestId} status changed to ${newStatus}`,
        date: new Date().toISOString().split('T')[0]
      });
    }
    showToast(`Request ${requestId} updated to ${newStatus}`, 'success');
    return true;
  }
  return false;
}

// Get all requests (admin view)
function getAllRequests() {
  return window.appData?.requests || [];
}

// Get all user updates/logs
function getAllUserUpdates() {
  return window.appData?.userUpdates || [];
}

// Get statistics
function getAdminStats() {
  const users = getAllUsers();
  const requests = getAllRequests();
  
  return {
    totalUsers: users.length,
    activeUsers: users.filter(u => u.status === 'active').length,
    totalRequests: requests.length,
    pendingRequests: requests.filter(r => r.status === 'pending').length,
    approvedRequests: requests.filter(r => r.status === 'approved').length
  };
}