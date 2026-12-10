<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>EcoBlue - FAQ | Frequently Asked Questions</title>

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

    /* ===== FAQ ACCORDION - ELEGANT STYLING ===== */
    .faq-container {
      max-width: 900px;
      margin: 0 auto;
    }

    .accordion-item {
      background: #ffffff;
      border: 1px solid #e2e8e2;
      border-radius: 20px !important;
      margin-bottom: 16px;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .accordion-item:hover {
      border-color: #52b788;
      box-shadow: 0 8px 20px rgba(45, 106, 79, 0.08);
    }

    .accordion-header {
      margin: 0;
    }

    .accordion-button {
      background: #ffffff;
      color: #1a3a2a;
      font-weight: 600;
      font-size: 1rem;
      padding: 18px 24px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      transition: all 0.25s;
      border-radius: 20px !important;
    }

    .accordion-button:not(.collapsed) {
      background: #f0f7f0;
      color: #2d6a4f;
      border-bottom: 1px solid #e0ece0;
    }

    .accordion-button:focus {
      box-shadow: none;
      border-color: transparent;
    }

    .accordion-button::after {
      background-size: 1rem;
      filter: brightness(0.7);
    }

    .accordion-button:not(.collapsed)::after {
      filter: brightness(0) saturate(100%) invert(35%) sepia(57%) saturate(523%) hue-rotate(95deg);
    }

    .accordion-body {
      background: #fafdfa;
      padding: 20px 24px;
      color: #4a5a4a;
      font-size: 0.95rem;
      line-height: 1.6;
      border-bottom-left-radius: 20px;
      border-bottom-right-radius: 20px;
    }

    .accordion-body i {
      color: #52b788;
      margin-right: 8px;
    }

    /* Search Bar */
    .faq-search {
      max-width: 500px;
      margin: 0 auto 40px;
      position: relative;
    }

    .faq-search input {
      width: 100%;
      padding: 14px 20px 14px 48px;
      border-radius: 60px;
      border: 1.5px solid #e0e8e0;
      background: #ffffff;
      font-size: 0.9rem;
      transition: all 0.25s;
    }

    .faq-search input:focus {
      border-color: #52b788;
      outline: none;
      box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15);
    }

    .faq-search i {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #74c69d;
      font-size: 1.1rem;
    }

    .no-results {
      text-align: center;
      padding: 40px;
      background: white;
      border-radius: 24px;
      color: #6a8a6a;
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

    /* POWERED BY - PROFESSIONAL CATCHY STYLE */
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
      .accordion-button {
        padding: 14px 18px;
        font-size: 0.9rem;
      }
      .accordion-body {
        padding: 16px 18px;
        font-size: 0.85rem;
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
    <a href="faq.php" class="active"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN CONTENT -->
  <main class="content">
    <h2 class="page-heading"><i class="fas fa-question-circle"></i> Frequently Asked Questions</h2>
    <div style="text-align: center;">
      <div class="sub-heading"><i class="fas fa-comment-dots"></i> Everything you need to know about EcoBlue services</div>
    </div>

    <!-- Search Bar -->
    <div class="faq-search">
      <i class="fas fa-search"></i>
      <input type="text" id="faqSearch" placeholder="Search questions..." autocomplete="off">
    </div>

    <!-- FAQ Accordion -->
    <div class="faq-container" id="faqAccordion">
      <div class="accordion" id="accordionMain">
        <!-- FAQ 1 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
              <i class="fas fa-calendar-alt me-2" style="color:#52b788;"></i> How do I schedule a waste collection service?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-phone-alt"></i> Contact us via the form, WhatsApp, or phone. We'll arrange a convenient pickup time.
            </div>
          </div>
        </div>

        <!-- FAQ 2 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
              <i class="fas fa-trash-alt me-2" style="color:#52b788;"></i> What types of waste do you collect?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-recycle"></i> EcoBlue collects commercial waste, recyclable materials, and waste in special places. Contact us for specifics.
            </div>
          </div>
        </div>

        <!-- FAQ 3 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
              <i class="fas fa-clock me-2" style="color:#52b788;"></i> How frequently can I schedule waste pickups?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-chart-line"></i> Pickups can be scheduled daily, weekly, or monthly depending on your subscription or service agreement.
            </div>
          </div>
        </div>

        <!-- FAQ 4 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
              <i class="fas fa-credit-card me-2" style="color:#52b788;"></i> How can I pay for EcoBlue services?
            </button>
          </h2>
          <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-wallet"></i> Payments can be made via online on the dashboard after account creation and login.
            </div>
          </div>
        </div>

        <!-- FAQ 5 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
              <i class="fas fa-map-marker-alt me-2" style="color:#52b788;"></i> Are EcoBlue services available in my area?
            </button>
          </h2>
          <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-location-dot"></i> EcoBlue currently serves Kaduna State and expanding locations. Contact us with your address to confirm availability.
            </div>
          </div>
        </div>

        <!-- FAQ 6 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
              <i class="fas fa-dumpster me-2" style="color:#52b788;"></i> Do you provide bins or containers?
            </button>
          </h2>
          <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-box"></i> Yes, we provide appropriate bins for households and businesses depending on the service plan.
            </div>
          </div>
        </div>

        <!-- FAQ 7 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
              <i class="fas fa-exclamation-triangle me-2" style="color:#52b788;"></i> How do I report illegal dumping or blocked waste collection?
            </button>
          </h2>
          <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-phone-alt"></i> Contact our Enforcement Officer via phone, email, or WhatsApp. Provide location and details for prompt action.
            </div>
          </div>
        </div>

        <!-- FAQ 8 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
              <i class="fas fa-building me-2" style="color:#52b788;"></i> Can businesses subscribe for regular waste evacuation?
            </button>
          </h2>
          <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-chart-simple"></i> Yes, we offer corporate plans with scheduled waste collection tailored to business needs.
            </div>
          </div>
        </div>

        <!-- FAQ 9 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
              <i class="fas fa-truck me-2" style="color:#52b788;"></i> What should I do if my scheduled pickup is missed?
            </button>
          </h2>
          <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-headset"></i> Contact our support team immediately. We'll schedule a make-up collection at the earliest convenient time.
            </div>
          </div>
        </div>

        <!-- FAQ 10 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
              <i class="fas fa-recycle me-2" style="color:#52b788;"></i> Does EcoBlue handle recycling services?
            </button>
          </h2>
          <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-leaf"></i> Yes, we collect and sort recyclable waste and ensure it is properly processed.
            </div>
          </div>
        </div>

        <!-- FAQ 11 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">
              <i class="fas fa-calendar-plus me-2" style="color:#52b788;"></i> Can I request special waste collection outside the regular schedule?
            </button>
          </h2>
          <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-star"></i> Yes, special pickups can be arranged. Please contact our customer service to schedule.
            </div>
          </div>
        </div>

        <!-- FAQ 12 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12">
              <i class="fas fa-user-check me-2" style="color:#52b788;"></i> Are your staff trained and uniformed?
            </button>
          </h2>
          <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-id-card"></i> Yes, all EcoBlue staff are professionally trained, uniformed, and follow safety and hygiene protocols.
            </div>
          </div>
        </div>

        <!-- FAQ 14 (skipping 13 for numbering) -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq14">
              <i class="fas fa-certificate me-2" style="color:#52b788;"></i> Is EcoBlue licensed by government authorities?
            </button>
          </h2>
          <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-gavel"></i> Yes, EcoBlue is fully licensed and compliant with the Kaduna State waste management regulations and fully approved by the Kaduna State Environmental Protection Authority (KEPA).
            </div>
          </div>
        </div>

        <!-- FAQ 15 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq15">
              <i class="fas fa-map-marked-alt me-2" style="color:#52b788;"></i> Can I track my waste collection service?
            </button>
          </h2>
          <div id="faq15" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-chart-line"></i> Yes, our web application and WhatsApp platform allow customers to track scheduled pickups in real-time.
            </div>
          </div>
        </div>

        <!-- FAQ 16 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq16">
              <i class="fas fa-money-bill-wave me-2" style="color:#52b788;"></i> Are there penalties for late payments?
            </button>
          </h2>
          <div id="faq16" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-clock"></i> Yes, late payments may attract a small service charge. Details are included in your billing statement.
            </div>
          </div>
        </div>

        <!-- FAQ 17 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq17">
              <i class="fas fa-chalkboard-user me-2" style="color:#52b788;"></i> Do you provide waste management education?
            </button>
          </h2>
          <div id="faq17" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-graduation-cap"></i> Yes, EcoBlue provides community workshops and awareness campaigns to educate the public about proper waste handling.
            </div>
          </div>
        </div>

        <!-- FAQ 18 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq18">
              <i class="fas fa-arrow-up-wide-short me-2" style="color:#52b788;"></i> Can I upgrade or downgrade my service plan?
            </button>
          </h2>
          <div id="faq18" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-sliders-h"></i> Yes, service plans are flexible. Contact us to adjust your subscription according to your needs.
            </div>
          </div>
        </div>

        <!-- FAQ 19 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq19">
              <i class="fas fa-comment me-2" style="color:#52b788;"></i> How do I provide feedback or complaints?
            </button>
          </h2>
          <div id="faq19" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-envelope-open-text"></i> Feedback can be submitted via our web form, WhatsApp, or email. We respond promptly to all inquiries.
            </div>
          </div>
        </div>

        <!-- FAQ 20 -->
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq20">
              <i class="fas fa-truck-fast me-2" style="color:#52b788;"></i> Does EcoBlue offer emergency waste collection services?
            </button>
          </h2>
          <div id="faq20" class="accordion-collapse collapse" data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <i class="fas fa-bolt"></i> Yes, emergency pickups can be arranged. Contact our hotline or WhatsApp number for urgent waste collection needs.
            </div>
          </div>
        </div>
      </div>
    </div>
    <div id="noResults" class="no-results" style="display: none;">
      <i class="fas fa-search" style="font-size: 2rem; color: #74c69d; margin-bottom: 12px; display: block;"></i>
      No questions match your search. Please try different keywords.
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

    // Tooltips for social icons
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // FAQ Search Functionality
    const searchInput = document.getElementById('faqSearch');
    const accordionItems = document.querySelectorAll('.accordion-item');
    const noResultsDiv = document.getElementById('noResults');

    function filterFAQs() {
      const searchTerm = searchInput.value.toLowerCase().trim();
      let visibleCount = 0;

      accordionItems.forEach(item => {
        const button = item.querySelector('.accordion-button');
        const questionText = button ? button.textContent.toLowerCase() : '';
        const body = item.querySelector('.accordion-body');
        const answerText = body ? body.textContent.toLowerCase() : '';
        
        const matches = searchTerm === '' || questionText.includes(searchTerm) || answerText.includes(searchTerm);
        
        if (matches) {
          item.style.display = '';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      noResultsDiv.style.display = visibleCount === 0 && searchTerm !== '' ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterFAQs);
  </script>
</body>
</html>