<?php
session_start();
$page_title = 'Home - Funding Platform';
require_once 'includes/header.php';
?>

<!-- Hero Section with Parallax Effect -->
<div class="hero-section" style="position: relative; background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(59, 130, 246, 0.9), rgba(245, 158, 11, 0.9), rgba(139, 92, 246, 0.9)); background-size: 400% 400%; min-height: 600px; display: flex; align-items: center; animation: gradientBG 8s ease infinite; overflow: hidden;">
    
    <!-- Animated background particles -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden;">
        <div style="position: absolute; width: 100%; height: 100%; background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 2px, transparent 2px); background-size: 50px 50px; animation: floatParticles 20s linear infinite;"></div>
        <div style="position: absolute; width: 100%; height: 100%; background: radial-gradient(circle at 80% 80%, rgba(255,255,255,0.08) 1px, transparent 1px); background-size: 30px 30px; animation: floatParticles 15s linear infinite reverse;"></div>
    </div>
    
    <div class="container text-center py-5" style="position: relative; z-index: 2;">
        <img src="assets/images/logo.svg" alt="Logo" height="80" onerror="this.style.display='none'" style="animation: bounceIn 1s ease-out;">
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Welcome message for logged in users -->
            <h1 class="display-4 mt-3" style="color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); animation: slideInLeft 0.8s ease-out;">
                Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!
                <span style="display: inline-block; animation: wave 1s ease-in-out infinite;">👋</span>
            </h1>
            <p class="lead" style="color: rgba(255,255,255,0.95); animation: slideInRight 0.8s ease-out;">We're glad to see you again. Ready to make an impact?</p>
            <div class="mt-4" style="animation: fadeInUp 1s ease-out;">
                <a href="user/dashboard.php" class="btn btn-primary btn-lg" style="margin: 0 10px; transform: scale(1); transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
                <a href="logout.php" class="btn btn-outline-light btn-lg" style="margin: 0 10px; transition: all 0.3s;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        <?php else: ?>
            <!-- Welcome message for guests -->
            <h1 class="display-4 mt-3" style="color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.2); animation: slideInLeft 0.8s ease-out;">
                Welcome to Funding Platform
            </h1>
            <p class="lead" style="color: rgba(255,255,255,0.95); animation: slideInRight 0.8s ease-out;">Connecting dreamers with funders to bridge infrastructure gaps</p>
            <div class="mt-4" style="animation: fadeInUp 1s ease-out;">
                <a href="register-user.php" class="btn btn-primary btn-lg" style="margin: 0 10px; transform: scale(1); transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <i class="fas fa-user-plus"></i> Get Started
                </a>
                <a href="login.php" class="btn btn-outline-light btn-lg" style="margin: 0 10px; transition: all 0.3s;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="container my-5">
    <!-- Feature Cards with Hover Effects -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100" style="border: none; background: linear-gradient(135deg, #ffffff, #f8fafc); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer;">
                <div class="card-body">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); transition: all 0.3s;">
                        <i class="fas fa-user fa-2x" style="color: white;"></i>
                    </div>
                    <h3 class="mt-3" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">For Users</h3>
                    <p class="text-muted">Submit funding requests and track your applications in real-time with our easy-to-use platform.</p>
                    <div class="progress mb-3" style="height: 5px;">
                        <div class="progress-bar bg-success" style="width: 75%;"></div>
                    </div>
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_type'] == 'user'): ?>
                        <a href="user/apply-funding.php" class="btn btn-primary mt-2" style="border-radius: 50px; padding: 10px 30px;">
                            <i class="fas fa-paper-plane"></i> Apply Now
                        </a>
                    <?php else: ?>
                        <a href="register-user.php" class="btn btn-outline-success mt-2" style="border-radius: 50px; padding: 10px 30px;">
                            <i class="fas fa-user-plus"></i> Join Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100" style="border: none; background: linear-gradient(135deg, #ffffff, #f8fafc); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer;">
                <div class="card-body">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); transition: all 0.3s;">
                        <i class="fas fa-building fa-2x" style="color: white;"></i>
                    </div>
                    <h3 class="mt-3" style="background: linear-gradient(135deg, #3b82f6, #2563eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">For Government</h3>
                    <p class="text-muted">Manage funding programs, review applications, and allocate resources efficiently.</p>
                    <div class="progress mb-3" style="height: 5px;">
                        <div class="progress-bar bg-info" style="width: 85%;"></div>
                    </div>
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_type'] == 'government'): ?>
                        <a href="government/dashboard.php" class="btn btn-info mt-2" style="border-radius: 50px; padding: 10px 30px; color: white;">
                            <i class="fas fa-chart-line"></i> Manage Programs
                        </a>
                    <?php else: ?>
                        <a href="register-government.php" class="btn btn-outline-info mt-2" style="border-radius: 50px; padding: 10px 30px;">
                            <i class="fas fa-building"></i> Register as Government
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100" style="border: none; background: linear-gradient(135deg, #ffffff, #f8fafc); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer;">
                <div class="card-body">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3); transition: all 0.3s;">
                        <i class="fas fa-chart-line fa-2x" style="color: white;"></i>
                    </div>
                    <h3 class="mt-3" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">100% Transparent</h3>
                    <p class="text-muted">Track every transaction and allocation with complete transparency and real-time updates.</p>
                    <div class="progress mb-3" style="height: 5px;">
                        <div class="progress-bar bg-purple" style="width: 95%; background: linear-gradient(135deg, #8b5cf6, #7c3aed);"></div>
                    </div>
                    <a href="statistics.php" class="btn btn-outline-purple mt-2" style="border-radius: 50px; padding: 10px 30px; border-color: #8b5cf6; color: #8b5cf6;">
                        <i class="fas fa-chart-bar"></i> View Statistics
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Counter Section -->
<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4">
                    <i class="fas fa-dollar-sign fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="2500000">0</h2>
                    <p class="mb-0">Funding Disbursed</p>
                    <small>$2.5M+ Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4">
                    <i class="fas fa-project-diagram fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="150">0</h2>
                    <p class="mb-0">Projects Funded</p>
                    <small>150+ Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4">
                    <i class="fas fa-users fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="50000">0</h2>
                    <p class="mb-0">Lives Impacted</p>
                    <small>50K+ Beneficiaries</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border-radius: 20px; overflow: hidden;">
                <div class="card-body p-4">
                    <i class="fas fa-handshake fa-3x mb-3"></i>
                    <h2 class="display-4 fw-bold counter" data-target="25">0</h2>
                    <p class="mb-0">Partners</p>
                    <small>25+ Organizations</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div class="container my-5">
    <h2 class="text-center mb-5" style="background: linear-gradient(135deg, #10b981, #3b82f6, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2.5rem;">
        How It Works
    </h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 border-0 shadow-lg" style="transition: all 0.3s;">
                <div class="card-body p-4">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; position: relative;">
                        <span style="position: absolute; top: -10px; right: -10px; background: #f59e0b; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">1</span>
                        <i class="fas fa-user-plus fa-2x" style="color: white;"></i>
                    </div>
                    <h4>Create Account</h4>
                    <p class="text-muted">Sign up as an individual seeking funding or as a government organization in minutes.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 border-0 shadow-lg" style="transition: all 0.3s;">
                <div class="card-body p-4">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; position: relative;">
                        <span style="position: absolute; top: -10px; right: -10px; background: #f59e0b; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">2</span>
                        <i class="fas fa-file-alt fa-2x" style="color: white;"></i>
                    </div>
                    <h4>Submit Application</h4>
                    <p class="text-muted">Submit your funding request with detailed project information and budget breakdown.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 border-0 shadow-lg" style="transition: all 0.3s;">
                <div class="card-body p-4">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; position: relative;">
                        <span style="position: absolute; top: -10px; right: -10px; background: #f59e0b; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">3</span>
                        <i class="fas fa-check-circle fa-2x" style="color: white;"></i>
                    </div>
                    <h4>Get Funded</h4>
                    <p class="text-muted">Receive funding approval and track your project's impact in real-time.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="container my-5">
    <h2 class="text-center mb-5" style="background: linear-gradient(135deg, #10b981, #3b82f6, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 2.5rem;">
        What Our Users Say
    </h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #ffffff, #f8fafc);">
                <div class="card-body p-4">
                    <i class="fas fa-quote-left fa-2x mb-3" style="color: #10b981;"></i>
                    <p class="text-muted">"This platform transformed our community project. The funding process was transparent and efficient."</p>
                    <div class="d-flex align-items-center mt-3">
                        <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="User" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px;">
                        <div>
                            <h6 class="mb-0">Sarah Johnson</h6>
                            <small class="text-muted">Project Leader</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #ffffff, #f8fafc);">
                <div class="card-body p-4">
                    <i class="fas fa-quote-left fa-2x mb-3" style="color: #3b82f6;"></i>
                    <p class="text-muted">"As a government officer, I can easily review and approve funding requests. Great platform!"</p>
                    <div class="d-flex align-items-center mt-3">
                        <img src="https://randomuser.me/api/portraits/men/2.jpg" alt="User" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px;">
                        <div>
                            <h6 class="mb-0">Michael Chen</h6>
                            <small class="text-muted">Government Official</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #ffffff, #f8fafc);">
                <div class="card-body p-4">
                    <i class="fas fa-quote-left fa-2x mb-3" style="color: #8b5cf6;"></i>
                    <p class="text-muted">"The transparency and tracking features gave us confidence in the funding process. Highly recommended!"</p>
                    <div class="d-flex align-items-center mt-3">
                        <img src="https://randomuser.me/api/portraits/women/3.jpg" alt="User" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px;">
                        <div>
                            <h6 class="mb-0">Dr. Amina Okafor</h6>
                            <small class="text-muted">NGO Director</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Section -->
