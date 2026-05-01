<?php
session_start();
$page_title = 'The Infrastructure Problem - Funding Platform';
require_once 'includes/header.php';
?>

<div class="container my-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 mb-3">The Infrastructure Crisis in Developing Economies</h1>
            <p class="lead">Understanding how outdated infrastructure limits industrial productivity</p>
            <div class="divider mx-auto" style="width: 100px; height: 3px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 20px auto;"></div>
        </div>
    </div>

    <!-- Problem Overview -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">The Hidden Tax on Development</h2>
                    <p class="lead">Poor infrastructure acts as a hidden tax that reduces productivity by 40% and increases production costs by up to 50%.</p>
                    <p class="mt-3">Developing economies face a critical challenge: aging and inadequate infrastructure that severely limits industrial growth, competitiveness, and economic opportunities for millions of people.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Problems -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">The 5 Critical Infrastructure Gaps</h2>
        </div>
        
        <!-- Problem 1: Energy -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-bolt me-2"></i> Energy Infrastructure Gap
                </div>
                <div class="card-body">
                    <h4>Unreliable Power Supply</h4>
                    <p>Manufacturing plants in developing economies experience an average of <strong>52 power outages per month</strong>, compared to just 2 in developed nations.</p>
                    <ul class="mt-3">
                        <li><strong>Impact:</strong> Production delays, equipment damage, quality issues</li>
                        <li><strong>Cost:</strong> $100+ billion in lost productivity annually</li>
                        <li><strong>Businesses:</strong> 55% rely on expensive diesel generators</li>
                    </ul>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-chart-line"></i> <strong>Result:</strong> Production costs increase by 30-40%
                    </div>
                </div>
            </div>
        </div>

        <!-- Problem 2: Transportation -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-road me-2"></i> Transportation & Logistics
                </div>
                <div class="card-body">
                    <h4>Poor Road Networks</h4>
                    <p>Only <strong>25%</strong> of roads in Sub-Saharan Africa are paved, making transportation costly and unreliable.</p>
                    <ul class="mt-3">
                        <li><strong>Logistics Costs:</strong> 2-3x higher than developed nations</li>
                        <li><strong>Delivery Times:</strong> 3-4x longer than global average</li>
                        <li><strong>Supply Chain:</strong> 40% of perishable goods spoil before reaching market</li>
                    </ul>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-truck"></i> <strong>Result:</strong> Manufacturing competitiveness reduced by 50%
                    </div>
                </div>
            </div>
        </div>

        <!-- Problem 3: Digital Divide -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-wifi me-2"></i> Digital Infrastructure Gap
                </div>
                <div class="card-body">
                    <h4>The Digital Divide</h4>
                    <p>Only <strong>25%</strong> of people in developing economies have access to reliable internet, limiting digital transformation.</p>
                    <ul class="mt-3">
                        <li><strong>Broadband Penetration:</strong> Less than 10% in rural areas</li>
                        <li><strong>E-commerce:</strong> 70% lower adoption than developed economies</li>
                        <li><strong>Automation:</strong> Limited by connectivity constraints</li>
                    </ul>
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-chart-line"></i> <strong>Result:</strong> Digital economy growth constrained by 60%
                    </div>
                </div>
            </div>
        </div>

        <!-- Problem 4: Water Infrastructure -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-tint me-2"></i> Water & Sanitation Gap
                </div>
                <div class="card-body">
                    <h4>Water Scarcity & Quality</h4>
                    <p><strong>900 million</strong> people lack access to clean water, affecting industrial and agricultural productivity.</p>
                    <ul class="mt-3">
                        <li><strong>Industrial Use:</strong> 40% of manufacturing facilities face water shortages</li>
                        <li><strong>Agriculture:</strong> 60% of farmland lacks irrigation infrastructure</li>
                        <li><strong>Health Impact:</strong> $50 billion lost annually in worker productivity</li>
                    </ul>
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-tint"></i> <strong>Result:</strong> Economic loss of $260 billion annually
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-World Examples -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Real-World Impact Stories</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-body">
                    <i class="fas fa-factory fa-3x mb-3" style="color: #dc3545;"></i>
                    <h4>Nigeria: Manufacturing Crisis</h4>
                    <p>Textile factories operate at only 30% capacity due to frequent power outages. Many have closed, costing 250,000 jobs.</p>
                    <small class="text-muted">Annual loss: $15 billion in textile sector alone</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-body">
                    <i class="fas fa-tractor fa-3x mb-3" style="color: #ffc107;"></i>
                    <h4>India: Agricultural Waste</h4>
                    <p>40% of fruits and vegetables spoil before reaching markets due to lack of cold storage and poor roads.</p>
                    <small class="text-muted">Annual loss: $20 billion in food waste</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-body">
                    <i class="fas fa-laptop fa-3x mb-3" style="color: #17a2b8;"></i>
                    <h4>Kenya: Digital Divide</h4>
                    <p>Rural SMEs cannot access e-commerce platforms, limiting market reach to only 20% of potential customers.</p>
                    <small class="text-muted">Growth constrained by 70%</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Root Causes -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg bg-dark text-white">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Root Causes of the Infrastructure Gap</h2>
                    <div class="row mt-4">
                        <div class="col-md-3 text-center mb-4">
                            <i class="fas fa-chart-line fa-3x mb-3" style="color: #ffc107;"></i>
                            <h5>Limited Investment</h5>
                            <p class="small">Annual infrastructure investment gap of $1 trillion</p>
                        </div>
                        <div class="col-md-3 text-center mb-4">
                            <i class="fas fa-cogs fa-3x mb-3" style="color: #ffc107;"></i>
                            <h5>Poor Maintenance</h5>
                            <p class="small">30-40% of assets in poor condition</p>
                        </div>
                        <div class="col-md-3 text-center mb-4">
                            <i class="fas fa-users fa-3x mb-3" style="color: #ffc107;"></i>
                            <h5>Capacity Gaps</h5>
                            <p class="small">Lack of skilled workforce and expertise</p>
                        </div>
                        <div class="col-md-3 text-center mb-4">
                            <i class="fas fa-chart-bar fa-3x mb-3" style="color: #ffc107;"></i>
                            <h5>Rapid Urbanization</h5>
                            <p class="small">Cities growing faster than infrastructure</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Solutions Approach -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Our Solution Approach</h2>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-hand-holding-usd fa-3x mb-3" style="color: #28a745;"></i>
                    <h5>Strategic Funding</h5>
                    <p>Connect high-impact projects with global investors</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-clipboard-check fa-3x mb-3" style="color: #17a2b8;"></i>
                    <h5>Due Diligence</h5>
                    <p>Rigorous project verification and monitoring</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x mb-3" style="color: #ffc107;"></i>
                    <h5>Impact Tracking</h5>
                    <p>Real-time ROI and social impact metrics</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-users fa-3x mb-3" style="color: #667eea;"></i>
                    <h5>Capacity Building</h5>
                    <p>Technical assistance and knowledge transfer</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row">
        <div class="col-12 text-center">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5">
                    <h3 class="text-white mb-3">Join the Infrastructure Revolution</h3>
                    <p class="text-white mb-4">Together, we can bridge the infrastructure gap and unlock economic potential.</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="user/dashboard.php" class="btn btn-light btn-lg">Start Investing</a>
                    <?php else: ?>
                        <a href="register-user.php" class="btn btn-light btn-lg">Join as Partner</a>
                        <a href="login.php" class="btn btn-outline-light btn-lg ms-2">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>