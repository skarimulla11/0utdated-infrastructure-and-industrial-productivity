<?php
session_start();
$page_title = 'Contact Us - Funding Platform';
require_once 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12 text-center mb-5">
            <h1 class="display-4">Contact Us</h1>
            <p class="lead">We'd love to hear from you. Get in touch with our team.</p>
            <div class="divider mx-auto" style="width: 100px; height: 3px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 20px auto;"></div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-body p-4">
                    <h3 class="mb-4">Send us a Message</h3>
                    
                    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Thank you for your message! We'll get back to you soon.
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <select class="form-select" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="Funding Inquiry">Funding Inquiry</option>
                                <option value="Partnership">Partnership Opportunity</option>
                                <option value="Technical Support">Technical Support</option>
                                <option value="General Question">General Question</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-body p-4">
                    <h3 class="mb-4">Get in Touch</h3>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-map-marker-alt text-primary me-2"></i> Our Office</h5>
                        <p class="text-muted">123 Development Way<br>New York, NY 10001<br>United States</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-phone text-primary me-2"></i> Phone Numbers</h5>
                        <p class="text-muted">Main: +1 (555) 123-4567<br>Support: +1 (555) 765-4321</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-envelope text-primary me-2"></i> Email Addresses</h5>
                        <p class="text-muted">General: info@fundingplatform.com<br>Support: support@fundingplatform.com<br>Partnerships: partners@fundingplatform.com</p>
                    </div>
                    
                    <div>
                        <h5><i class="fas fa-clock text-primary me-2"></i> Business Hours</h5>
                        <p class="text-muted">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 2:00 PM<br>Sunday: Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Map Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-0">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1x3024.2219901290355!2d-74.00369368400567!3d40.71312937933058!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316bb6c9e7%3A0x6ba0b8f9b1a8d8a9!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
                        width="100%" 
                        height="400" 
                        style="border:0; border-radius: 15px;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>