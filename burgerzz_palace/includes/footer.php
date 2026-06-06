</div> <!-- End content-wrapper -->

<!-- Footer Section -->
<footer class="main-footer">
    <div class="footer-grid">
        <!-- Brand Info Widget -->
        <div class="footer-widget brand-info">
            <h3 class="footer-title">Burgerzz Palace</h3>
            <p> Lahore's premier fast-food destination, serving gourmet hand-crafted burgers, stone-fired pizza sensation, crispiest wings, and legendary loaded fries since 2018.</p>
            <div class="social-icons">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
            </div>
        </div>
        
        <!-- Operating Hours widget -->
        <div class="footer-widget operational-hours">
            <h3 class="footer-title">Opening Hours</h3>
            <ul class="hours-list">
                <li><span>Monday - Friday</span> <span>12:00 PM - 12:00 AM</span></li>
                <li><span>Saturday - Sunday</span> <span>12:00 PM - 02:00 AM</span></li>
                <li><span>Home Delivery</span> <span>12:30 PM - 11:30 PM</span></li>
            </ul>
        </div>
        
        <!-- Delivery contact channels widget -->
        <div class="footer-widget quick-contact">
            <h3 class="footer-title">Food Hotline</h3>
            <div class="contact-card">
                <p class="phone-link"><i class="fa-solid fa-phone-volume"></i> 0300-1234567</p>
                <p class="email-link"><i class="fa-solid fa-envelope"></i> info@burgerzzpalace.com</p>
                <p class="address-text"><i class="fa-solid fa-location-dot"></i> Main Food Street, Lahore, Pakistan</p>
            </div>
        </div>
    </div>
    
    <!-- Footer Credits -->
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Burgerzz Palace. All Rights Reserved. Fresh Ingredients. Fast Execution.</p>
    </div>
</footer>

<!-- JavaScript drawer toggle handler -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const mobileToggle = document.getElementById("mobileNavToggle");
    const navbar = document.getElementById("mainNavbar");
    const toggleIcon = document.getElementById("toggleIcon");
    
    if (mobileToggle && navbar) {
        mobileToggle.addEventListener("click", function() {
            navbar.classList.toggle("open");
            if (navbar.classList.contains("open")) {
                toggleIcon.className = "fa-solid fa-xmark";
            } else {
                toggleIcon.className = "fa-solid fa-bars";
            }
        });
    }
});
</script>
</body>
</html>
