<?php
require_once '../includes/auth-check.php';
requireRole('government');

$page_title = 'Provide Funding - Create Program';
$government = getCurrentUser();

$error = '';
$success = '';

// Handle program creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create_program') {
        $program_name = trim($_POST['program_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $total_budget = floatval($_POST['total_budget'] ?? 0);
        $category = $_POST['category'] ?? '';
        $start_date = $_POST['start_date'] ?? '';
        $end_date = $_POST['end_date'] ?? '';
        $eligibility_criteria = trim($_POST['eligibility_criteria'] ?? '');
        $funding_type = $_POST['funding_type'] ?? 'grant';
        
        // Validation
        if (empty($program_name) || empty($description) || $total_budget <= 0) {
            $error = 'Please fill in all required fields';
        } elseif (strlen($program_name) < 5) {
            $error = 'Program name must be at least 5 characters long';
        } elseif ($total_budget < 1000) {
            $error = 'Minimum budget required is $1,000';
        } elseif (!empty($start_date) && !empty($end_date) && strtotime($end_date) < strtotime($start_date)) {
            $error = 'End date must be after start date';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO funding_programs (
                        government_id, program_name, description, total_budget, 
                        allocated_budget, category, start_date, end_date, 
                        eligibility_criteria, funding_type, status, created_at
                    ) VALUES (?, ?, ?, ?, 0, ?, ?, ?, ?, ?, 'active', NOW())
                ");
                
                if ($stmt->execute([
                    $_SESSION['user_id'], $program_name, $description, $total_budget,
                    $category, $start_date, $end_date, $eligibility_criteria, $funding_type
                ])) {
                    $program_id = $pdo->lastInsertId();
                    
                    // Log activity
                    $log_stmt = $pdo->prepare("
                        INSERT INTO activity_logs (user_id, action, details, ip_address) 
                        VALUES (?, 'create_program', ?, ?)
                    ");
                    $log_stmt->execute([
                        $_SESSION['user_id'], 
                        "Created funding program: $program_name with budget $$total_budget",
                        $_SERVER['REMOTE_ADDR']
                    ]);
                    
                    $success = "Funding program '$program_name' created successfully!";
                    
                    // Clear form after 2 seconds redirect
                    echo "<script>
                        setTimeout(function() {
                            window.location.href = 'provide-fund.php?success=1';
                        }, 2000);
                    </script>";
                } else {
                    $error = 'Failed to create funding program';
                }
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    } elseif ($_POST['action'] === 'update_program') {
        // Update existing program
        $program_id = intval($_POST['program_id']);
        $program_name = trim($_POST['program_name']);
        $description = trim($_POST['description']);
        $total_budget = floatval($_POST['total_budget']);
        $status = $_POST['status'];
        
        try {
            $stmt = $pdo->prepare("
                UPDATE funding_programs 
                SET program_name = ?, description = ?, total_budget = ?, status = ?, updated_at = NOW()
                WHERE id = ? AND government_id = ?
            ");
            
            if ($stmt->execute([$program_name, $description, $total_budget, $status, $program_id, $_SESSION['user_id']])) {
                $success = "Program updated successfully!";
            } else {
                $error = 'Failed to update program';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// Get existing programs
$stmt = $pdo->prepare("
    SELECT * FROM funding_programs 
    WHERE government_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$programs = $stmt->fetchAll();

// Get program to edit if requested
$edit_program = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("
        SELECT * FROM funding_programs 
        WHERE id = ? AND government_id = ?
    ");
    $stmt->execute([$_GET['edit'], $_SESSION['user_id']]);
    $edit_program = $stmt->fetch();
}

// Check for success message from redirect
if (isset($_GET['success'])) {
    $success = 'Funding program created successfully!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provide Funding - Government Dashboard</title>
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

        .funding-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 20px;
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

        .form-card, .programs-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .form-card h3, .programs-card h3 {
            margin-bottom: 20px;
            color: #333;
            padding-bottom: 10px;
            border-bottom: 2px solid #28a745;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        .form-label i {
            margin-right: 8px;
            color: #28a745;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #28a745;
            color: #28a745;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background: #28a745;
            color: white;
        }

        .program-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
            border-left: 4px solid #28a745;
        }

        .program-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .program-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .program-stats {
            display: flex;
            gap: 20px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .progress {
            height: 8px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            border-radius: 10px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
        }

        .modal-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        @media (max-width: 768px) {
            .program-stats {
                flex-direction: column;
                gap: 10px;
            }
            
            .form-card, .programs-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php require_once '../includes/navbar.php'; ?>
    
    <div class="funding-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-hand-holding-usd"></i> Provide Funding</h1>
            <p>Create and manage government funding programs to support community initiatives</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Create/Edit Program Form -->
        <div class="form-card">
            <h3>
                <?php if ($edit_program): ?>
                    <i class="fas fa-edit"></i> Edit Funding Program
                <?php else: ?>
                    <i class="fas fa-plus-circle"></i> Create New Funding Program
                <?php endif; ?>
            </h3>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_program ? 'update_program' : 'create_program'; ?>">
                <?php if ($edit_program): ?>
                    <input type="hidden" name="program_id" value="<?php echo $edit_program['id']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tag"></i> Program Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="program_name" class="form-control" 
                                   value="<?php echo $edit_program ? htmlspecialchars($edit_program['program_name']) : ''; ?>"
                                   placeholder="e.g., Small Business Innovation Fund 2024" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-layer-group"></i> Category <span class="text-danger">*</span>
                            </label>
                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <option value="education" <?php echo ($edit_program && $edit_program['category'] == 'education') ? 'selected' : ''; ?>>Education</option>
                                <option value="business" <?php echo ($edit_program && $edit_program['category'] == 'business') ? 'selected' : ''; ?>>Business & Entrepreneurship</option>
                                <option value="healthcare" <?php echo ($edit_program && $edit_program['category'] == 'healthcare') ? 'selected' : ''; ?>>Healthcare</option>
                                <option value="technology" <?php echo ($edit_program && $edit_program['category'] == 'technology') ? 'selected' : ''; ?>>Technology & Innovation</option>
                                <option value="community" <?php echo ($edit_program && $edit_program['category'] == 'community') ? 'selected' : ''; ?>>Community Development</option>
                                <option value="environment" <?php echo ($edit_program && $edit_program['category'] == 'environment') ? 'selected' : ''; ?>>Environment & Sustainability</option>
                                <option value="arts" <?php echo ($edit_program && $edit_program['category'] == 'arts') ? 'selected' : ''; ?>>Arts & Culture</option>
                                <option value="agriculture" <?php echo ($edit_program && $edit_program['category'] == 'agriculture') ? 'selected' : ''; ?>>Agriculture</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i> Program Description <span class="text-danger">*</span>
                    </label>
                    <textarea name="description" class="form-control" rows="4" 
                              placeholder="Describe the purpose, goals, and scope of this funding program..." required><?php 
                        echo $edit_program ? htmlspecialchars($edit_program['description']) : ''; 
                    ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-dollar-sign"></i> Total Budget <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="total_budget" class="form-control" 
                                       value="<?php echo $edit_program ? $edit_program['total_budget'] : ''; ?>"
                                       step="1000" min="1000" required>
                            </div>
                            <small class="text-muted">Minimum budget: $1,000</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt"></i> Start Date
                            </label>
                            <input type="date" name="start_date" class="form-control" 
                                   value="<?php echo $edit_program ? $edit_program['start_date'] : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-calendar-check"></i> End Date
                            </label>
                            <input type="date" name="end_date" class="form-control" 
                                   value="<?php echo $edit_program ? $edit_program['end_date'] : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-gift"></i> Funding Type
                            </label>
                            <select name="funding_type" class="form-select">
                                <option value="grant" <?php echo ($edit_program && $edit_program['funding_type'] == 'grant') ? 'selected' : ''; ?>>Grant (Non-repayable)</option>
                                <option value="loan" <?php echo ($edit_program && $edit_program['funding_type'] == 'loan') ? 'selected' : ''; ?>>Loan (Repayable)</option>
                                <option value="subsidy" <?php echo ($edit_program && $edit_program['funding_type'] == 'subsidy') ? 'selected' : ''; ?>>Subsidy</option>
                                <option value="scholarship" <?php echo ($edit_program && $edit_program['funding_type'] == 'scholarship') ? 'selected' : ''; ?>>Scholarship</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-check-circle"></i> Status
                            </label>
                            <select name="status" class="form-select" <?php echo !$edit_program ? 'disabled' : ''; ?>>
                                <option value="active" <?php echo ($edit_program && $edit_program['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="completed" <?php echo ($edit_program && $edit_program['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo ($edit_program && $edit_program['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <?php if (!$edit_program): ?>
                                <small class="text-muted">Status is set to Active by default</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-clipboard-list"></i> Eligibility Criteria
                    </label>
                    <textarea name="eligibility_criteria" class="form-control" rows="3" 
                              placeholder="List the eligibility requirements for applicants..."><?php 
                        echo $edit_program ? htmlspecialchars($edit_program['eligibility_criteria']) : ''; 
                    ?></textarea>
                    <small class="text-muted">Specify who can apply for this funding</small>
                </div>
                
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fas <?php echo $edit_program ? 'fa-save' : 'fa-plus-circle'; ?>"></i> 
                    <?php echo $edit_program ? 'Update Program' : 'Create Program'; ?>
                </button>
                
                <?php if ($edit_program): ?>
                    <a href="provide-fund.php" class="btn btn-secondary ms-2">
                        <i class="fas fa-times"></i> Cancel Edit
                    </a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Existing Programs -->
        <div class="programs-card">
            <h3><i class="fas fa-list"></i> Your Funding Programs</h3>
            
            <?php if (count($programs) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover" id="programsTable">
                        <thead>
                            <tr>
                                <th>Program Name</th>
                                <th>Category</th>
                                <th>Budget</th>
                                <th>Allocated</th>
                                <th>Remaining</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($programs as $program): 
                                $allocated_percentage = ($program['total_budget'] > 0) ? 
                                    ($program['allocated_budget'] / $program['total_budget']) * 100 : 0;
                                $remaining = $program['total_budget'] - $program['allocated_budget'];
                            ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($program['program_name']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo substr(htmlspecialchars($program['description']), 0, 50); ?>...</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst($program['category']); ?>
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <strong>$<?php echo number_format($program['total_budget'], 0); ?></strong>
                                    </td>
                                    <td class="text-nowrap">
                                        $<?php echo number_format($program['allocated_budget'], 0); ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="<?php echo $remaining > 0 ? 'text-success' : 'text-danger'; ?>">
                                            $<?php echo number_format($remaining, 0); ?>
                                        </span>
                                        <div class="progress mt-1" style="height: 4px;">
                                            <div class="progress-bar" style="width: <?php echo $allocated_percentage; ?>%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $program['status']; ?>">
                                            <?php echo ucfirst($program['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php echo date('M d, Y', strtotime($program['created_at'])); ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-sm btn-outline-custom" onclick="viewProgram(<?php echo $program['id']; ?>)">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <a href="provide-fund.php?edit=<?php echo $program['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger" onclick="deleteProgram(<?php echo $program['id']; ?>, '<?php echo htmlspecialchars($program['program_name']); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                    <h5>No Funding Programs Yet</h5>
                    <p>Create your first funding program to start supporting the community</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Statistics Section -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h3><?php echo count($programs); ?></h3>
                        <p>Total Programs</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                        <h3>$<?php echo number_format(array_sum(array_column($programs, 'total_budget')), 0); ?></h3>
                        <p>Total Budget</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <i class="fas fa-hand-holding-usd fa-2x mb-2"></i>
                        <h3>$<?php echo number_format(array_sum(array_column($programs, 'allocated_budget')), 0); ?></h3>
                        <p>Total Allocated</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Program Modal -->
    <div class="modal fade" id="viewProgramModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Program Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="programDetails">
                    <!-- Dynamic content -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printProgram()">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#programsTable').DataTable({
                pageLength: 10,
                order: [[6, 'desc']],
                language: {
                    search: "Search programs:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ programs"
                }
            });
        });
        
        // View program details
        function viewProgram(programId) {
            $.ajax({
                url: 'get-program-details.php',
                method: 'POST',
                data: { program_id: programId },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        displayProgramDetails(data.program);
                        $('#viewProgramModal').modal('show');
                    } else {
                        alert('Error loading program details');
                    }
                },
                error: function() {
                    alert('Error loading program details');
                }
            });
        }
        
        function displayProgramDetails(program) {
            const allocated_percentage = (program.allocated_budget / program.total_budget) * 100;
            const remaining = program.total_budget - program.allocated_budget;
            
            const html = `
                <div class="row">
                    <div class="col-md-12">
                        <h4>${escapeHtml(program.program_name)}</h4>
                        <span class="status-badge status-${program.status}">${program.status.toUpperCase()}</span>
                        <p class="mt-3">${escapeHtml(program.description)}</p>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>Funding Information</h6>
                                <p><strong>Category:</strong> ${program.category.toUpperCase()}</p>
                                <p><strong>Funding Type:</strong> ${program.funding_type.toUpperCase()}</p>
                                <p><strong>Total Budget:</strong> $${formatNumber(program.total_budget)}</p>
                                <p><strong>Allocated Budget:</strong> $${formatNumber(program.allocated_budget)}</p>
                                <p><strong>Remaining Budget:</strong> $${formatNumber(remaining)}</p>
                                <div class="progress">
                                    <div class="progress-bar" style="width: ${allocated_percentage}%">
                                        ${allocated_percentage.toFixed(1)}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>Program Timeline</h6>
                                <p><strong>Start Date:</strong> ${program.start_date ? formatDate(program.start_date) : 'Not specified'}</p>
                                <p><strong>End Date:</strong> ${program.end_date ? formatDate(program.end_date) : 'Not specified'}</p>
                                <p><strong>Created:</strong> ${formatDate(program.created_at)}</p>
                                <p><strong>Last Updated:</strong> ${formatDate(program.updated_at)}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>Eligibility Criteria</h6>
                                <p>${program.eligibility_criteria ? escapeHtml(program.eligibility_criteria) : 'No specific criteria specified'}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $('#programDetails').html(html);
        }
        
        // Delete program
        function deleteProgram(programId, programName) {
            if (confirm(`Are you sure you want to delete the program "${programName}"? This action cannot be undone.`)) {
                $.ajax({
                    url: 'delete-program.php',
                    method: 'POST',
                    data: { program_id: programId },
                    success: function(response) {
                        const data = JSON.parse(response);
                        if (data.success) {
                            alert('Program deleted successfully');
                            location.reload();
                        } else {
                            alert('Error deleting program: ' + data.message);
                        }
                    },
                    error: function() {
                        alert('Error deleting program');
                    }
                });
            }
        }
        
        function printProgram() {
            const printContent = $('#programDetails').html();
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Funding Program Details</title>
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                        <style>
                            body { padding: 30px; }
                            @media print {
                                body { padding: 0; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <h2>Funding Program Details</h2>
                            ${printContent}
                        </div>
                        <script>window.print();<\/script>
                    </body>
                </html>
            `);
            printWindow.document.close();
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
        
        function formatNumber(num) {
            return parseFloat(num).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const budget = parseFloat(document.querySelector('[name="total_budget"]').value);
            if (budget < 1000) {
                e.preventDefault();
                alert('Minimum budget required is $1,000');
                return false;
            }
            
            const startDate = document.querySelector('[name="start_date"]').value;
            const endDate = document.querySelector('[name="end_date"]').value;
            if (startDate && endDate && new Date(endDate) < new Date(startDate)) {
                e.preventDefault();
                alert('End date must be after start date');
                return false;
            }
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
</body>
</html>