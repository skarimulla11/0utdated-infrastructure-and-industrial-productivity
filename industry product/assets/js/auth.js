// Authentication Module
const AUTH_STORAGE_KEY = 'civic_auth_user';

// Mock user database
const MOCK_USERS = [
  { id: 1, name: 'Alice Johnson', email: 'alice@example.com', password: 'user123', role: 'user', status: 'active' },
  { id: 2, name: 'Bob Smith', email: 'bob@admin.com', password: 'admin123', role: 'admin', status: 'active' },
  { id: 3, name: 'City Council', email: 'council@gov.org', password: 'gov123', role: 'government', status: 'active' }
];

// Get current logged in user
function getCurrentUser() {
  const userJson = localStorage.getItem(AUTH_STORAGE_KEY);
  if (!userJson) return null;
  try {
    return JSON.parse(userJson);
  } catch {
    return null;
  }
}

// Set current user (login)
function setCurrentUser(user) {
  localStorage.setItem(AUTH_STORAGE_KEY, JSON.stringify(user));
}

// Clear current user (logout)
function clearCurrentUser() {
  localStorage.removeItem(AUTH_STORAGE_KEY);
}

// Login function
async function login(email, password) {
  // Simulate API delay
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const user = MOCK_USERS.find(u => u.email === email && u.password === password);
  if (!user) {
    throw new Error('Invalid email or password');
  }
  
  if (user.status !== 'active') {
    throw new Error('Your account is inactive. Please contact admin.');
  }
  
  const { password: _, ...userWithoutPassword } = user;
  setCurrentUser(userWithoutPassword);
  return userWithoutPassword;
}

// Register function
async function register(name, email, password, role) {
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const existingUser = MOCK_USERS.find(u => u.email === email);
  if (existingUser) {
    throw new Error('User with this email already exists');
  }
  
  const newUser = {
    id: MOCK_USERS.length + 1,
    name: name,
    email: email,
    role: role,
    status: 'active',
    joined: new Date().toISOString().split('T')[0]
  };
  
  MOCK_USERS.push({ ...newUser, password: password });
  setCurrentUser(newUser);
  return newUser;
}

// Logout function
function logout() {
  clearCurrentUser();
  window.location.href = '/login.html';
}

// Check if user is authenticated
function isAuthenticated() {
  return getCurrentUser() !== null;
}

// Check if user has specific role
function hasRole(role) {
  const user = getCurrentUser();
  return user && user.role === role;
}

// Redirect if not authenticated
function requireAuth() {
  if (!isAuthenticated()) {
    window.location.href = '/login.html';
    return false;
  }
  return true;
}

// Redirect if doesn't have required role
function requireRole(role) {
  if (!requireAuth()) return false;
  if (!hasRole(role)) {
    window.location.href = '/404.html';
    return false;
  }
  return true;
}

// Update user profile
async function updateProfile(name, email) {
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const currentUser = getCurrentUser();
  if (!currentUser) throw new Error('Not logged in');
  
  // Update in mock users array
  const userIndex = MOCK_USERS.findIndex(u => u.id === currentUser.id);
  if (userIndex !== -1) {
    MOCK_USERS[userIndex].name = name;
    MOCK_USERS[userIndex].email = email;
  }
  
  const updatedUser = { ...currentUser, name: name, email: email };
  setCurrentUser(updatedUser);
  return updatedUser;
}