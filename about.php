<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>EcoBlue - About Us | Sustainable Waste Management</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Fonts: Same modern fonts as homepage -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    /* ===== GLOBAL STYLES - MATCHING HOMEPAGE ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
      background: linear-gradient(135deg, #eaf7e6 0%, #c8e6d9 100%);
      color: #1a3a2a;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    /* Green Elegant Color System - same as homepage */
    :root {
      --eco-deep: #0a3b2a;
      --eco-primary: #0b5e2e;
      --eco-forest: #1b5e20;
      --eco-mint: #4caf50;
      --eco-light-mint: #81c784;
      --eco-glow: #a5d6a7;
      --eco-cream: #f1f8e9;
    }

    /* ===== MODERN NAVBAR - SAME STYLE ===== */
    .top-nav {
      background: rgba(10, 48, 28, 0.96);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(129, 199, 132, 0.5);
      padding: 12px 24px;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 2000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 8px 28px rgba(0, 30, 0, 0.2);
    }

    .brand-wrapper {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-shrink: 1;
      min-width: 0;
    }

    .top-nav img {
      height: 44px;
      width: 44px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #81c784;
      box-shadow: 0 0 10px rgba(76, 175, 80, 0.4);
      transition: all 0.25s;
    }

    .top-nav-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 800;
      font-size: 1.1rem;
      letter-spacing: -0.2px;
      background: linear-gradient(120deg, #ffffff, #c8e6c9);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 200px;
    }

    /* HAMBURGER BUTTON */
    .hamburger-container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      background: rgba(76, 175, 80, 0.25);
      padding: 10px 22px;
      border-radius: 60px;
      cursor: pointer;
      transition: all 0.25s ease;
      backdrop-filter: blur(4px);
      border: 1px solid rgba(129, 199, 132, 0.7);
    }

    .hamburger-container:hover {
      background: #0b5e2e;
      border-color: #a5d6a7;
      transform: scale(1.02);
      box-shadow: 0 6px 14px rgba(11, 94, 46, 0.3);
    }

    .hamburger {
      font-size: 1.3rem;
      color: #ffffff;
    }

    .menu-text {
      font-size: 0.9rem;
      font-weight: 700;
      color: #f1f8e9;
      letter-spacing: 0.3px;
    }

    /* SIDE MENU */
    .mobile-menu {
      width: 82%;
      max-width: 320px;
      background: linear-gradient(155deg, #083f28 0%, #052e1c 100%);
      height: 100vh;
      position: fixed;
      left: -100%;
      top: 0;
      padding: 100px 20px 30px;
      transition: left 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
      z-index: 2500;
      box-shadow: 8px 0 32px rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(12px);
      border-right: 2px solid #4caf50;
      overflow-y: auto;
    }

    .mobile-menu.active {
      left: 0;
    }

    .mobile-menu a {
      display: flex;
      align-items: center;
      gap: 14px;
      color: #e8f5e9;
      padding: 14px 20px;
      margin: 6px 0;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.2s;
      background: rgba(129, 199, 132, 0.08);
      border: 1px solid transparent;
    }

    .mobile-menu a i {
      width: 28px;
      color: #81c784;
      font-size: 1.2rem;
    }

    .mobile-menu a:hover,
    .mobile-menu a.active {
      background: #2e7d32;
      color: white;
      transform: translateX(6px);
      border-color: #c8e6c9;
    }

    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 20, 0, 0.75);
      backdrop-filter: blur(5px);
      z-index: 1500;
      cursor: pointer;
    }

    .overlay.active {
      display: block;
    }

    /* MAIN CONTENT */
    main.content {
      margin-top: 80px;
      padding: 32px 20px 40px;
    }

    /* ===== PAGE SPECIFIC STYLES - BEAUTIFUL CARDS ===== */
    .page-heading {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 2.2rem;
      font-weight: 800;
      margin-bottom: 28px;
      background: linear-gradient(125deg, #0a4f2a, #2e7d32, #4caf50);
      background-size: 200% auto;
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      border-left: 5px solid #4caf50;
      padding-left: 20px;
    }

    .page-heading i {
      color: #2e7d32;
      font-size: 2rem;
    }

    /* Elegant Card Design matching homepage aesthetic */
    .info-card {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(4px);
      border-radius: 32px;
      padding: 32px 28px;
      margin-bottom: 28px;
      box-shadow: 0 20px 35px -12px rgba(0, 30, 0, 0.2);
      border: 1px solid rgba(76, 175, 80, 0.4);
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.7s forwards;
    }

    .info-card:nth-child(1) { animation-delay: 0.1s; }
    .info-card:nth-child(2) { animation-delay: 0.3s; }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 45px -12px rgba(0, 30, 0, 0.3);
      border-color: #4caf50;
    }

    .info-card p {
      font-size: 1rem;
      line-height: 1.6;
      color: #1e3a2c;
      margin-bottom: 16px;
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .info-card p i {
      color: #2e7d32;
      font-size: 1.2rem;
      margin-top: 3px;
      min-width: 24px;
    }

    /* Core Values Section Styled */
    .core-values h3 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.7rem;
      font-weight: 700;
      color: #0a4f2a;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 2px solid #81c784;
      padding-bottom: 12px;
    }

    .core-values h3 i {
      color: #4caf50;
      font-size: 1.6rem;
    }

    .values-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .values-list li {
      background: rgba(129, 199, 132, 0.12);
      border-radius: 60px;
      padding: 12px 20px;
      font-weight: 500;
      color: #1a4a2a;
      transition: all 0.25s ease;
      border: 1px solid rgba(76, 175, 80, 0.2);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .values-list li i {
      color: #2e7d32;
      font-size: 1.2rem;
      width: 28px;
      transition: transform 0.25s ease;
    }

    .values-list li:hover {
      background: rgba(76, 175, 80, 0.25);
      transform: translateX(8px);
      border-color: #4caf50;
    }

    .values-list li:hover i {
      transform: scale(1.15) rotate(5deg);
    }

    /* FOOTER WITH SOCIAL - MATCHING HOMEPAGE */
    footer {
      background: #0a2f1f;
      color: #cfe6cf;
      padding: 36px 24px 32px;
      text-align: center;
      border-top-left-radius: 40px;
      border-top-right-radius: 40px;
      border-top: 2px solid #4caf50;
      margin-top: 30px;
    }

    .footer-social {
      display: flex;
      justify-content: center;
      gap: 28px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }

    .footer-social a {
      color: #d0ebc8;
      background: rgba(76, 175, 80, 0.18);
      width: 44px;
      height: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 60px;
      font-size: 1.4rem;
      transition: all 0.25s;
      border: 1px solid #81c784;
      text-decoration: none;
    }

    .footer-social a:hover {
      background: #4caf50;
      color: #0a2f1f;
      transform: translateY(-4px);
    }

    .copyright {
      font-size: 0.85rem;
      opacity: 0.85;
      margin-bottom: 16px;
    }

    /* Powered by section - matching homepage catchy style */
    .powered-by {
      margin-top: 20px;
      font-size: 0.9rem;
      background: linear-gradient(95deg, rgba(76, 175, 80, 0.12), rgba(129, 199, 132, 0.08));
      padding: 12px 18px;
      border-radius: 100px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
      backdrop-filter: blur(2px);
      border: 1px solid rgba(129, 199, 132, 0.35);
      transition: all 0.3s ease;
    }

    .powered-by:hover {
      border-color: #4caf50;
      background: linear-gradient(95deg, rgba(76, 175, 80, 0.22), rgba(129, 199, 132, 0.16));
      transform: scale(1.01);
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
    }

    .powered-by .powered-label {
      font-weight: 500;
      letter-spacing: 0.5px;
      color: #b9e0b0;
      text-transform: uppercase;
      font-size: 0.75rem;
    }

    .powered-by .brand-link {
      font-weight: 800;
      background: linear-gradient(135deg, #FFD966, #FFB347);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      text-decoration: none;
      font-size: 1.1rem;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      letter-spacing: -0.2px;
      border-bottom: 1px dashed #ffb347;
    }

    .powered-by .brand-link i {
      font-size: 1rem;
      color: #FFB347;
    }

    .powered-by .brand-link:hover {
      background: linear-gradient(135deg, #FFE484, #FFC107);
      -webkit-background-clip: text;
      background-clip: text;
      transform: translateX(3px);
      border-bottom: 1px solid #ffc107;
    }

    .powered-by .separator-leaf {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #81c784;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .powered-by .separator-leaf i {
      font-size: 0.9rem;
      animation: softSpin 4s infinite ease-in-out;
    }

    @keyframes softSpin {
      0% { transform: rotate(0deg) scale(1); opacity: 0.9; }
      50% { transform: rotate(8deg) scale(1.1); opacity: 1; }
      100% { transform: rotate(0deg) scale(1); opacity: 0.9; }
    }

    .cleaner-badge {
      background: rgba(76, 175, 80, 0.2);
      border-radius: 60px;
      padding: 5px 14px;
      font-size: 0.8rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.2s;
      border-left: 2px solid #81c784;
    }

    .cleaner-badge i {
      font-size: 0.9rem;
      color: #a5d6a7;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .page-heading {
        font-size: 1.6rem;
        padding-left: 15px;
      }
      .page-heading i {
        font-size: 1.4rem;
      }
      .info-card {
        padding: 22px 18px;
        border-radius: 28px;
      }
      .values-list li {
        padding: 10px 16px;
        font-size: 0.9rem;
      }
      .top-nav-title {
        font-size: 0.85rem;
        max-width: 150px;
      }
      .hamburger-container {
        padding: 8px 16px;
      }
      .powered-by {
        flex-direction: column;
        gap: 8px;
        padding: 10px 20px;
      }
    }

    @media (max-width: 480px) {
      .page-heading {
        font-size: 1.4rem;
      }
      .info-card p {
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

  <!-- TOP NAVIGATION - SAME AS HOMEPAGE -->
  <div class="top-nav">
    <div class="brand-wrapper">
      <img src="logo.jfif" alt="EcoBlue Logo">
      <span class="top-nav-title">Ecoblue Waste Management Company Ltd</span>
    </div>
    <div class="menu-btn-wrapper">
      <div class="hamburger-container" id="hamburgerContainer">
        <i class="fas fa-bars hamburger"></i>
        <span class="menu-text">Menu</span>
      </div>
    </div>
  </div>

  <!-- MOBILE MENU -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="index.php"><i class="fas fa-home"></i> Home</a>
    <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
    <a href="about.php" class="active"><i class="fas fa-info-circle"></i> About Us</a>
    <a href="management.php"><i class="fas fa-users"></i> Management</a>
    <a href="clients.php"><i class="fas fa-briefcase"></i> Clients</a>
    <a href="billing.php"><i class="fas fa-wallet"></i> Account</a>
    <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
    <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
  </div>

  <div class="overlay" id="overlay"></div>

  <!-- MAIN CONTENT - ALL ORIGINAL TEXT PRESERVED -->
  <main class="content">
    <h2 class="page-heading"><i class="fas fa-users"></i> Who We Are</h2>

    <div class="info-card">
      <p><i class="fas fa-building"></i> ECOBLUE Waste Management Company Ltd. is a registered Nigerian environmental waste management company under the Corporate Affairs Commission (CAC), working with Kaduna state governments and environmental agencies to build a unified, efficient, and affordable waste evacuation system.</p>
      <p><i class="fas fa-hands-helping"></i> We operate as consultants and implementers—investing our own resources to manage collection, evacuation, and recycling systems without any financial burden on government.</p>
      <p><i class="fas fa-balance-scale"></i> Our work is guided by the Polluter Pays Principle (PPP), ensuring that those who generate waste pay fairly to its evacuation, while enjoying affordable and structured services.</p>
      <p><i class="fas fa-leaf"></i> EcoBlue Waste Management Company Ltd is committed to creating cleaner communities through responsible waste management. Based in Kaduna State, we combine modern equipment with local knowledge to deliver efficient and sustainable services.</p>
    </div>

    <div class="info-card core-values">
      <h3><i class="fas fa-star"></i> Our Core Values</h3>
      <ul class="values-list">
        <li><i class="fas fa-handshake"></i> Integrity: Transparent systems that build public trust.</li>
        <li><i class="fas fa-lightbulb"></i> Innovation: Smart, efficient, and technology-driven operations.</li>
        <li><i class="fas fa-balance-scale"></i> Accountability: Ensuring compliance with environmental standards.</li>
        <li><i class="fas fa-recycle"></i> Sustainability: Turning waste into opportunities.</li>
        <li><i class="fas fa-users"></i> Empowerment: Creating jobs and supporting communities.</li>
      </ul>
    </div>
  </main>

  <!-- FOOTER WITH SOCIAL - MATCHING HOMEPAGE STYLE -->
  <footer>
    <div class="footer-social">
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Twitter"><i class="fab fa-twitter"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="TikTok"><i class="fab fa-tiktok"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="YouTube"><i class="fab fa-youtube"></i></a>
    </div>
    <div class="copyright">
      &copy; 2025 EcoBlue Waste Management Company Ltd.
    </div>
    <!-- CATCHY POWERED BY SECTION - SAME AS HOMEPAGE -->
    <div class="powered-by">
      <span class="powered-label"><i class="fas fa-bolt"></i> Powered by</span>
      <a href="https://5x.kuj.com.ng" target="_blank" class="brand-link">
        <i class="fas fa-crown"></i> 5x Continental Ltd
      </a>
      <span class="separator-leaf">
        <i class="fas fa-leaf"></i> <i class="fas fa-recycle"></i>
      </span>
      <span class="cleaner-badge">
        <i class="fas fa-sun"></i> Cleaner Tomorrow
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