<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>EcoBlue - Services | Professional Waste Management Solutions</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Google Fonts: Modern Professional -->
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

  /* Professional Elegant Color System - Muted & Sophisticated */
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

  /* ===== PAGE HEADING - SUBTLE & PROFESSIONAL ===== */
  .page-heading {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 40px;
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

  /* ===== SERVICE CARDS - ELEGANT GLASS STYLE ===== */
  .services-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    justify-content: center;
    margin-bottom: 48px;
  }

  .service-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 28px 24px;
    flex: 1 1 280px;
    max-width: 340px;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #e2e8e2;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
    cursor: default;
  }

  .service-card:hover {
    transform: translateY(-6px);
    border-color: #52b788;
    box-shadow: 0 16px 32px rgba(45, 106, 79, 0.12);
  }

  .service-card i {
    font-size: 2.5rem;
    color: #2d6a4f;
    margin-bottom: 16px;
    display: inline-block;
    transition: all 0.3s ease;
  }

  .service-card:hover i {
    transform: scale(1.05);
    color: #1a4a3a;
  }

  .service-card h4 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 1.2rem;
    color: #1a3a2a;
    margin-bottom: 10px;
  }

  .service-card p {
    color: #4a5a4a;
    font-size: 0.9rem;
    line-height: 1.5;
    font-weight: 400;
  }

  /* ===== GREEN SECTIONS - SOPHISTICATED MUTED TONES ===== */
  .principles-section {
    background: #ffffff;
    border-radius: 28px;
    padding: 32px 28px;
    margin-top: 32px;
    border: 1px solid #e2e8e2;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
  }

  .principles-section:hover {
    box-shadow: 0 12px 32px rgba(45, 106, 79, 0.08);
  }

  .principles-section h2 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 24px;
    color: #1a3a2a;
    display: flex;
    align-items: center;
    gap: 10px;
    border-left: 4px solid #52b788;
    padding-left: 16px;
  }

  .principles-section h2 i {
    color: #2d6a4f;
    font-size: 1.4rem;
  }

  .principles-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: flex-start;
  }

  .principles-list li {
    background: #f5f8f5;
    padding: 10px 20px;
    border-radius: 40px;
    list-style: none;
    font-weight: 500;
    color: #2a4a3a;
    transition: all 0.2s;
    border: 1px solid #e0ece0;
    font-size: 0.9rem;
  }

  .principles-list li:hover {
    background: #e8f3e8;
    border-color: #52b788;
    transform: translateX(2px);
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
    margin-top: 40px;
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
    letter-spacing: -0.2px;
  }

  .powered-by .brand-link i {
    font-size: 0.85rem;
    color: #ffd966;
  }

  .powered-by .brand-link:hover {
    color: #ffe084;
    transform: translateX(2px);
  }

  .powered-by .separator-leaf {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #74c69d;
    font-size: 0.75rem;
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
    .service-card {
      padding: 20px 18px;
    }
    .service-card h4 {
      font-size: 1rem;
    }
    .principles-section h2 {
      font-size: 1.3rem;
    }
    .principles-list li {
      padding: 8px 16px;
      font-size: 0.8rem;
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
    .principles-section {
      padding: 22px 18px;
    }
    .service-card {
      max-width: 100%;
    }
  }
</style>
</head>
<body>

<!-- TOP NAVIGATION - CLEAN & PROFESSIONAL -->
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
  <a href="services.php" class="active"><i class="fas fa-cogs"></i> Services</a>
  <a href="about.php"><i class="fas fa-info-circle"></i> About Us</a>
  <a href="management.php"><i class="fas fa-users"></i> Management</a>
  <a href="clients.php"><i class="fas fa-briefcase"></i> Clients</a>
  <a href="billing.php"><i class="fas fa-wallet"></i> Account</a>
  <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
  <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
</div>

<div class="overlay" id="overlay"></div>

<!-- MAIN CONTENT - ALL ORIGINAL TEXT PRESERVED -->
<main class="content">
  <h2 class="page-heading"><i class="fas fa-recycle"></i> Our Services <i class="fas fa-leaf"></i></h2>

  <div class="services-grid">
    <div class="service-card">
      <i class="fas fa-truck"></i>
      <h4>Evacuation Services</h4>
      <p>Structured evacuation model under strict environmental regulation.</p>
    </div>

    <div class="service-card">
      <i class="fas fa-chart-line"></i>
      <h4>End-to-End Waste Management & Revenue Generation</h4>
      <p>Complete waste solution helping governments maintain cleaner environments and generate revenue.</p>
    </div>

    <div class="service-card">
      <i class="fas fa-industry"></i>
      <h4>Industrial Recycling</h4>
      <p>Collect, process, and supply recyclables to industries.</p>
    </div>

    <div class="service-card">
      <i class="fas fa-gavel"></i>
      <h4>Compliance Monitoring</h4>
      <p>Tracking illegal dumping, enforcing standards, and digital monitoring.</p>
    </div>

    <div class="service-card">
      <i class="fas fa-users"></i>
      <h4>Community Solutions</h4>
      <p>Waste evacuation for Hospitals, Banks, Hotels, Schools, etc.</p>
    </div>
  </div>

  <!-- CORE PRINCIPLES SECTION -->
  <div class="principles-section">
    <h2><i class="fas fa-gem"></i> Our Core Principles</h2>
    <ul class="principles-list">
      <li><strong>PPP:</strong> Workplaces pay for the waste they generate.</li>
      <li><strong>Circular Economy:</strong> Recyclables recovered at transfer stations.</li>
      <li><strong>Global Alignment:</strong> SDGs, Paris Agreement, ISO Standards.</li>
      <li><strong>Social Inclusion:</strong> Integrating informal waste workers.</li>
      <li><strong>Regulatory Support:</strong> Backed by solid government regulations.</li>
    </ul>
  </div>

  <!-- WHY CHOOSE ECOBLUE SECTION -->
  <div class="principles-section">
    <h2><i class="fas fa-star-of-life"></i> Why Choose EcoBlue?</h2>
    <ul class="principles-list">
      <li>Sustainability and environmental leadership.</li>
      <li>Global innovation adapted to Africa.</li>
      <li>Government spends zero funds.</li>
      <li>Technology-driven monitoring.</li>
      <li>Scalable across Africa.</li>
    </ul>
  </div>
</main>

<!-- FOOTER WITH SOCIAL MEDIA BUTTONS (MOVED TO BOTTOM) -->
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
    &copy; 2026 EcoBlue Waste Management Company Ltd. All rights reserved.
  </div>
  
  <!-- PROFESSIONAL CATCHY POWERED BY SECTION -->
  <div class="powered-by">
    <span class="powered-label"><i class="fas fa-microchip"></i> Powered by</span>
    <a href="https://5x.kuj.com.ng" target="_blank" class="brand-link">
      <i class="fas fa-crown"></i> 5x Continental Ltd
    </a>
    <span class="separator-leaf">
      <i class="fas fa-leaf"></i>
    </span>
    <span class="cleaner-badge">
      <i class="fas fa-seedling"></i> Cleaner Tomorrow
    </span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // MENU TOGGLE: appear and disappear functionality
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

  // close menu when any menu link clicked
  document.querySelectorAll('.mobile-menu a').forEach(link => {
    link.addEventListener('click', () => closeMenu());
  });

  // tooltips for social icons
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
</script>
</body>
</html>