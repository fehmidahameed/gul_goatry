<!-- ===== CONTACT SECTION ===== -->
<section class="contact-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Contact Us</h2>
            <p class="text-muted">Get in touch with us for any inquiries</p>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt text-primary me-2"></i> Our Location</h5>
                        <p class="text-muted">123 Farm Road, Punjab, Pakistan</p>
                        
                        <hr>
                        
                        <h5 class="fw-bold mb-3"><i class="fas fa-phone text-primary me-2"></i> Phone</h5>
                        <p class="text-muted">+92 300 0000000</p>
                        
                        <hr>
                        
                        <h5 class="fw-bold mb-3"><i class="fas fa-envelope text-primary me-2"></i> Email</h5>
                        <p class="text-muted">info@gulgoatry.com</p>
                        
                        <hr>
                        
                        <h5 class="fw-bold mb-3"><i class="fas fa-clock text-primary me-2"></i> Working Hours</h5>
                        <p class="text-muted">Mon-Sat: 8:00 AM - 6:00 PM</p>
                        <p class="text-muted">Sunday: Closed</p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Send Us a Message</h5>
                        <p class="text-muted">We'll get back to you as soon as possible.</p>
                        
                        <?= form_open('index.php/welcome/contact', ['class' => 'mt-3']) ?>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter your name" value="<?= set_value('name') ?>" required>
                                    <?= form_error('name', '<small class="text-danger">', '</small>') ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Your Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter your email" value="<?= set_value('email') ?>" required>
                                    <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Subject</label>
                                <input type="text" class="form-control" name="subject" placeholder="Enter subject" value="<?= set_value('subject') ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="message" rows="5" placeholder="Type your message here..." required><?= set_value('message') ?></textarea>
                                <?= form_error('message', '<small class="text-danger">', '</small>') ?>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i> Send Message
                            </button>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .form-control:focus {
        border-color: #4B49AC;
        box-shadow: 0 0 0 3px rgba(75, 73, 172, 0.1);
    }
</style>