<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>EcoBlue - Management | Leadership Team</title>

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
    --eco-gold: #c9a03d;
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

  /* ===== MANAGEMENT CARDS - ELEGANT DESIGN ===== */
  .management-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 28px;
    justify-content: center;
  }

  .mgmt-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 24px 20px 28px;
    flex: 1 1 280px;
    max-width: 320px;
    text-align: center;
    transition: all 0.35s ease;
    border: 1px solid #e2e8e2;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
    cursor: default;
    opacity: 0;
    transform: translateY(20px);
  }

  .mgmt-card.animate-in {
    animation: fadeInUp 0.6s forwards;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .mgmt-card:hover {
    transform: translateY(-8px);
    border-color: #52b788;
    box-shadow: 0 20px 35px rgba(45, 106, 79, 0.12);
  }

  .mgmt-card-img {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 18px;
    border: 3px solid #e8f0e8;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  .mgmt-card:hover .mgmt-card-img {
    transform: scale(1.03);
    border-color: #52b788;
  }

  .mgmt-card h5 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 1.1rem;
    color: #1a3a2a;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .mgmt-card h5 i {
    color: #2d6a4f;
    font-size: 1rem;
  }

  .mgmt-card .role {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2d6a4f;
    background: #e8f3e8;
    display: inline-block;
    padding: 4px 14px;
    border-radius: 30px;
    margin-bottom: 14px;
    letter-spacing: 0.3px;
  }

  .mgmt-card .desc {
    font-size: 0.85rem;
    color: #4a5a4a;
    line-height: 1.5;
    margin-top: 10px;
  }

  .desc-placeholder {
    font-style: italic;
    color: #8a9a8a;
    font-size: 0.8rem;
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
    .mgmt-card {
      padding: 18px 16px 22px;
    }
    .mgmt-card-img {
      width: 90px;
      height: 90px;
    }
    .mgmt-card h5 {
      font-size: 1rem;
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
    .mgmt-card {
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
  <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
  <a href="about.php"><i class="fas fa-info-circle"></i> About Us</a>
  <a href="management.php" class="active"><i class="fas fa-users"></i> Management</a>
  <a href="clients.php"><i class="fas fa-briefcase"></i> Clients</a>
  <a href="billing.php"><i class="fas fa-wallet"></i> Account</a>
  <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
  <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
</div>

<div class="overlay" id="overlay"></div>

<!-- MAIN CONTENT -->
<main class="content">
  <h2 class="page-heading"><i class="fas fa-users"></i>  Management & Staff <i class="fas fa-leaf"></i></h2>

  <div class="management-grid" id="managementContainer">
    <!-- Management cards will be dynamically inserted here -->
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

  // ===== MANAGEMENT TEAM DATA (PRESERVED ORIGINAL CONTENT) =====
  const management = [
    {name: "Hon. Uchenna Jumbo", role: "Executive Director/Head of Operations", img: "uchenna.jpg", icon: "fas fa-user-tie", desc: "Hon. Uchenna Jumbo is the esteemed Executive Director and founder of EcoBlue Waste Management Company, providing visionary leadership and strategic direction to the organization. With a strong commitment to excellence, innovation, and sustainable development, he oversees key administrative and operational functions, ensuring the company's goals align with its mission of environmental responsibility and service efficiency."},
    {name: "Mr. Mike Paulinus", role: "Zonal Head: Evacuation", img: "mike.jpg", icon: "fas fa-user-tie", desc: "Mr. Mike Paulinus is the esteemed Head of Evacuation at EcoBlue Management Company, where he oversees all waste evacuation and logistics operations with exceptional leadership and strategic oversight. He ensures timely, safe, and efficient waste collection processes across all zones, maintaining the company's commitment to environmental sustainability and public cleanliness."},
    {name: "Alh. Shittu", role: "Zonal Head", img: "shittu.jfif", icon: "fas fa-user-tie", desc: "Alhaji Shittu is the Zonal Head of Zone C at EcoBlue Management Company, where he provides strong leadership and oversight of all waste management operations within his zone. He ensures efficient coordination of evacuation teams, adherence to environmental standards, and timely service delivery to both residential and commercial areas."},
    {name: "Alh. Dayyabu", role: "Zonal Head", img: "dayabu.jpg", icon: "fas fa-user-tie", desc: "Alhaji Dayyabu is the Zonal Head of Zone D at EcoBlue Management Company, responsible for overseeing and coordinating all waste management operations within the zone. He ensures that evacuation teams operate efficiently, commercial and special workplaces comply with sanitation regulations, and services are delivered promptly and effectively."},
    {name: "Tech. Enoch Maigamu", role: "ICT Officer", img: "ict.png", icon: "fas fa-laptop-code", desc: "Tisan Enoch Maigamu is a skilled ICT Officer at EcoBlue Management Company, responsible for managing the organization's technological infrastructure and digital systems. He ensures seamless network operations, data security, and efficient use of IT resources to support the company's administrative and operational goals. With expertise in software management, technical troubleshooting, and system optimization, Enoch plays a key role in enhancing productivity and driving EcoBlue's digital transformation initiatives."},
    {name: "Sekyen Augustine Kutse", role: "Secretary", img: "sekyen.jfif", icon: "fas fa-user-tie", desc: ""},
    {name: "Mrs. Larai Ahmadu", role: "Desk Officer", img: "larai.jfif", icon: "fas fa-user-tie", desc: ""},
    {name: "Mrs. Shamaki Christiana", role: "Accountant", img: "shamaki.jfif", icon: "fas fa-user-tie", desc: ""},
    {name: "Samuel Ambi Anto", role: "Field Supervisor", img: "sam.jfif", icon: "fas fa-user-tie", desc: ""},
    {name: "Kabiru Lawal", role: "Head Manager", img: "kabiru.jpg", icon: "fas fa-user-tie", desc: ""},
    {name: "Rabiu Dayyabu", role: "Field Supervisor", img: "rabbiu.jfif", icon: "fas fa-user-tie", desc: ""},
    {name: "Abubakar Ahmed Muhammad", role: "Enforcement Officer", img: "abubakar.jfif", icon: "fas fa-user-tie", desc: ""},
    {name: "Dr. Maryam Ibrahim Suleiman", role: "Veterinary Doctor", img: "vet.jpg", icon: "fas fa-user-doctor", desc: ""}
  ];

  // Render cards with fade-in animation delay
  const container = document.getElementById("managementContainer");
  
  management.forEach((member, index) => {
    const col = document.createElement("div");
    col.className = "mgmt-card";
    col.style.animationDelay = `${index * 0.03}s`;
    
    const descHtml = member.desc 
      ? `<p class="desc">${member.desc}</p>` 
      : `<p class="desc desc-placeholder"><i class="fas fa-info-circle"></i> Professional dedicated to excellence in waste management services.</p>`;
    
    col.innerHTML = `
      <img src="${member.img}" alt="${member.name}" class="mgmt-card-img" onerror="this.src='images/placeholder.jpg'">
      <h5><i class="${member.icon}"></i> ${member.name}</h5>
      <div class="role">${member.role}</div>
      ${descHtml}
    `;
    container.appendChild(col);
  });

  // Add animation class to all cards after rendering
  const cards = document.querySelectorAll('.mgmt-card');
  cards.forEach(card => {
    card.classList.add('animate-in');
  });

  // Fallback for missing images
  const images = document.querySelectorAll('.mgmt-card-img');
  images.forEach(img => {
    img.addEventListener('error', function() {
      this.src = 'https://via.placeholder.com/110x110?text=Team';
    });
  });
</script>
</body>
</html>
```