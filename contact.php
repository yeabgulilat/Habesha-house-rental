<?php
require_once 'includes/config.php';

$message = '';
$error = '';

if ($_POST) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message_text = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // In a real application, you would send an email or store in database
        $message = 'Thank you for your message! We will get back to you within 24 hours.';
    }
}

$page_title = 'Contact Us';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-envelope"></i> Contact Us</h1>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        <!-- Contact Form -->
        <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <h2 style="color: var(--primary-color); margin-bottom: 20px;">Send us a Message</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-control" 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <select id="subject" name="subject" class="form-control" required>
                        <option value="">Select a subject</option>
                        <option value="General Inquiry">General Inquiry</option>
                        <option value="Property Listing">Property Listing Question</option>
                        <option value="Technical Support">Technical Support</option>
                        <option value="Account Issues">Account Issues</option>
                        <option value="Partnership">Partnership Opportunity</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" class="form-control" rows="6" 
                              placeholder="Please describe your inquiry in detail..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>

        <!-- Contact Information -->
        <div>
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h2 style="color: var(--primary-color); margin-bottom: 30px;">Get in Touch</h2>
                
                <div style="margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--primary-color); border-radius: 50%; 
                                   display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-map-marker-alt" style="color: white; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: var(--primary-color);">Office Address</h4>
                            <p style="margin: 0; color: #666;">Addis Ababa, Ethiopia<br>Bole Sub City, Woreda 03</p>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--secondary-color); border-radius: 50%; 
                                   display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-phone" style="color: white; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: var(--primary-color);">Phone Number</h4>
                            <p style="margin: 0; color: #666;">+251 911 123 456<br>+251 911 654 321</p>
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 50px; height: 50px; background: var(--accent-color); border-radius: 50%; 
                                   display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope" style="color: white; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: var(--primary-color);">Email Address</h4>
                            <p style="margin: 0; color: #666;">info@habeshahouse.com<br>support@habeshahouse.com</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #28a745; border-radius: 50%; 
                                   display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clock" style="color: white; font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: var(--primary-color);">Business Hours</h4>
                            <p style="margin: 0; color: #666;">Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 4:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background: var(--primary-color); color: white; padding: 30px; border-radius: 15px; text-align: center;">
                <h3 style="margin-bottom: 15px;">Need Immediate Help?</h3>
                <p style="margin-bottom: 20px; opacity: 0.9;">For urgent matters, please call us directly or visit our office during business hours.</p>
                <a href="tel:+251911123456" class="btn" style="background: white; color: var(--primary-color); padding: 12px 25px;">
                    <i class="fas fa-phone"></i> Call Now
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .container > div:nth-child(2) {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>