<div class="container my-5">
    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; overflow: hidden;">
        <div class="card-body p-5 text-center">
            <h2 class="mb-3" style="color: white;">Ready to Make a Difference?</h2>
            <p class="lead mb-4">Join thousands of others who are already using our platform to fund impactful projects.</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register-user.php" class="btn btn-light btn-lg me-3" style="border-radius: 50px; padding: 12px 40px;">
                    <i class="fas fa-user-plus"></i> Get Started Today
                </a>
                <a href="problem.php" class="btn btn-outline-light btn-lg" style="border-radius: 50px; padding: 12px 40px;">
                    <i class="fas fa-info-circle"></i> Learn More
                </a>
            <?php else: ?>
                <a href="user/dashboard.php" class="btn btn-light btn-lg me-3" style="border-radius: 50px; padding: 12px 40px;">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
                <a href="user/apply-funding.php" class="btn btn-outline-light btn-lg" style="border-radius: 50px; padding: 12px 40px;">
                    <i class="fas fa-paper-plane"></i> Apply for Funding
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- CSS Animations -->
<style>
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    @keyframes floatParticles {
        0% { transform: translate(0, 0); }
        100% { transform: translate(100px, 100px); }
    }
    
    @keyframes bounceIn {
        0% { opacity: 0; transform: scale(0.3); }
        50% { opacity: 1; transform: scale(1.05); }
        70% { transform: scale(0.9); }
        100% { transform: scale(1); }
    }
    
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes wave {
        0% { transform: rotate(0deg); }
        20% { transform: rotate(15deg); }
        40% { transform: rotate(-10deg); }
        60% { transform: rotate(5deg); }
        80% { transform: rotate(-5deg); }
        100% { transform: rotate(0deg); }
    }
    
    .card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .counter {
        transition: all 0.3s;
    }
</style>

<!-- Counter Animation Script -->
<script>
    // Counter animation for statistics
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                if (target >= 1000000) {
                    element.textContent = '$' + (target / 1000000).toFixed(1) + 'M';
                } else {
                    element.textContent = Math.floor(target).toLocaleString();
                }
                clearInterval(timer);
            } else {
                if (target >= 1000000) {
                    element.textContent = '$' + (current / 1000000).toFixed(1) + 'M';
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
            }
        }, 30);
    }
    
    // Intersection Observer for counters
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const target = parseInt(element.getAttribute('data-target'));
                animateCounter(element, target);
                observer.unobserve(element);
            }
        });
    }, { threshold: 0.5 });
    
    document.querySelectorAll('.counter').forEach(counter => {
        observer.observe(counter);
    });
    
    // Card hover effect for feature cards
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
        });
    });
    
    // Animate buttons on click
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>