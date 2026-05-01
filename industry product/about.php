<?php
session_start();
$page_title = 'About Us - Funding Platform';
require_once 'includes/header.php';
?>

<div class="container my-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 mb-3">About Funding Platform</h1>
            <p class="lead">Empowering developing economies through strategic infrastructure investment</p>
            <div class="divider mx-auto" style="width: 100px; height: 3px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 20px auto;"></div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-lg">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-bullseye fa-3x" style="color: #667eea;"></i>
                    </div>
                    <h3 class="text-center mb-3">Our Mission</h3>
                    <p class="text-muted">To bridge the infrastructure gap in developing economies by connecting funders with innovative projects that drive industrial growth, create jobs, and improve living standards.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-lg">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <i class="fas fa-eye fa-3x" style="color: #764ba2;"></i>
                    </div>
                    <h3 class="text-center mb-3">Our Vision</h3>
                    <p class="text-muted">A world where every community has access to modern infrastructure that enables sustainable industrial development and economic prosperity.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- The Problem Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">The Infrastructure Challenge</h2>
                    <p class="lead text-center mb-0">Developing economies lose up to 2-3% of GDP annually due to inadequate infrastructure, limiting industrial productivity and economic growth.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">By The Numbers</h2>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x mb-3" style="color: #667eea;"></i>
                    <h3 class="display-4">$1T+</h3>
                    <p class="text-muted">Annual Infrastructure Gap</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-factory fa-3x mb-3" style="color: #667eea;"></i>
                    <h3 class="display-4">40%</h3>
                    <p class="text-muted">Productivity Loss</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-users fa-3x mb-3" style="color: #667eea;"></i>
                    <h3 class="display-4">2.5B</h3>
                    <p class="text-muted">People Affected</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="fas fa-road fa-3x mb-3" style="color: #667eea;"></i>
                    <h3 class="display-4">60%</h3>
                    <p class="text-muted">Roads Unpaved</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How We Help -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">How We Make a Difference</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-handshake fa-2x" style="color: #667eea;"></i>
                    </div>
                    <h4>Connect Funders</h4>
                    <p class="text-muted">Bridge the gap between investors and infrastructure projects needing capital.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-check-circle fa-2x" style="color: #667eea;"></i>
                    </div>
                    <h4>Verify Projects</h4>
                    <p class="text-muted">Rigorous due diligence to ensure funded projects are viable and impactful.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3">
                        <i class="fas fa-chart-bar fa-2x" style="color: #667eea;"></i>
                    </div>
                    <h4>Track Impact</h4>
                    <p class="text-muted">Monitor and report on the economic and social impact of every funded project.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Our Leadership</h2>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <img src="https://via.placeholder.com/120" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;" alt="Team Member">
                    <h5>Dr. Sarah Johnson</h5>
                    <p class="text-muted small">CEO & Founder</p>
                    <p class="small">20+ years in development economics</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <img src="https://via.placeholder.com/120" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;" alt="Team Member">
                    <h5>Michael Chen</h5>
                    <p class="text-muted small">Chief Investment Officer</p>
                    <p class="small">Former World Bank Infrastructure Lead</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <img src="https://via.placeholder.com/120" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;" alt="Team Member">
                    <h5>Dr. Amina Okafor</h5>
                    <p class="text-muted small">Director of Research</p>
                    <p class="small">PhD in Infrastructure Economics</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body">
                    <img src="https://via.placeholder.com/120" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;" alt="Team Member">
                    <h5>Carlos Rodriguez</h5>
                    <p class="text-muted small">Operations Director</p>
                    <p class="small">Infrastructure Project Management Expert</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row">
        <div class="col-12 text-center">
            <div class="card border-0 shadow-lg bg-dark text-white">
                <div class="card-body p-5">
                    <h3>Ready to Make an Impact?</h3>
                    <p class="mb-4">Join us in bridging the infrastructure gap and transforming developing economies.</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="user/dashboard.php" class="btn btn-primary btn-lg">Go to Dashboard</a>
                    <?php else: ?>
                        <a href="register-user.php" class="btn btn-primary btn-lg">Get Started Today</a>
                        <a href="login.php" class="btn btn-outline-light btn-lg ms-2">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>