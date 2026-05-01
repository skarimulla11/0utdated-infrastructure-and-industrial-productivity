// Government Module - Funding and budget management

// Mock budget data
window.govData = window.govData || {
  budget: { total: 500000, allocated: 120000, remaining: 380000 },
  fundingRequests: [
    { id: 'FND01', project: 'Digital Infrastructure', requestedBy: 'alice@example.com', amount: 25000, status: 'under review', date: '2025-04-05' },
    { id: 'FND02', project: 'Community Park', requestedBy: 'local_group', amount: 15000, status: 'approved', date: '2025-03-28' },
    { id: 'FND03', project: 'Water Purification', requestedBy: 'david@example.com', amount: 45000, status: 'pending', date: '2025-04-12' }
  ]
};

// Get budget overview
function getBudgetOverview() {
  return window.govData.budget;
}

// Get all funding requests
function getFundingRequests() {
  return window.govData.fundingRequests;
}

// Approve funding request
async function approveFundingRequest(fundingId) {
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const request = window.govData.fundingRequests.find(f => f.id === fundingId);
  if (!request) throw new Error('Funding request not found');
  
  if (request.status === 'approved') {
    throw new Error('Request already approved');
  }
  
  if (request.amount > window.govData.budget.remaining) {
    throw new Error('Insufficient budget remaining');
  }
  
  request.status = 'approved';
  window.govData.budget.allocated += request.amount;
  window.govData.budget.remaining = window.govData.budget.total - window.govData.budget.allocated;
  
  // Add to user updates
  if (window.appData) {
    window.appData.userUpdates.unshift({
      id: Date.now(),
      message: `Your funding request "${request.project}" has been approved for ${formatCurrency(request.amount)}`,
      date: new Date().toISOString().split('T')[0]
    });
  }
  
  return request;
}

// Allocate budget
async function allocateBudget(amount, description) {
  await new Promise(resolve => setTimeout(resolve, 500));
  
  const allocAmount = parseInt(amount);
  if (isNaN(allocAmount) || allocAmount <= 0) {
    throw new Error('Invalid amount');
  }
  
  if (allocAmount > window.govData.budget.remaining) {
    throw new Error('Insufficient budget remaining');
  }
  
  window.govData.budget.allocated += allocAmount;
  window.govData.budget.remaining = window.govData.budget.total - window.govData.budget.allocated;
  
  // Create funding request record
  const newFundingId = `FND${String(window.govData.fundingRequests.length + 1).padStart(2, '0')}`;
  window.govData.fundingRequests.push({
    id: newFundingId,
    project: description,
    requestedBy: 'Government Allocation',
    amount: allocAmount,
    status: 'approved',
    date: new Date().toISOString().split('T')[0]
  });
  
  return { amount: allocAmount, remaining: window.govData.budget.remaining };
}

// Get statistics
function getGovStats() {
  const fundingReqs = getFundingRequests();
  return {
    totalBudget: window.govData.budget.total,
    allocatedBudget: window.govData.budget.allocated,
    remainingBudget: window.govData.budget.remaining,
    totalFundingRequests: fundingReqs.length,
    pendingRequests: fundingReqs.filter(f => f.status !== 'approved').length,
    approvedRequests: fundingReqs.filter(f => f.status === 'approved').length
  };
}