<?php
require_once '../includes/auth-check.php';
requireRole('user');

$page_title = 'Track Funding Requests';
$user = getCurrentUser();

// Get single request if ID is provided
$request_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$single_request = null;

// Fetch all user's funding requests
$stmt = $pdo->prepare("
    SELECT fr.*, 
           (SELECT COUNT(*) FROM funding_allocations WHERE request_id = fr.id) as allocation_count,
           (SELECT SUM(amount_allocated) FROM funding_allocations WHERE request_id = fr.id AND status = 'approved') as total_allocated
    FROM funding_requests fr 
    WHERE fr.user_id = ? 
    ORDER BY fr.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();

// Fetch timeline updates for each request
$timelines = [];
foreach ($requests as $req) {
    $timeline_stmt = $pdo->prepare("
        SELECT * FROM request_timeline 
        WHERE request_id = ? 
        ORDER BY created_at DESC
    ");
    $timeline_stmt->execute([$req['id']]);
    $timelines[$req['id']] = $timeline_stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Requests - Funding Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .track-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .page-header h1 {
            margin: 0;
            font-size: 32px;
        }

        .page-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card i {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-card .stat-label {
            color: #666;
            font-size: 14px;
        }

        .requests-table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .requests-table-container h3 {
            margin-bottom: 20px;
            color: #333;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
            font-weight: 600;
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-pending {
            background: #ffc107;
            color: #856404;
        }

        .badge-approved {
            background: #28a745;
            color: white;
        }

        .badge-rejected {
            background: #dc3545;
            color: white;
        }

        .badge-funded {
            background: #17a2b8;
            color: white;
        }

        .progress-timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline-step {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            position: relative;
        }

        .timeline-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 2px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            z-index: 2;
            background: white;
        }

        .timeline-icon.completed {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }

        .timeline-icon.active {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        .timeline-content {
            flex: 1;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .timeline-content h6 {
            margin: 0 0 5px;
            color: #333;
        }

        .timeline-content p {
            margin: 0;
            font-size: 13px;
            color: #666;
        }

        .timeline-content .date {
            font-size: 11px;
            color: #999;
            margin-top: 5px;
        }

        .timeline-line {
            position: absolute;
            left: 24px;
            top: 50px;
            width: 2px;
            height: calc(100% - 50px);
            background: #dee2e6;
            z-index: 1;
        }

        .modal-details {
            max-width: 800px;
        }

        .detail-section {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }

        .detail-value {
            color: #333;
        }

        .filter-section {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 20px;
            border-radius: 20px;
            border: 1px solid #dee2e6;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .search-box {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .timeline-step {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .timeline-icon {
                margin-bottom: 10px;
            }
            
            .timeline-line {
                left: 24px;
                top: 50px;
            }
        }
    </style>
</head>
<body>
    <?php require_once '../includes/navbar.php'; ?>
    
    <div class="track-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-chart-line"></i> Track Your Funding Requests</h1>
            <p>Monitor the status and progress of all your funding applications</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-file-alt" style="color: #667eea;"></i>
                <div class="stat-value"><?php echo count($requests); ?></div>
                <div class="stat-label">Total Requests</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock" style="color: #ffc107;"></i>
                <div class="stat-value">
                    <?php 
                    $pending = array_filter($requests, function($r) { return $r['status'] == 'pending'; });
                    echo count($pending);
                    ?>
                </div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle" style="color: #28a745;"></i>
                <div class="stat-value">
                    <?php 
                    $approved = array_filter($requests, function($r) { return $r['status'] == 'approved' || $r['status'] == 'funded'; });
                    echo count($approved);
                    ?>
                </div>
                <div class="stat-label">Approved/Funded</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-dollar-sign" style="color: #17a2b8;"></i>
                <div class="stat-value">
                    $<?php 
                    $total_requested = array_sum(array_column($requests, 'amount_needed'));
                    echo number_format($total_requested, 0);
                    ?>
                </div>
                <div class="stat-label">Total Requested</div>
            </div>
        </div>
        
        <!-- Requests Table -->
        <div class="requests-table-container">
            <h3><i class="fas fa-list"></i> Your Funding Requests</h3>
            
            <div class="filter-section">
                <button class="filter-btn active" data-filter="all">All Requests</button>
                <button class="filter-btn" data-filter="pending">Pending</button>
                <button class="filter-btn" data-filter="approved">Approved</button>
                <button class="filter-btn" data-filter="rejected">Rejected</button>
                <button class="filter-btn" data-filter="funded">Funded</button>
            </div>
            
            <div class="search-box">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by title, description, or category...">
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover" id="requestsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Amount Requested</th>
                            <th>Allocated</th>
                            <th>Status</th>
                            <th>Submitted Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($requests as $request): ?>
                        <tr data-status="<?php echo $request['status']; ?>">
                            <td>#<?php echo $request['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($request['title']); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo substr(htmlspecialchars($request['description']), 0, 50); ?>...</small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <i class="fas fa-tag"></i> <?php echo ucfirst($request['category']); ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <strong>$<?php echo number_format($request['amount_needed'], 2); ?></strong>
                            </td>
                            <td class="text-nowrap">
                                <?php if($request['total_allocated'] > 0): ?>
                                    <span class="text-success">
                                        $<?php echo number_format($request['total_allocated'], 2); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $status_class = '';
                                $status_icon = '';
                                switch($request['status']) {
                                    case 'pending':
                                        $status_class = 'badge-pending';
                                        $status_icon = 'fa-clock';
                                        break;
                                    case 'approved':
                                        $status_class = 'badge-approved';
                                        $status_icon = 'fa-check-circle';
                                        break;
                                    case 'rejected':
                                        $status_class = 'badge-rejected';
                                        $status_icon = 'fa-times-circle';
                                        break;
                                    case 'funded':
                                        $status_class = 'badge-funded';
                                        $status_icon = 'fa-hand-holding-usd';
                                        break;
                                }
                                ?>
                                <span class="badge-status <?php echo $status_class; ?>">
                                    <i class="fas <?php echo $status_icon; ?>"></i>
                                    <?php echo ucfirst($request['status']); ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <i class="fas fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($request['created_at'])); ?>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($request['created_at'])); ?>
                                </small>
                            </td>
                            <td class="text-nowrap">
                                <button class="btn btn-sm btn-primary" onclick="viewDetails(<?php echo $request['id']; ?>)">
                                    <i class="fas fa-eye"></i> Track
                                </button>
                                <?php if($request['status'] == 'pending'): ?>
                                <button class="btn btn-sm btn-warning" onclick="editRequest(<?php echo $request['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($requests)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5>No funding requests yet</h5>
                                <p>Click the button below to create your first funding request</p>
                                <a href="process-request.php" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus"></i> Create Funding Request
                                </a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Request Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-details modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="modal-title">
                        <i class="fas fa-chart-line"></i> Request Details & Timeline
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalContent">
                    <!-- Content loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printRequest()">
                        <i class="fas fa-print"></i> Print Details
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Update Notes Modal -->
    <div class="modal fade" id="notesModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Admin Notes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="notesContent">
                    <!-- Notes loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // DataTable initialization
        $(document).ready(function() {
            $('#requestsTable').DataTable({
                pageLength: 10,
                order: [[6, 'desc']],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                },
                dom: 'lrtip'
            });
            
            // Filter buttons
            $('.filter-btn').click(function() {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                const filter = $(this).data('filter');
                
                if (filter === 'all') {
                    $('#requestsTable').DataTable().column(5).search('').draw();
                } else {
                    $('#requestsTable').DataTable().column(5).search(filter, true, false).draw();
                }
            });
            
            // Search functionality
            $('#searchInput').on('keyup', function() {
                $('#requestsTable').DataTable().search(this.value).draw();
            });
        });
        
        // View request details
        function viewDetails(requestId) {
            $.ajax({
                url: 'get-request-details.php',
                method: 'POST',
                data: { request_id: requestId },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        displayRequestDetails(data.request, data.timeline);
                        $('#detailsModal').modal('show');
                    } else {
                        alert('Error loading request details');
                    }
                },
                error: function() {
                    alert('Error loading request details');
                }
            });
        }
        
        function displayRequestDetails(request, timeline) {
            const statusSteps = {
                'pending': 1,
                'approved': 2,
                'funded': 3,
                'rejected': 4
            };
            const currentStep = statusSteps[request.status] || 1;
            
            let html = `
                <div class="detail-section">
                    <h6><i class="fas fa-info-circle"></i> Request Information</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Request ID</div>
                            <div class="detail-value">#${request.id}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <span class="badge-status ${getStatusClass(request.status)}">
                                    <i class="fas ${getStatusIcon(request.status)}"></i>
                                    ${ucfirst(request.status)}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="detail-label">Title</div>
                            <div class="detail-value"><strong>${escapeHtml(request.title)}</strong></div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="detail-label">Description</div>
                            <div class="detail-value">${escapeHtml(request.description)}</div>
                        </div>
                        <div class="col-md-6 mt-2">
                            <div class="detail-label">Category</div>
                            <div class="detail-value">${ucfirst(request.category)}</div>
                        </div>
                        <div class="col-md-6 mt-2">
                            <div class="detail-label">Amount Requested</div>
                            <div class="detail-value"><strong>$${formatNumber(request.amount_needed)}</strong></div>
                        </div>
                        <div class="col-md-6 mt-2">
                            <div class="detail-label">Submitted Date</div>
                            <div class="detail-value">${formatDate(request.created_at)}</div>
                        </div>
                        <div class="col-md-6 mt-2">
                            <div class="detail-label">Last Updated</div>
                            <div class="detail-value">${formatDate(request.updated_at)}</div>
                        </div>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h6><i class="fas fa-chart-line"></i> Request Timeline</h6>
                    <div class="progress-timeline">
                        <div class="timeline-step">
                            <div class="timeline-icon ${currentStep >= 1 ? 'completed' : ''}">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Request Submitted</h6>
                                <p>Your funding request has been submitted for review</p>
                                <div class="date">${formatDate(request.created_at)}</div>
                            </div>
                        </div>
                        <div class="timeline-line" style="height: ${currentStep >= 2 ? 'calc(100% - 100px)' : '0'};"></div>
                        
                        <div class="timeline-step">
                            <div class="timeline-icon ${currentStep >= 2 ? 'completed' : (currentStep === 1 ? 'active' : '')}">
                                <i class="fas fa-search"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Under Review</h6>
                                <p>Administrators are reviewing your request</p>
                                ${currentStep >= 2 ? '<div class="date">Review completed</div>' : ''}
                            </div>
                        </div>
                        <div class="timeline-line" style="height: ${currentStep >= 3 ? 'calc(100% - 150px)' : '0'};"></div>
                        
                        <div class="timeline-step">
                            <div class="timeline-icon ${currentStep >= 3 ? 'completed' : (currentStep === 2 ? 'active' : '')}">
                                <i class="fas ${request.status === 'approved' ? 'fa-check-circle' : (request.status === 'funded' ? 'fa-hand-holding-usd' : 'fa-clock')}"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>${request.status === 'funded' ? 'Funding Allocated' : (request.status === 'approved' ? 'Request Approved' : 'Awaiting Decision')}</h6>
                                <p>${getStatusMessage(request.status)}</p>
                                ${currentStep >= 3 ? `<div class="date">${formatDate(request.updated_at)}</div>` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Add admin notes if available
            if (request.admin_notes) {
                html += `
                    <div class="detail-section">
                        <h6><i class="fas fa-comment"></i> Admin Notes</h6>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> ${escapeHtml(request.admin_notes)}
                        </div>
                    </div>
                `;
            }
            
            // Add funding allocations if any
            if (request.allocations && request.allocations.length > 0) {
                html += `
                    <div class="detail-section">
                        <h6><i class="fas fa-hand-holding-usd"></i> Funding Allocations</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr><th>Amount</th><th>Status</th><th>Date</th></tr>
                                </thead>
                                <tbody>
                                    ${request.allocations.map(alloc => `
                                        <tr>
                                            <td>$${formatNumber(alloc.amount)}</td>
                                            <td><span class="badge bg-success">${alloc.status}</span></td>
                                            <td>${formatDate(alloc.date)}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }
            
            $('#modalContent').html(html);
        }
        
        function getStatusClass(status) {
            const classes = {
                'pending': 'badge-pending',
                'approved': 'badge-approved',
                'rejected': 'badge-rejected',
                'funded': 'badge-funded'
            };
            return classes[status] || 'badge-pending';
        }
        
        function getStatusIcon(status) {
            const icons = {
                'pending': 'fa-clock',
                'approved': 'fa-check-circle',
                'rejected': 'fa-times-circle',
                'funded': 'fa-hand-holding-usd'
            };
            return icons[status] || 'fa-clock';
        }
        
        function getStatusMessage(status) {
            const messages = {
                'pending': 'Your request is currently under review by our team',
                'approved': 'Your request has been approved! Funding allocation in progress',
                'rejected': 'Unfortunately, your request was not approved at this time',
                'funded': 'Congratulations! Your request has been funded'
            };
            return messages[status] || 'Status update pending';
        }
        
        function editRequest(requestId) {
            window.location.href = `edit-request.php?id=${requestId}`;
        }
        
        function printRequest() {
            const printContent = $('#modalContent').html();
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Funding Request Details</title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
                        <style>
                            body { padding: 30px; }
                            .badge-status { padding: 4px 8px; border-radius: 4px; }
                            .badge-pending { background: #ffc107; }
                            .badge-approved { background: #28a745; color: white; }
                            .badge-rejected { background: #dc3545; color: white; }
                            .badge-funded { background: #17a2b8; color: white; }
                            @media print {
                                .no-print { display: none; }
                                body { padding: 0; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <h2>Funding Request Details</h2>
                            ${printContent}
                        </div>
                        <script>window.print();<\/script>
                    </body>
                </html>
            `);
            printWindow.document.close();
        }
        
        function viewAdminNotes(requestId) {
            $.ajax({
                url: 'get-admin-notes.php',
                method: 'POST',
                data: { request_id: requestId },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        $('#notesContent').html(`
                            <div class="alert alert-info">
                                <i class="fas fa-comment"></i> ${escapeHtml(data.notes)}
                            </div>
                        `);
                        $('#notesModal').modal('show');
                    }
                }
            });
        }
        
        // Utility functions
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        function ucfirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
        
        function formatNumber(num) {
            return parseFloat(num).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        
        // Auto-refresh every 30 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>