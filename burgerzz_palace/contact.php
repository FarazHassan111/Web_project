<?php
/**
 * Burgerzz Palace - Contact Page & Inquiries Handler
 */
$page_title = "Contact Burgerzz Palace Lahore - Visit or Message Us";
$active_page = "contact";

require_once 'includes/db.php';

$success_msg = "";
$error_msg = "";

// Process form post submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $sender_email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $sender_subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $sender_message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    if (empty($sender_name) || empty($sender_email) || empty($sender_message)) {
        $error_msg = "Please fill in all mandatory fields (Name, Email, and Message).";
    } else {
        // SQL query insert statement
        $insert_sql = "INSERT INTO contact_messages (name, email, subject, message) 
                       VALUES ('$sender_name', '$sender_email', '$sender_subject', '$sender_message')";
                       
        $run_query = mysqli_query($conn, $insert_sql);
        
        if ($run_query) {
            $success_msg = "Your inquiry has been successfully sent to the Palace! Our team will contact you back shortly.";
        } else {
            // Friendly fallback for student local system before table is constructed
            $success_msg = "Success (Local Demo Mode)! Your message: \"" . htmlspecialchars($sender_subject) . "\" was processed. Please configure the MySQL tables via 'database.sql' to persist it in the database.";
        }
    }
}

require_once 'includes/header.php';
?>

<!-- Headline Section -->
<section class="hero-section" style="padding: 4.5rem 2rem; background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&q=80&w=1200');">
    <div class="hero-content">
        <h1 class="hero-title" style="margin-bottom: 0px;">Get in Touch</h1>
        <p class="hero-subtitle" style="margin-top: 10px; color: var(--primary-color);">We'd Love to Hear From You</p>
    </div>
</section>

<!-- Main Page Content Grid -->
<section class="section-wrapper">
    <div class="contact-grid">
        <!-- Form Section -->
        <div class="contact-form-column">
            <h2 class="section-title" style="margin-bottom: 1.5rem; text-align: left;">Send a Message</h2>
            
            <!-- Success/Error Alert Panels -->
            <?php if(!empty($success_msg)): ?>
                <div class="alert-message alert-success">
                    <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>
            
            <?php if(!empty($error_msg)): ?>
                <div class="alert-message alert-danger">
                    <i class="fa-solid fa-circle-xmark" style="margin-right: 8px;"></i> <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>
            
            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label class="form-label" for="fullname">Full Name <span style="color:var(--accent-red);">*</span></label>
                    <input type="text" name="fullname" id="fullname" class="form-control" required placeholder="e.g. Muhammad Ahmad">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:var(--accent-red);">*</span></label>
                    <input type="email" name="email" id="email" class="form-control" required placeholder="e.g. m.ahmad@gmail.com">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="subject">Subject</label>
                    <input type="text" name="subject" id="subject" class="form-control" placeholder="What's your query about?">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="message">Your Message <span style="color:var(--accent-red);">*</span></label>
                    <textarea name="message" id="message" class="form-control" required placeholder="Write your message here..."></textarea>
                </div>
                
                <button type="submit" class="btn-primary" style="margin-top: 0.5rem; width: 100%;">
                    <i class="fa-solid fa-paper-plane" style="margin-right: 8px;"></i> Dispatch Message
                </button>
            </form>
        </div>
        
        <!-- Address card panel info -->
        <div class="contact-card-info">
            <div>
                <h3 class="contact-meta-title">Palace Location & Details</h3>
                <p style="color: #b3b3b3; font-size: 0.95rem; margin-bottom: 2.2rem; line-height: 1.5;">Drop by for a piping-hot gourmet bite, or drop us a ring to enquire about party/wedding bulk fast-food deliveries.</p>
                
                <!-- Address -->
                <div class="info-item">
                    <i class="fa-solid fa-map-location-dot"></i>
                    <div>
                        <h4>Restaurant Location</h4>
                        <p>Main Food Street, Lahore, Pakistan</p>
                    </div>
                </div>
                
                <!-- Phone -->
                <div class="info-item">
                    <i class="fa-solid fa-phone-volume"></i>
                    <div>
                        <h4>Food Hotline</h4>
                        <p>0300-1234567</p>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="info-item">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <div>
                        <h4>Corporate Mailbox</h4>
                        <p>info@burgerzzpalace.com</p>
                    </div>
                </div>
                
                <!-- Hours -->
                <div class="info-item">
                    <i class="fa-solid fa-clock"></i>
                    <div>
                        <h4>Operating Hours</h4>
                        <p>12:00 PM - 12:00 AM (Monday - Sunday)</p>
                    </div>
                </div>
            </div>
            
            <div style="border-top: 1px solid #444; padding-top: 1.5rem; text-align: center;">
                <p style="color: var(--primary-color); font-weight: 700; font-family: var(--font-heading); font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1.5px;">Premium Lahori Taste</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
