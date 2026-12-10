<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>EcoBlue - Our Clients | Trusted Partners</title>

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

  /* Professional Elegant Color System - Muted Earth Tones */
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

  /* ===== CLIENT CARDS - ELEGANT GRID ===== */
  .clients-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    justify-content: center;
  }

  .client-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px 16px 22px;
    flex: 1 1 200px;
    max-width: 220px;
    text-align: center;
    transition: all 0.35s ease;
    border: 1px solid #e2e8e2;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    display: block;
    opacity: 0;
    transform: translateY(20px);
  }

  .client-card.animate-in {
    animation: fadeInUp 0.5s forwards;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .client-card:hover {
    transform: translateY(-6px);
    border-color: #52b788;
    box-shadow: 0 16px 28px rgba(45, 106, 79, 0.12);
  }

  .client-card-img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 14px;
    border: 3px solid #e8f0e8;
    transition: all 0.3s ease;
    background: #f5f8f5;
  }

  .client-card:hover .client-card-img {
    transform: scale(1.03);
    border-color: #52b788;
  }

  .client-card h5 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 600;
    font-size: 0.9rem;
    color: #1a3a2a;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
  }

  .client-card h5 i {
    color: #2d6a4f;
    font-size: 0.85rem;
  }

  /* Client count badge */
  .client-stats {
    text-align: center;
    margin-top: 40px;
    padding: 16px;
    background: rgba(45, 106, 79, 0.06);
    border-radius: 60px;
    display: inline-block;
    width: auto;
    margin-left: auto;
    margin-right: auto;
  }

  .client-stats span {
    font-weight: 700;
    color: #2d6a4f;
    font-size: 1.1rem;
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
    .client-card {
      max-width: 180px;
      padding: 16px 12px;
    }
    .client-card-img {
      width: 80px;
      height: 80px;
    }
    .client-card h5 {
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
    .client-card {
      max-width: 160px;
    }
    .client-card-img {
      width: 70px;
      height: 70px;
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
  <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
  <a href="about.php"><i class="fas fa-info-circle"></i> About Us</a>
  <a href="management.php"><i class="fas fa-users"></i> Management</a>
  <a href="clients.php" class="active"><i class="fas fa-briefcase"></i> Clients</a>
  <a href="billing.php"><i class="fas fa-wallet"></i> Account</a>
  <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
  <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
</div>

<div class="overlay" id="overlay"></div>

<!-- MAIN CONTENT -->
<main class="content">
  <h2 class="page-heading"><i class="fas fa-handshake"></i> Our Trusted Clients</h2>
  <div style="text-align: center;">
    <div class="sub-heading"><i class="fas fa-building"></i> Partners who trust EcoBlue for sustainable waste management</div>
  </div>

  <div class="clients-grid" id="clientsContainer">
    <!-- Client cards will be dynamically inserted here -->
  </div>

  <div class="client-stats">
    <span><i class="fas fa-chart-line"></i> <span id="clientCount"></span>+ Corporate Partners</span>
  </div>
</main>

<!-- FOOTER WITH SOCIAL MEDIA BUTTONS -->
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
  // MENU TOGGLE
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
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // ===== CLIENT LIST (PRESERVED ORIGINAL DATA) =====
  const clients = [
    {name: "7up Bottling Company", img: "lg_7up.jfif", icon: "fas fa-industry"},
    {name: "Barbedos Fertilizer Company", img: "lg_barbedos.jfif", icon: "fas fa-seedling"},
    {name: "Chicken Republic", img: "lg_chickenrepublic.jfif", icon: "fas fa-drumstick-bite"},
    {name: "Crown Flour Mill", img: "lg_crownflourmill2.jfif", icon: "fas fa-warehouse"},
    {name: "Dufil Prima", img: "lg_dufil.jfif", icon: "fas fa-bread-slice"},
    {name: "Eurofoam", img: "lg_eurofoam.jfif", icon: "fas fa-couch"},
    {name: "Happi foam", img: "lg_happifoam.png", icon: "fas fa-bed"},
    {name: "Hybrid Feeds", img: "lg_hybrid.jfif", icon: "fas fa-tractor"},
    {name: "KRPC", img: "lg_krpc.jfif", icon: "fas fa-industry"},
    {name: "Mouka Foam", img: "lg_moukafoam.jfif", icon: "fas fa-couch"},
    {name: "Nigerian Brewery", img: "lg_N_brewery.png", icon: "fas fa-beer"},
    {name: "NOCACO", img: "lg_nocaco.jfif", icon: "fas fa-box"},
    {name: "OCP Fertilizer", img: "lg_ocpfertilizer.jfif", icon: "fas fa-seedling"},
    {name: "OLAMS", img: "lg_olams.jfif", icon: "fas fa-warehouse"},
    {name: "PAN Automobile", img: "lg_pan.jfif", icon: "fas fa-car"},
    {name: "RH Plastics", img: "lg_rh.jfif", icon: "fas fa-industry"},
    {name: "SUNGALSSS Ltd", img: "lg_sunglass.jfif", icon: "fas fa-sun"},
    {name: "TOP Feeds", img: "lg_topfeeds.jfif", icon: "fas fa-tractor"},
    {name: "Unifoam", img: "lg_unifoam.jfif", icon: "fas fa-couch"},
    {name: "Seed.Co", img: "catalogue1.jpg", icon: "fas fa-seedling"},
    {name: "Ivy Schools", img: "catalogue2.jpg", icon: "fas fa-school"},
    {name: "Luxury Furniture City", img: "catalogue3.jpg", icon: "fas fa-couch"},
    {name: "Abisam Hospital ltd", img: "catalogue4.jpg", icon: "fas fa-hospital"},
    {name: "Swiss Lounge and Bar", img: "catalogue5.jpg", icon: "fas fa-glass-cheers"},
    {name: "LG/Hisense", img: "catalogue6.jpg", icon: "fas fa-tv"},
    {name: "All Saints International Schools", img: "catalogue7.jpg", icon: "fas fa-school"},
    {name: "Happi Foam", img: "catalogue9.jpg", icon: "fas fa-couch"},
    {name: "Royal Tropicana Hotel", img: "catalogue12.jpg", icon: "fas fa-hotel"},
    {name: "Oxford Hospital Ltd", img: "catalogue13.jpg", icon: "fas fa-hospital"},
    {name: "Anchor Schools", img: "catalogue14.jpg", icon: "fas fa-school"},
    {name: "Olive Green Shopping Complex", img: "catalogue15.jpg", icon: "fas fa-store"},
    {name: "Bonjour", img: "catalogue16.jpg", icon: "fas fa-store"},
    {name: "Access International Hotel", img: "catalogue18.jpg", icon: "fas fa-hotel"},
    {name: "Chiamo Multitrade Nig. Ltd", img: "catalogue20.jpg", icon: "fas fa-industry"},
    {name: "Senate Hotels", img: "catalogue21.jpg", icon: "fas fa-hotel"},
    {name: "Maneks Pharmacy", img: "catalogue22.jpg", icon: "fas fa-pills"},
    {name: "Kaduna Workers Lodge", img: "catalogue23.jpg", icon: "fas fa-bed"},
    {name: "Tristar", img: "catalogue24.jpg", icon: "fas fa-industry"},
    {name: "Heineken", img: "catalogue25.jpg", icon: "fas fa-beer"},
    {name: "Tadas Hotel", img: "catalogue26.jpg", icon: "fas fa-hotel"},
    {name: "Iyawo Restaurant", img: "catalogue27.jpg", icon: "fas fa-utensils"},
    {name: "Apex School", img: "catalogue28.jpg", icon: "fas fa-school"},
    {name: "Mama Gwandu", img: "catalogue29.jpg", icon: "fas fa-utensils"},
    {name: "Al-Babello", img: "catalogue30.jpg", icon: "fas fa-store"},
    {name: "Majeed Garden Hotel", img: "catalogue31.jpg", icon: "fas fa-hotel"},
    {name: "Delicia", img: "catalogue32.jpg", icon: "fas fa-utensils"},
    {name: "The Cullen Hotels", img: "catalogue33.jpg", icon: "fas fa-hotel"},
    {name: "Alba Medical", img: "catalogue34.jpg", icon: "fas fa-hospital"},
    {name: "Al-Muham-Say", img: "catalogue35.jpg", icon: "fas fa-store"},
    {name: "Ploutus", img: "catalogue36.jpg", icon: "fas fa-industry"},
    {name: "Stingos", img: "catalogue37.jpg", icon: "fas fa-utensils"},
    {name: "Hampton hilton Hotels", img: "catalogue38.jpg", icon: "fas fa-hotel"},
    {name: "Market Square", img: "catalogue39.jpg", icon: "fas fa-store"},
    {name: "SIMS Digital Centre", img: "catalogue40.jpg", icon: "fas fa-laptop"},
    {name: "Iyawo Restaurant", img: "catalogue42.jpg", icon: "fas fa-utensils"},
    {name: "Nagarta Motors Nig. Ltd", img: "catalogue43.jpg", icon: "fas fa-car"},
    {name: "Himshat Motors Nig. Ltd", img: "catalogue44.jpg", icon: "fas fa-car"}
  ];

  // Render client cards dynamically
  const container = document.getElementById("clientsContainer");
  
  clients.forEach((client, index) => {
    const card = document.createElement("div");
    card.className = "client-card";
    card.style.animationDelay = `${index * 0.01}s`;
    
    card.innerHTML = `
      <img src="${client.img}" alt="${client.name}" class="client-card-img" onerror="this.src='https://via.placeholder.com/100x100?text=Logo'">
      <h5><i class="${client.icon}"></i> ${client.name}</h5>
    `;
    container.appendChild(card);
  });

  // Add animation class to all cards
  const cards = document.querySelectorAll('.client-card');
  cards.forEach(card => {
    card.classList.add('animate-in');
  });

  // Update client count
  document.getElementById("clientCount").innerText = clients.length;

  // Fallback for missing images
  const images = document.querySelectorAll('.client-card-img');
  images.forEach(img => {
    img.addEventListener('error', function() {
      this.src = 'https://via.placeholder.com/100x100?text=Client';
    });
  });
</script>
</body>
</html>