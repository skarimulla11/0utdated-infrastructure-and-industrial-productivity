</main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-hand-holding-usd text-primary"></i> 
                        Funding Platform
                    </h5>
                    <p class="text-muted small">Connecting dreamers with funders to bridge the infrastructure gap in developing economies and drive sustainable industrial growth.</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3 social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3 social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3 social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-white me-3 social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="mb-3 text-uppercase fw-bold">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none footer-link">Home</a></li>
                        <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none footer-link">About Us</a></li>
                        <li class="mb-2"><a href="problem.php" class="text-muted text-decoration-none footer-link">The Problem</a></li>
                        <li class="mb-2"><a href="statistics.php" class="text-muted text-decoration-none footer-link">Statistics</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-muted text-decoration-none footer-link">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="mb-3 text-uppercase fw-bold">For Users</h6>
                    <ul class="list-unstyled">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="mb-2"><a href="user/dashboard.php" class="text-muted text-decoration-none footer-link">Dashboard</a></li>
                            <li class="mb-2"><a href="user/apply-funding.php" class="text-muted text-decoration-none footer-link">Apply for Funding</a></li>
                            <li class="mb-2"><a href="user/my-applications.php" class="text-muted text-decoration-none footer-link">My Applications</a></li>
                            <li class="mb-2"><a href="user/profile.php" class="text-muted text-decoration-none footer-link">Profile Settings</a></li>
                        <?php else: ?>
                            <li class="mb-2"><a href="register-user.php" class="text-muted text-decoration-none footer-link">Apply for Funding</a></li>
                            <li class="mb-2"><a href="login.php" class="text-muted text-decoration-none footer-link">Login to Account</a></li>
                            <li class="mb-2"><a href="register-user.php" class="text-muted text-decoration-none footer-link">Create Account</a></li>
                            <li class="mb-2"><a href="#" class="text-muted text-decoration-none footer-link">Funding Guidelines</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="mb-3 text-uppercase fw-bold">Contact Info</h6>
                    <ul class="list-unstyled text-muted small">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i> 
                            123 Development Way, New York, NY 10001
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2 text-primary"></i> 
                            +1 (555) 123-4567
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2 text-primary"></i> 
                            <a href="mailto:info@fundingplatform.com" class="text-muted text-decoration-none">info@fundingplatform.com</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock me-2 text-primary"></i> 
                            Mon-Fri: 9:00 AM - 6:00 PM
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="bg-secondary my-3">
            
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-muted small mb-0">
                        &copy; <?php echo date('Y'); ?> Funding Platform. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-muted small mb-0">
                        <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                        <a href="#" class="text-muted text-decoration-none me-3">Terms of Service</a>
                        <a href="#" class="text-muted text-decoration-none">Cookie Policy</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
    
    <!-- Additional Styles -->
    <style>
        .footer-link {
            transition: all 0.3s ease;
            display: inline-block;
        }
        .footer-link:hover {
            color: #667eea !important;
            transform: translateX(5px);
        }
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }
        .social-icon:hover {
            background: #667eea;
            transform: translateY(-3px);
        }
        footer hr {
            opacity: 0.2;
        }
        @media (max-width: 768px) {
            footer .text-md-end {
                text-align: center !important;
                margin-top: 10px;
            }
        }
    </style>
</body>
</html>