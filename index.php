<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>EcoBlue Waste Management | Green Future</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Google Fonts: Clean & Modern -->
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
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

  /* Green Elegant Color System */
  :root {
    --eco-deep: #0a3b2a;
    --eco-primary: #0b5e2e;
    --eco-forest: #1b5e20;
    --eco-mint: #4caf50;
    --eco-light-mint: #81c784;
    --eco-glow: #a5d6a7;
    --eco-cream: #f1f8e9;
  }

  /* ===== MODERN NAVBAR ===== */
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

  .mobile-menu a:hover {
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

  /* ===== BEAUTIFULLY STYLED CAROUSEL - VISUALLY STUNNING ===== */
  .hero-carousel-container {
    position: relative;
    border-radius: 48px;
    overflow: hidden;
    box-shadow: 0 30px 45px -18px rgba(0, 30, 0, 0.5);
    transition: all 0.4s ease;
  }

  .hero-image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 48px;
  }

  .hero-image {
    width: 100%;
    height: auto;
    min-height: 380px;
    max-height: 580px;
    object-fit: cover;
    transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94), filter 0.5s ease;
    filter: brightness(0.96) contrast(1.05);
  }

  /* Zoom effect on carousel item active */
  .carousel-item.active .hero-image {
    transform: scale(1.02);
  }

  .carousel-item {
    transition: transform 0.6s ease-in-out;
  }

  /* Gradient overlay on images for modern cinematic look */
  .hero-image-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(11, 94, 46, 0.15) 0%, rgba(0, 0, 0, 0.1) 50%, rgba(11, 94, 46, 0.2) 100%);
    pointer-events: none;
    border-radius: 48px;
    z-index: 2;
  }

  /* Elegant glassmorphism caption overlay (subtle) */
  .carousel-caption-custom {
    position: absolute;
    bottom: 24px;
    left: 24px;
    right: 24px;
    background: rgba(10, 48, 28, 0.65);
    backdrop-filter: blur(12px);
    border-radius: 60px;
    padding: 12px 24px;
    text-align: left;
    border-left: 4px solid #4caf50;
    z-index: 10;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.5s ease 0.2s;
  }

  .carousel-item.active .carousel-caption-custom {
    opacity: 1;
    transform: translateY(0);
  }

  .carousel-caption-custom h5 {
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
    margin: 0;
    letter-spacing: -0.2px;
  }

  .carousel-caption-custom p {
    font-size: 0.8rem;
    color: #e0f2e0;
    margin: 4px 0 0;
  }

  /* Modern Navigation Arrows - glass style */
  .carousel-control-prev,
  .carousel-control-next {
    width: 5%;
    opacity: 0;
    transition: opacity 0.3s;
  }

  .hero-carousel-container:hover .carousel-control-prev,
  .hero-carousel-container:hover .carousel-control-next {
    opacity: 1;
  }

  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    background-color: #0b5e2e;
    border-radius: 50%;
    padding: 14px;
    background-size: 45%;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    transition: all 0.25s;
    border: 1px solid rgba(129, 199, 132, 0.6);
  }

  .carousel-control-prev-icon:hover,
  .carousel-control-next-icon:hover {
    background-color: #4caf50;
    transform: scale(1.1);
  }

  /* Custom Indicators - beautiful green dots */
  .carousel-indicators {
    bottom: 20px;
    z-index: 15;
  }

  .carousel-indicators button {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin: 0 6px;
    background-color: #c8e6c9;
    border: none;
    transition: all 0.2s;
  }

  .carousel-indicators button.active {
    background-color: #4caf50;
    transform: scale(1.3);
    box-shadow: 0 0 8px #4caf50;
    width: 12px;
    height: 12px;
  }

  /* HERO BACKGROUND CARD */
  .hero-background {
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(4px);
    border-radius: 44px;
    padding: 40px 24px;
    margin-top: 32px;
    box-shadow: 0 20px 35px -12px rgba(0, 30, 0, 0.3);
    border: 1px solid rgba(76, 175, 80, 0.5);
    text-align: center;
    background: linear-gradient(115deg, #ffffff, #f6fef3);
  }

  .hero-background h1 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 2.4rem;
    font-weight: 800;
    margin-bottom: 18px;
    background: linear-gradient(125deg, #0a4f2a, #2e7d32, #4caf50);
    background-size: 200% auto;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    animation: subtleShimmer 8s linear infinite;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
  }

  @keyframes subtleShimmer {
    0% { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
  }

  .hero-background h1 i {
    color: #2e7d32;
    font-size: 2.2rem;
    animation: softFloat 3s ease-in-out infinite;
  }

  @keyframes softFloat {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
  }

  .hero-background p {
    max-width: 720px;
    margin: 0 auto 28px;
    font-size: 1.1rem;
    line-height: 1.45;
    color: #1e4a2f;
    font-weight: 500;
    background: rgba(129, 199, 132, 0.15);
    padding: 8px 20px;
    border-radius: 60px;
    display: inline-block;
  }

  .hero-background .btn {
    background: linear-gradient(105deg, #0b5e2e, #2e7d32);
    border: none;
    color: white;
    font-weight: 700;
    padding: 12px 38px;
    border-radius: 60px;
    font-size: 1rem;
    transition: all 0.3s;
    box-shadow: 0 10px 18px -6px #1b5e20;
  }

  .hero-background .btn:hover {
    background: linear-gradient(105deg, #2e7d32, #4caf50);
    transform: translateY(-3px);
  }

  /* FOOTER WITH SOCIAL — ENHANCED POWERED BY SECTION */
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

  /* ----- MODERN & CATCHY "POWERED BY" SECTION ----- */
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
    box-shadow: 0 4px 14px rgba(0,0,0,0.2);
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
    background: none;
    -webkit-background-clip: unset;
    background-clip: unset;
    background: transparent;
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

  /* Cleaner tomorrow badge */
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
    .hero-carousel-container {
      border-radius: 32px;
    }
    .hero-image {
      max-height: 380px;
      min-height: 260px;
    }
    .hero-image-wrapper::after {
      border-radius: 32px;
    }
    .carousel-caption-custom {
      bottom: 12px;
      left: 12px;
      right: 12px;
      padding: 8px 16px;
    }
    .carousel-caption-custom h5 {
      font-size: 0.85rem;
    }
    .carousel-caption-custom p {
      font-size: 0.7rem;
    }
    .hero-background h1 {
      font-size: 1.8rem;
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
    .hero-image {
      max-height: 280px;
    }
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      padding: 10px;
    }
    .carousel-caption-custom {
      display: none;
    }
  }
</style>
</head>
<body>

<!-- TOP NAVIGATION: Clean & compact -->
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
  <a href="about.php"><i class="fas fa-info-circle"></i> About Us</a>
  <a href="management.php"><i class="fas fa-users"></i> Management</a>
  <a href="clients.php"><i class="fas fa-briefcase"></i> Clients</a>
  <a href="billing.php"><i class="fas fa-wallet"></i> Account</a>
  <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
  <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
</div>

<div class="overlay" id="overlay"></div>

<main class="content">
  <div class="hero-wrapper">
    <!-- BEAUTIFULLY STYLED CAROUSEL WITH ENHANCED VISUAL DESIGN -->
    <div class="hero-carousel-container">
      <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000" data-bs-pause="hover">
        <!-- Custom Indicators -->
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="hero-image-wrapper">
              <img src="b6.jfif" class="d-block w-100 hero-image" alt="EcoBlue sustainable recycling">
              <div class="carousel-caption-custom">
                <h5><i class="fas fa-recycle me-1"></i> Zero Waste Future</h5>
                <p>Innovative recycling solutions for Nigeria</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="hero-image-wrapper">
              <img src="b3.jfif" class="d-block w-100 hero-image" alt="Green waste management">
              <div class="carousel-caption-custom">
                <h5><i class="fas fa-leaf me-1"></i> Clean Environment</h5>
                <p>Eco-friendly processes, sustainable impact</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="hero-image-wrapper">
              <img src="b4.jfif" class="d-block w-100 hero-image" alt="Waste to wealth">
              <div class="carousel-caption-custom">
                <h5><i class="fas fa-chart-line me-1"></i> Transforming Waste into Wealth</h5>
                <p>Empowering communities through green innovation</p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Modern Navigation Arrows -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>

    <!-- Hero Text Section -->
    <div class="hero-background mt-4">
      <h1><i class="fas fa-recycle"></i> Transforming Waste into Wealth</h1>
      <p>
        <i class="fas fa-seedling me-2" style="color:#2e7d32;"></i> 
        EcoBlue Waste Management Company leads Nigeria’s sustainable waste revolution —
        through innovation, responsibility, and partnerships that empower communities.
      </p>
      <a href="about.php" class="btn"><i class="fas fa-arrow-right me-2"></i> Learn More</a>
    </div>
  </div>
</main>

<!-- FOOTER WITH SOCIAL MEDIA BUTTONS + ENHANCED POWERED BY -->
<footer>
  <div class="footer-social">
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Facebook"><i class="fab fa-facebook-f"></i></a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Twitter"><i class="fab fa-twitter"></i></a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="TikTok"><i class="fab fa-tiktok"></i></a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="Instagram"><i class="fab fa-instagram"></i></a>
    <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="YouTube"><i class="fab fa-youtube"></i></a>
  </div>
  <div class="copyright">
    &copy; 2026 Ecoblue Waste Management Company Ltd
  </div>
  
  <!-- ===== CATCHY, GLOWING, MODERN "POWERED BY" SECTION ===== -->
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

  // ensure carousel images have smooth scaling effect on active
  const carousel = document.querySelector('#heroCarousel');
  if (carousel) {
    carousel.addEventListener('slid.bs.carousel', function () {
      // just for smoothness - all good
    });
  }
</script>
</body>
</html>