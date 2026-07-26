  <!-- ==========================================================================
       13. Footer
       ========================================================================== -->
       <?php

       $footer = get_field('footer','option');
       ?>
  <footer class="main-footer" id="contact">
    <div class="container">
      <div class="row align-items-center">
        <!-- Logo & Contact Info -->
        <div class="col-lg-6 col-md-7 mb-4 mb-md-0">
          <img src="<?php echo $footer['footer_logo']['url']; ?>" alt="University of Aberdeen Logo" class="footer-logo">
          <p class="footer-address">
            <?php echo $footer['footer_address']; ?>
          </p>
          <a href="https://www.abdn.ac.uk" target="_blank" rel="noopener noreferrer" class="footer-contact-link">
           <?php echo $footer['footer_phone']; ?>
          </a>
        </div>

        <!-- Social Media Icons -->
        <div class="col-lg-6 col-md-5">
           <div class="footer-social">
            <h4 style="text-align : right; color : white">Connect With Us</h4>
          <div class="footer-social-icons">
            <a href="<?php echo $footer['twitter_link']; ?>" class="social-icon" aria-label="Twitter X"><i class="bi bi-twitter-x"></i></a>
            <a href="<?php echo $footer['instagram_link']; ?>" class="social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="<?php echo $footer['linkdin_link']; ?>" class="social-icon" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          </div>
          </div>
        </div>
      </div>

      <!-- Copyright Bar -->
      <div class="footer-bottom">
        <?php $copyright_text  = $footer['copyright_text'] ?? '© University of Aberdeen'; ?>
        <p class="copyright-text"><?php echo esc_html( $copyright_text ); ?></p>
      </div>
    </div>
  </footer>

  <!-- Lead Generation Modal Popup -->
  <div id="leadModal" class="lead-modal">
    <div class="lead-modal-backdrop"></div>
    <div class="lead-modal-content">
      <span class="lead-modal-close" id="leadModalClose">&times;</span>
      <h3 class="lead-modal-title">Register your interest</h3>
      
      <!-- Lead Form -->
      <form id="leadForm" class="lead-form" method="POST">
        <input type="hidden" name="action" value="submit_lead_form">
        
        <div class="form-row">
          <div class="form-group col-12">
            <label for="enquiry_as">I am enquiring as <span class="required">*</span></label>
            <select name="enquiry_as" id="enquiry_as" required>
              <option value="" disabled selected>Select an option</option>
              <option value="Student">Student</option>
              <option value="Parent">Parent</option>
              <option value="Agent">Agent</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
        
        <div class="form-row split-row">
          <div class="form-group col-6">
            <label for="level_interest">Level of interest <span class="required">*</span></label>
            <select name="level_interest" id="level_interest" required>
              <option value="" disabled selected>Select an option</option>
              <option value="Undergraduate">Undergraduate</option>
              <option value="Postgraduate">Postgraduate</option>
              <option value="Research">Research</option>
              <option value="Professional">Professional</option>
            </select>
          </div>
          <div class="form-group col-6">
            <label for="programme">Programme of interest <span class="required">*</span></label>
            <select name="programme" id="programme" required>
              <option value="" disabled selected>Select an option</option>
              <option value="Business & Management">Business & Management</option>
              <option value="Computer Science">Computer Science</option>
              <option value="Engineering">Engineering</option>
              <option value="Law">Law</option>
              <option value="Liberal Arts">Liberal Arts</option>
              <option value="Medicine">Medicine</option>
              <option value="Science">Science</option>
            </select>
          </div>
        </div>
        
        <div class="form-row split-row">
          <div class="form-group col-6">
            <label for="first_name">First name <span class="required">*</span></label>
            <input type="text" name="first_name" id="first_name" placeholder="First name" required>
          </div>
          <div class="form-group col-6">
            <label for="last_name">Last name <span class="required">*</span></label>
            <input type="text" name="last_name" id="last_name" placeholder="Last name" required>
          </div>
        </div>
        
        <div class="form-row split-row">
          <div class="form-group col-6">
            <label for="country">Country <span class="required">*</span></label>
            <select name="country" id="country" required>
              <option value="" disabled selected>Select an option</option>
              <option value="India">India</option>
              <option value="United Kingdom">United Kingdom</option>
              <option value="United States">United States</option>
              <option value="Canada">Canada</option>
              <option value="Australia">Australia</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="form-group col-6">
            <label for="city">City <span class="required">*</span></label>
            <select name="city" id="city" required>
              <option value="" disabled selected>Select an option</option>
              <option value="Mumbai">Mumbai</option>
              <option value="Delhi">Delhi</option>
              <option value="Bangalore">Bangalore</option>
              <option value="Pune">Pune</option>
              <option value="Chennai">Chennai</option>
              <option value="Kolkata">Kolkata</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
        
        <div class="form-row split-row">
          <div class="form-group col-6">
            <label for="phone">Phone number <span class="required">*</span></label>
            <input type="tel" name="phone" id="phone" value="+91" placeholder="+91" required>
          </div>
          <div class="form-group col-6">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" name="email" id="email" placeholder="Email" required>
          </div>
        </div>
        
        <p class="form-disclaimer">
          By clicking the button below, you agree to receive communications via Email/Call/WhatsApp/SMS about this academic program and other academic programs from University of Aberdeen or its trusted third-party partners and service providers. <a href="#" class="privacy-link">Privacy Policy</a>
        </p>
        
        <button type="submit" class="btn-submit" id="leadSubmitBtn">Submit</button>
      </form>
      
      <!-- Thank you message container (initially hidden) -->
      <div id="thankYouMessage" class="thank-you-box" style="display: none;">
        <div class="thank-you-alert">
          <i class="bi bi-check-circle-fill thank-you-icon"></i>
          <div class="thank-you-text">
            <span class="thank-you-title">Thank you for registering your interest</span>
            <p class="thank-you-desc">We'll send you helpful information and updates about this programme, the application process, and more.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>
</html>