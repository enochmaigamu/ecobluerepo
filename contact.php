<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>EcoBlue - Contact Us | Get In Touch</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Fonts: Professional Modern -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ===== GLOBAL STYLES - PROFESSIONAL SOPHISTICATED THEME ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
      background: linear-gradient(135deg, #f0f4f0 0%, #e2ece2 100%);
      color: #1a2e1f;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* Professional Elegant Color System */
    :root {
      --eco-deep: #1a3a2a;
      --eco-primary: #2d6a4f;
      --eco-forest: #2f5e3a;
      --eco-mint: #52b788;
      --eco-light-mint: #74c69d;
      --eco-soft: #95d5b2;
      --eco-cream: #f8f9f5;
      --eco-slate: #2d3e2d;
    }

    /* ===== MODERN NAVBAR - REFINED ===== */
    .top-nav {
      background: rgba(26, 46, 30, 0.96);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(82, 183, 136, 0.4);
      padding: 12px 28px;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 2000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .brand-wrapper {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 1;
      min-width: 0;
      cursor: pointer;
    }

    .top-nav img {
      height: 44px;
      width: 44px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #74c69d;
      transition: all 0.25s;
    }

    .top-nav-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 1rem;
      letter-spacing: -0.2px;
      color: #e8f0e8;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 220px;
    }

    /* HAMBURGER BUTTON */
    .hamburger-container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      background: rgba(82, 183, 136, 0.2);
      padding: 8px 20px;
      border-radius: 40px;
      cursor: pointer;
      transition: all 0.25s ease;
      border: 1px solid rgba(82, 183, 136, 0.4);
    }

    .hamburger-container:hover {
      background: #2d6a4f;
      border-color: #74c69d;
      transform: scale(1.01);
    }

    .hamburger {
      font-size: 1.2rem;
      color: #ffffff;
    }

    .menu-text {
      font-size: 0.85rem;
      font-weight: 600;
      color: #f0f7f0;
      letter-spacing: 0.3px;
    }

    /* SIDE MENU */
    .mobile-menu {
      width: 82%;
      max-width: 320px;
      background: linear-gradient(155deg, #1a3a2a 0%, #0f2a1c 100%);
      height: 100vh;
      position: fixed;
      left: -100%;
      top: 0;
      padding: 100px 20px 30px;
      transition: left 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      z-index: 2500;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.3);
      border-right: 1px solid #52b788;
      overflow-y: auto;
    }

    .mobile-menu.active {
      left: 0;
    }

    .mobile-menu a {
      display: flex;
      align-items: center;
      gap: 14px;
      color: #e8f0e8;
      padding: 12px 20px;
      margin: 4px 0;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.95rem;
      transition: all 0.2s;
      background: rgba(82, 183, 136, 0.08);
      border: 1px solid transparent;
    }

    .mobile-menu a i {
      width: 24px;
      color: #74c69d;
      font-size: 1.1rem;
    }

    .mobile-menu a:hover,
    .mobile-menu a.active {
      background: #2d6a4f;
      color: white;
      transform: translateX(4px);
      border-color: #95d5b2;
    }

    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(4px);
      z-index: 1500;
      cursor: pointer;
    }

    .overlay.active {
      display: block;
    }

    /* MAIN CONTENT */
    main.content {
      margin-top: 80px;
      padding: 40px 24px 48px;
    }

    /* ===== PAGE HEADING ===== */
    .page-heading {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 16px;
      color: #1a3a2a;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      letter-spacing: -0.3px;
    }

    .page-heading i {
      color: #2d6a4f;
      font-size: 2rem;
    }

    .sub-heading {
      text-align: center;
      color: #4a6a4a;
      margin-bottom: 48px;
      font-size: 1rem;
      font-weight: 400;
      border-bottom: 1px solid #d0e0d0;
      display: inline-block;
      width: auto;
      margin-left: auto;
      margin-right: auto;
      padding-bottom: 12px;
    }

    /* ===== CONTACT CONTAINER ===== */
    .contact-wrapper {
      max-width: 1100px;
      margin: 0 auto;
    }

    .contact-card {
      background: #ffffff;
      border-radius: 32px;
      overflow: hidden;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.06);
      border: 1px solid #e2e8e2;
      transition: all 0.3s ease;
    }

    /* Contact Info Section */
    .contact-info {
      background: linear-gradient(145deg, #f8fbf8, #f0f4f0);
      padding: 32px 28px;
      height: 100%;
      border-radius: 0;
    }

    .contact-info h5 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.1rem;
      font-weight: 700;
      color: #1a3a2a;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .contact-info h5 i {
      color: #52b788;
      font-size: 1.2rem;
      width: 28px;
    }

    .contact-info p {
      color: #4a5a4a;
      margin-bottom: 20px;
      line-height: 1.6;
      font-size: 0.9rem;
      padding-left: 38px;
    }

    .contact-info .phone-numbers {
      padding-left: 38px;
    }

    .contact-info .phone-numbers p {
      padding-left: 0;
      margin-bottom: 8px;
    }

    .divider-light {
      height: 1px;
      background: #d0e0d0;
      margin: 20px 0;
    }

    /* Social Links in Contact Info */
    .contact-social {
      margin-top: 20px;
      display: flex;
      gap: 12px;
      padding-left: 38px;
    }

    .contact-social a {
      width: 36px;
      height: 36px;
      background: rgba(82, 183, 136, 0.12);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #2d6a4f;
      transition: all 0.25s;
      text-decoration: none;
    }

    .contact-social a:hover {
      background: #2d6a4f;
      color: white;
      transform: translateY(-3px);
    }

    /* Contact Form Section */
    .contact-form-section {
      padding: 32px 28px;
    }

    .contact-form-section h5 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.2rem;
      font-weight: 700;
      color: #1a3a2a;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .contact-form-section h5 i {
      color: #52b788;
    }

    .form-label {
      font-size: 0.85rem;
      font-weight: 600;
      color: #2a4a3a;
      margin-bottom: 6px;
    }

    .form-control {
      padding: 12px 16px;
      border-radius: 14px;
      border: 1.5px solid #e0e8e0;
      background: #fafdfa;
      font-size: 0.9rem;
      transition: all 0.25s;
      font-family: 'Inter', sans-serif;
    }

    .form-control:focus {
      border-color: #52b788;
      outline: none;
      box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15);
      background: #ffffff;
    }

    textarea.form-control {
      resize: vertical;
    }

    .submit-btn {
      background: #2d6a4f;
      border: none;
      padding: 12px 28px;
      border-radius: 40px;
      font-weight: 700;
      color: white;
      transition: all 0.25s;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .submit-btn:hover {
      background: #1e4a38;
      transform: translateY(-2px);
    }

    .success-message {
      background: #d4ecd4;
      color: #2d6a4f;
      padding: 12px 20px;
      border-radius: 60px;
      font-size: 0.85rem;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    /* ===== FOOTER - PROFESSIONAL WITH SOCIAL BUTTONS ===== */
    footer {
      background: #1a2e1f;
      color: #d4e8d4;
      padding: 40px 24px 36px;
      text-align: center;
      border-top-left-radius: 32px;
      border-top-right-radius: 32px;
      border-top: 1px solid #3a6a4a;
      margin-top: 50px;
    }

    .footer-social {
      display: flex;
      justify-content: center;
      gap: 24px;
      margin-bottom: 28px;
      flex-wrap: wrap;
    }

    .footer-social a {
      color: #c0e0c0;
      background: rgba(82, 183, 136, 0.12);
      width: 42px;
      height: 42px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 1.3rem;
      transition: all 0.25s;
      border: 1px solid rgba(82, 183, 136, 0.3);
      text-decoration: none;
    }

    .footer-social a:hover {
      background: #2d6a4f;
      color: white;
      transform: translateY(-3px);
      border-color: #74c69d;
    }

    .footer-divider {
      width: 60px;
      height: 2px;
      background: #3a6a4a;
      margin: 20px auto;
      border-radius: 2px;
    }

    .copyright {
      font-size: 0.8rem;
      opacity: 0.7;
      margin-bottom: 16px;
      letter-spacing: 0.3px;
    }

    /* POWERED BY */
    .powered-by {
      margin-top: 16px;
      font-size: 0.85rem;
      background: rgba(82, 183, 136, 0.08);
      padding: 10px 20px;
      border-radius: 60px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
      border: 1px solid rgba(82, 183, 136, 0.25);
      transition: all 0.3s ease;
    }

    .powered-by:hover {
      border-color: #52b788;
      background: rgba(82, 183, 136, 0.14);
    }

    .powered-by .powered-label {
      font-weight: 500;
      letter-spacing: 0.5px;
      color: #a8d4a8;
      text-transform: uppercase;
      font-size: 0.7rem;
    }

    .powered-by .brand-link {
      font-weight: 700;
      color: #ffd966;
      text-decoration: none;
      font-size: 0.95rem;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .powered-by .brand-link:hover {
      color: #ffe084;
      transform: translateX(2px);
    }

    .powered-by .cleaner-badge {
      background: rgba(82, 183, 136, 0.15);
      border-radius: 60px;
      padding: 4px 12px;
      font-size: 0.75rem;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .powered-by .cleaner-badge i {
      font-size: 0.8rem;
      color: #74c69d;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .page-heading {
        font-size: 1.6rem;
      }
      .page-heading i {
        font-size: 1.4rem;
      }
      .contact-info {
        padding: 24px 20px;
      }
      .contact-info p {
        padding-left: 28px;
        font-size: 0.85rem;
      }
      .contact-social {
        padding-left: 28px;
      }
      .contact-form-section {
        padding: 24px 20px;
      }
      .top-nav-title {
        font-size: 0.75rem;
        max-width: 140px;
      }
      .hamburger-container {
        padding: 6px 14px;
      }
      .top-nav {
        padding: 10px 16px;
      }
      .powered-by {
        flex-direction: column;
        gap: 8px;
        padding: 10px 16px;
      }
    }

    @media (max-width: 480px) {
      .page-heading {
        font-size: 1.4rem;
      }
    }
  </style>
</head>
<body>

  <!-- TOP NAVIGATION -->
  <div class="top-nav">
    <div class="brand-wrapper" onclick="window.location.href='index.php'">
      <img src="logo.jfif" alt="EcoBlue Logo">
      <span class="top-nav-title">Ecoblue Waste Management Ltd</span>
    </div>
    <div class="hamburger-container" id="hamburgerContainer">
      <i class="fas fa-bars hamburger"></i>
      <span class="menu-text">Menu</span>
    </div>
  </div>

  <!-- MOBILE MENU -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
    <a href="about.php"><i class="fas fa-info-circle"></i> About Us</a>
    <a href="management.php"><i class="fas fa-users"></i> Management</a>
    <a href="clients.php"><i class="fas fa-briefcase"></i> Clients</a>
    <a href="billing.php"><i class="fas fa-wallet"></i> Account</a>
    <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="contact.php" class="active"><i class="fas fa-envelope"></i> Contact</a>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN CONTENT -->
  <main class="content">
    <h2 class="page-heading"><i class="fas fa-envelope"></i> Contact Us</h2>
    <div style="text-align: center;">
      <div class="sub-heading"><i class="fas fa-comment-dots"></i> We're here to help — reach out anytime</div>
    </div>

    <div class="contact-wrapper">
      <div class="row g-0 contact-card">
        <!-- Contact Information Column -->
        <div class="col-md-5">
          <div class="contact-info">
            <h5><i class="fas fa-map-marker-alt"></i> Office Address</h5>
            <p>No 10 Link Road, Television, Kaduna</p>

            <div class="divider-light"></div>

            <h5><i class="fas fa-phone-alt"></i> Phone & WhatsApp</h5>
            <div class="phone-numbers">
              <p><i class="fas fa-phone" style="width: 20px; color: #52b788;"></i> +234-703-666-4168</p>
              <p><i class="fab fa-whatsapp" style="width: 20px; color: #52b788;"></i> WhatsApp: +234-812-892-8075</p>
            </div>

            <div class="divider-light"></div>

            <h5><i class="fas fa-envelope"></i> Email</h5>
            <p>info@ecoblue.com.ng</p>

            <div class="divider-light"></div>

            <h5><i class="fas fa-clock"></i> Office Hours</h5>
            <p>Monday - Thursday: 9:00AM - 4:00PM<br>Friday: 9:00AM - 2:00PM</p>

            <div class="divider-light"></div>

            <h5><i class="fas fa-share-alt"></i> Connect With Us</h5>
            <div class="contact-social">
              <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
              <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
              <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
              <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
              <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
            </div>
          </div>
        </div>

        <!-- Contact Form Column -->
        <div class="col-md-7">
          <div class="contact-form-section">
            <h5><i class="fas fa-paper-plane"></i> Send an Enquiry</h5>
            <form id="contactForm">
              <div class="mb-3">
                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" placeholder="Your Name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" placeholder="you@example.com" required>
              </div>
              <div class="mb-3">
                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="subject" placeholder="Enquiry Subject" required>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                <textarea class="form-control" id="message" rows="5" placeholder="Type your message here..." required></textarea>
              </div>
              <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Enquiry</button>
            </form>
            <div id="formMessage" class="mt-4" style="display:none;">
              <div class="success-message"><i class="fas fa-check-circle"></i> Thank you! Your enquiry has been submitted successfully. We'll get back to you soon.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="footer-social">
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Twitter"><i class="fab fa-twitter"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="TikTok"><i class="fab fa-tiktok"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="YouTube"><i class="fab fa-youtube"></i></a>
    </div>
    <div class="footer-divider"></div>
    <div class="copyright">
      &copy; 2025 EcoBlue Waste Management Company Ltd. All rights reserved.
    </div>
    <div class="powered-by">
      <span class="powered-label"><i class="fas fa-microchip"></i> Powered by</span>
      <a href="https://5x.kuj.com.ng" target="_blank" class="brand-link">
        <i class="fas fa-crown"></i> 5x Continental Ltd
      </a>
      <span class="cleaner-badge">
        <i class="fas fa-seedling"></i> Cleaner Tomorrow
      </span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Menu Toggle
    const hamburgerContainer = document.getElementById("hamburgerContainer");
    const mobileMenu = document.getElementById("mobileMenu");
    const overlay = document.getElementById("overlay");

    function closeMenu() {
      mobileMenu.classList.remove("active");
      overlay.classList.remove("active");
      document.body.style.overflow = "";
    }

    function openMenu() {
      mobileMenu.classList.add("active");
      overlay.classList.add("active");
      document.body.style.overflow = "hidden";
    }

    if (hamburgerContainer) {
      hamburgerContainer.addEventListener('click', (e) => {
        e.stopPropagation();
        if (mobileMenu.classList.contains("active")) {
          closeMenu();
        } else {
          openMenu();
        }
      });
    }

    if (overlay) {
      overlay.addEventListener('click', () => {
        closeMenu();
      });
    }

    document.querySelectorAll('.mobile-menu a').forEach(link => {
      link.addEventListener('click', () => closeMenu());
    });

    // Contact Form Submission Handler
    const form = document.getElementById('contactForm');
    const msg = document.getElementById('formMessage');

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Basic validation
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const subject = document.getElementById('subject').value.trim();
      const message = document.getElementById('message').value.trim();
      
      if (name && email && subject && message) {
        msg.style.display = 'block';
        form.reset();
        // Smooth scroll to message
        msg.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        setTimeout(() => {
          msg.style.display = 'none';
        }, 5000);
      }
    });

    // Tooltips for social icons
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  </script>
</body>
</html>