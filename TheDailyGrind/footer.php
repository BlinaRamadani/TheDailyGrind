<footer class="dg-footer">
  <div class="dg-footer-content">

    <div class="footer-group">
      <!-- Column 1: Company -->
      <div class="footer-column">
        <h3>Company</h3>
        <ul>
          <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
          <li><a href="<?php echo home_url('/aboutus'); ?>">About Us</a></li>
          <li><a href="<?php echo home_url('/contactus'); ?>">Contact Us</a></li>
          <li><a href="<?php echo home_url('/blogs'); ?>">Blogs</a></li>
        </ul>
      </div>

      <!-- Column 2: Help and Support -->
      <div class="footer-column">
        <h3>Help and Support</h3>
        <ul>
          <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
          <li><a href="<?php echo home_url('/how-it-works'); ?>">How It Works</a></li>
          <li><a href="<?php echo home_url('/terms'); ?>">Terms & Conditions</a></li>
          <li><a href="<?php echo home_url('/privacy'); ?>">Privacy Policy</a></li>
        </ul>
      </div>
    </div>
    <br><br>
    <div class="footer-group">
      <!-- Column 3: Contact Info -->
      <div class="footer-column contact-info">
        <h3>Contact Info</h3>
        <p>123 Coffee Street<br>Brew City, BC 12345</p>
        <a href="mailto:hello@thedailygrind.com">thedailygrind@gmail.com</a>
        <a href="tel:+15551234567">+1 (555) 123-4567</a>
      </div>
      <br><br>
      <!-- Column 4: Follow Us -->
      <div class="footer-column">
        <h3>Follow Us On</h3>
        <div class="dg-footer-social">
         <a href="#"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
         <a href="#"><i class="fa-brands fa-instagram"></i> Instagram</a>
         <a href="#"><i class="fa-brands fa-twitter"></i> Twitter</a>
        </div>
      </div>
    </div>
    
  </div>
  
  <div class="dg-footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> TheDailyGrind | All Rights Reserved</p>
  </div>
</footer>

<?php wp_footer(); ?> <!-- THIS LINE IS MANDATORY -->
</body>
</html>
