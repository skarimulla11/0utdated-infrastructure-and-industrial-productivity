<?php
session_start();
$page_title = 'Infrastructure Statistics - Funding Platform';
require_once 'includes/header.php';
?>

<div class="container my-5">
    <!-- Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 mb-3">Infrastructure & Productivity Statistics</h1>
            <p class="lead">Data-driven insights on infrastructure gaps in developing economies</p>
            <div class="divider mx-auto" style="width: 100px; height: 3px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 20px auto;"></div>
        </div>
    </div>

    <!-- Global Impact Stats -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Global Infrastructure Impact</h2>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-lg h-100">
                <div class="card-body">
                    <i class="fas fa-dollar-sign fa-3x mb-3" style="color: #28a745;"></i>
                    <div class="display-4 fw-bold text-success" data-target="15">0</div>
                    <p class="text-muted mt-2">Trillion USD Lost Annually</p>
                    <small class="text-muted">Due to poor infrastructure</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-lg h-100">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x mb-3" style="color: #dc3545;"></i>
                    <div class="display-4 fw-bold text-danger" data-target="40">0</div>
                    <p class="text-muted mt-2">% Productivity Loss</p>
                    <small class="text-muted">In developing economies</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-lg h-100">
                <div class="card-body">
                    <i class="fas fa-bolt fa-3x mb-3" style="color: #ffc107;"></i>
                    <div class="display-4 fw-bold text-warning" data-target="30">0</div>
                    <p class="text-muted mt-2">% Energy Access Gap</p>
                    <small class="text-muted">Rural vs Urban areas</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card text-center border-0 shadow-lg h-100">
                <div class="card-body">
                    <i class="fas fa-tachometer-alt fa-3x mb-3" style="color: #17a2b8;"></i>
                    <div class="display-4 fw-bold text-info" data-target="2.5">0</div>
                    <p class="text-muted mt-2">Billion People</p>
                    <small class="text-muted">Without reliable infrastructure</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Regional Breakdown -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Infrastructure Gap by Region</h2>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-body">
                    <canvas id="regionalChart" style="height: 300px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-body">
                    <h4>Key Insights</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-chart-line text-danger me-2"></i>
                            <strong>Sub-Saharan Africa:</strong> Largest infrastructure gap - <strong>$130-170 billion</strong> annually
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-chart-line text-warning me-2"></i>
                            <strong>South Asia:</strong> <strong>40%</strong> of population lacks electricity access
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-chart-line text-info me-2"></i>
                            <strong>Southeast Asia:</strong> Infrastructure investment need: <strong>$3.1 trillion</strong> by 2030
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-chart-line text-success me-2"></i>
                            <strong>Latin America:</strong> <strong>60%</strong> of roads are unpaved
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Sector-Specific Statistics -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Impact by Sector</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent border-0 text-center pt-4">
                    <i class="fas fa-road fa-3x" style="color: #667eea;"></i>
                    <h4 class="mt-2">Transportation</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="fw-bold">Poor Road Conditions</label>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-danger" style="width: 75%">75%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Rural Areas Without Access</label>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-warning" style="width: 60%">60%</div>
                        </div>
                    </div>
                    <p class="text-muted small mt-3">Poor transportation adds 30-50% to production costs</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent border-0 text-center pt-4">
                    <i class="fas fa-bolt fa-3x" style="color: #ffc107;"></i>
                    <h4 class="mt-2">Energy</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="fw-bold">Population Without Electricity</label>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-warning" style="width: 42%">42%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Businesses Face Power Outages</label>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-danger" style="width: 55%">55%</div>
                        </div>
                    </div>
                    <p class="text-muted small mt-3">Annual economic loss: $100+ billion from power outages</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent border-0 text-center pt-4">
                    <i class="fas fa-tint fa-3x" style="color: #17a2b8;"></i>
                    <h4 class="mt-2">Water & Sanitation</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="fw-bold">Without Clean Water Access</label>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-info" style="width: 35%">35%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Without Proper Sanitation</label>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-secondary" style="width: 45%">45%</div>
                        </div>
                    </div>
                    <p class="text-muted small mt-3">$260 billion lost annually due to poor water infrastructure</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Economic Impact Chart -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent">
                    <h3 class="text-center mb-0">GDP Impact from Infrastructure Investment</h3>
                </div>
                <div class="card-body">
                    <canvas id="gdpImpactChart" style="height: 400px;"></canvas>
                    <p class="text-center text-muted mt-3">Every $1 invested in infrastructure returns $2.5-$3.5 in economic growth</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Productivity Loss Table -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-transparent">
                    <h3 class="text-center mb-0">Industrial Productivity Losses by Sector</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Sector</th>
                                    <th>Annual Loss (USD)</th>
                                    <th>% of Output</th>
                                    <th>Primary Cause</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Manufacturing</td>
                                    <td>$245 Billion</td>
                                    <td>35%</td>
                                    <td>Power outages + Logistics</td>
                                </tr>
                                <tr>
                                    <td>Agriculture</td>
                                    <td>$180 Billion</td>
                                    <td>40%</td>
                                    <td>Poor roads + Storage</td>
                                </tr>
                                <tr>
                                    <td>Mining</td>
                                    <td>$95 Billion</td>
                                    <td>25%</td>
                                    <td>Transportation bottlenecks</td>
                                </tr>
                                <tr>
                                    <td>Services</td>
                                    <td>$120 Billion</td>
                                    <td>20%</td>
                                    <td>Internet connectivity gaps</td>
                                </tr>
                                <tr>
                                    <td>Construction</td>
                                    <td>$75 Billion</td>
                                    <td>30%</td>
                                    <td>Supply chain disruptions</td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td><strong>Total</strong></td>
                                    <td colspan="3"><strong>$715 Billion Annual Loss</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row">
        <div class="col-12 text-center">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5">
                    <h3 class="text-white mb-3">Be Part of the Solution</h3>
                    <p class="text-white mb-4">Your investment can help bridge the infrastructure gap and transform developing economies.</p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="user/dashboard.php" class="btn btn-light btn-lg">Start Investing</a>
                    <?php else: ?>
                        <a href="register-user.php" class="btn btn-light btn-lg">Join as Investor</a>
                        <a href="login.php" class="btn btn-outline-light btn-lg ms-2">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Regional Chart
    const ctx1 = document.getElementById('regionalChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ['Sub-Saharan Africa', 'South Asia', 'Southeast Asia', 'Latin America', 'Middle East', 'Eastern Europe'],
            datasets: [{
                label: 'Infrastructure Gap (USD Billions/year)',
                data: [150, 120, 90, 70, 50, 30],
                backgroundColor: 'rgba(102, 126, 234, 0.7)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'USD Billions'
                    }
                }
            }
        }
    });

    // GDP Impact Chart
    const ctx2 = document.getElementById('gdpImpactChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ['Without Investment', 'Basic Investment', 'Moderate Investment', 'Strategic Investment', 'Full Investment'],
            datasets: [{
                label: 'GDP Growth (%)',
                data: [2.5, 4.2, 6.8, 9.5, 12.0],
                borderColor: 'rgba(40, 167, 69, 1)',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'GDP Growth Rate (%)'
                    }
                }
            }
        }
    });

    // Animate counter
    function animateCounter(element, target) {
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current).toLocaleString();
            }
        }, 30);
    }

    // Start counters when in view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const elements = document.querySelectorAll('[data-target]');
                elements.forEach(el => {
                    const target = parseFloat(el.getAttribute('data-target'));
                    animateCounter(el, target);
                });
                observer.disconnect();
            }
        });
    });
    observer.observe(document.querySelector('.display-4'));
</script>

<?php require_once 'includes/footer.php'; ?>