<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<title>EcoBlue - Billing Portal | Secure Account Access</title>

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
  .side-menu {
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

  .side-menu.active {
    left: 0;
  }

  .side-menu a {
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

  .side-menu a i {
    width: 24px;
    color: #74c69d;
    font-size: 1.1rem;
  }

  .side-menu a:hover {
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
    z-index: 1400;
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

  /* ===== BILLING PANEL STYLES ===== */
  .billing-container {
    max-width: 1200px;
    margin: 100px auto 48px;
    padding: 0 24px;
    display: flex;
    gap: 32px;
    flex-wrap: wrap;
  }

  .form-panel {
    flex: 1;
    min-width: 320px;
    background: #ffffff;
    border-radius: 28px;
    padding: 36px 32px;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.06);
    border: 1px solid #e2e8e2;
    transition: all 0.3s ease;
  }

  .form-panel:hover {
    box-shadow: 0 20px 40px rgba(45, 106, 79, 0.1);
  }

  .form-heading h2 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1a3a2a;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .form-heading h2 i {
    color: #2d6a4f;
    font-size: 1.6rem;
  }

  .form-heading p {
    color: #5a6e5a;
    font-size: 0.9rem;
    margin-bottom: 28px;
    padding-bottom: 16px;
    border-bottom: 1px solid #e0ece0;
  }

  /* Alert messages */
  .alert-message {
    background: #fff5f0;
    color: #c96b2c;
    padding: 14px 18px;
    border-radius: 16px;
    margin-bottom: 24px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    border-left: 4px solid #c96b2c;
    animation: fadeIn 0.4s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Form Elements */
  .form-group {
    margin-bottom: 20px;
  }

  .form-group label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2a4a3a;
    margin-bottom: 6px;
    display: block;
  }

  .form-group label i {
    margin-right: 6px;
    color: #52b788;
    font-size: 0.8rem;
  }

  .form-group input,
  .form-group select {
    width: 100%;
    padding: 12px 16px;
    border-radius: 14px;
    border: 1.5px solid #e0e8e0;
    background: #fafdfa;
    font-size: 0.9rem;
    transition: all 0.25s;
    font-family: 'Inter', sans-serif;
  }

  .form-group input:focus,
  .form-group select:focus {
    border-color: #52b788;
    outline: none;
    box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15);
    background: #ffffff;
  }

  .form-group input.invalid,
  .form-group select.invalid {
    border-color: #e25c5c;
    background: #fff5f5;
  }

  .error-message {
    color: #e25c5c;
    font-size: 0.75rem;
    margin-top: 6px;
    display: none;
  }

  /* Password Strength */
  .password-strength {
    height: 5px;
    border-radius: 4px;
    background: #e0e8e0;
    margin-top: 8px;
    transition: all 0.3s ease;
  }

  .password-strength.weak { background: #e25c5c; width: 33%; }
  .password-strength.medium { background: #f4b740; width: 66%; }
  .password-strength.strong { background: #34a853; width: 100%; }

  .password-hints {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
    font-size: 0.7rem;
  }

  .password-hints span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 30px;
    background: #f0f4f0;
    color: #5a6e5a;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
  }

  .password-hints span.valid {
    background: #d4ecd4;
    color: #2d6a4f;
  }

  .password-hints span.valid::before {
    content: '?';
    font-weight: bold;
  }

  .password-hints span.invalid::before {
    content: '?';
    font-weight: bold;
    color: #e25c5c;
  }

  .password-hints span:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #1a2e1f;
    color: white;
    font-size: 0.7rem;
    padding: 4px 10px;
    border-radius: 20px;
    white-space: nowrap;
    z-index: 10;
    margin-bottom: 6px;
  }

  /* Buttons */
  .button-group {
    display: flex;
    gap: 14px;
    margin-top: 24px;
    flex-wrap: wrap;
  }

  .btn-primary {
    flex: 1;
    background: #2d6a4f;
    border: none;
    padding: 12px 24px;
    border-radius: 40px;
    font-weight: 700;
    color: white;
    transition: all 0.25s;
    cursor: pointer;
    font-size: 0.9rem;
  }

  .btn-primary:hover {
    background: #1e4a38;
    transform: translateY(-2px);
  }

  .btn-ghost {
    flex: 1;
    background: transparent;
    border: 1.5px solid #c0d4c0;
    padding: 12px 24px;
    border-radius: 40px;
    font-weight: 600;
    color: #4a6e4a;
    transition: all 0.25s;
    cursor: pointer;
  }

  .btn-ghost:hover {
    background: #e8f3e8;
    border-color: #52b788;
  }

  /* Hero Sidebar */
  .hero-sidebar {
    flex: 0.8;
    min-width: 260px;
    background: linear-gradient(145deg, #ffffff, #f8faf8);
    border-radius: 28px;
    padding: 36px 28px;
    text-align: center;
    border: 1px solid #e2e8e2;
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.04);
  }

  .hero-sidebar i {
    font-size: 3.5rem;
    color: #2d6a4f;
    margin-bottom: 20px;
    display: inline-block;
  }

  .hero-sidebar h3 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: #1a3a2a;
    margin-bottom: 12px;
  }

  .hero-sidebar p {
    color: #5a6e5a;
    font-size: 0.9rem;
    line-height: 1.5;
  }

  .hero-features {
    margin-top: 24px;
    text-align: left;
  }

  .hero-features li {
    list-style: none;
    padding: 8px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    color: #3a5a3a;
  }

  .hero-features li i {
    font-size: 0.9rem;
    margin: 0;
    color: #52b788;
  }

  /* Footer */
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
  }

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

  /* Responsive */
  @media (max-width: 768px) {
    .billing-container {
      flex-direction: column;
      margin-top: 80px;
      padding: 0 16px;
    }
    .form-panel {
      padding: 24px 20px;
    }
    .form-heading h2 {
      font-size: 1.4rem;
    }
    .top-nav-title {
      font-size: 0.75rem;
      max-width: 140px;
    }
    .hamburger-container {
      padding: 6px 14px;
    }
    .powered-by {
      flex-direction: column;
      gap: 8px;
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

<!-- SIDE MENU -->
<div class="side-menu" id="sideMenu">
  <a href="index.php"><i class="fas fa-home"></i> Home</a>
  <a href="services.php"><i class="fas fa-cogs"></i> Services</a>
  <a href="about.php"><i class="fas fa-info-circle"></i> About Us</a>
  <a href="management.php"><i class="fas fa-users"></i> Management</a>
  <a href="clients.php"><i class="fas fa-briefcase"></i> Clients</a>
  <a href="billing.php" class="active"><i class="fas fa-wallet"></i> Account</a>
  <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
  <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
</div>

<div class="overlay" id="overlay"></div>

<!-- MAIN BILLING CONTENT -->
<div class="billing-container">
  <div class="form-panel">
    <div class="form-heading">
      <?php if (!empty($_SESSION['login_error'])): ?>
        <div class="alert-message">
          <i class="fas fa-exclamation-triangle"></i>
          <?php echo htmlspecialchars($_SESSION['login_error']); ?>
        </div>
      <?php unset($_SESSION['login_error']); endif; ?>

      <?php if (!empty($_SESSION['signup_success'])): ?>
        <div class="alert-message" style="background:#e8f5e9; color:#2e7d32; border-left-color:#4caf50;">
          <i class="fas fa-check-circle"></i>
          <?php echo htmlspecialchars($_SESSION['signup_success']); ?>
        </div>
      <?php unset($_SESSION['signup_success']); endif; ?>

      <h2 id="formTitle"><i class="fas fa-sign-in-alt"></i> Sign in</h2>
      <p id="formSubtitle">Secure access to invoices & account settings</p>
    </div>

    <!-- LOGIN FORM -->
    <form id="loginForm" action="login.php" method="POST" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

      <div class="form-group">
        <label><i class="fas fa-envelope"></i> Email Address</label>
        <input type="email" name="email" id="login_email" required>
        <div class="error-message" id="error_login_email">Enter a valid email address</div>
      </div>

       <div class="form-group">
        <label><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" id="login_password" required>
        <div class="password-strength" id="login_password_strength"></div>
        <div class="password-hints" id="login_password_hints">
          <span id="login_password_hints_lower" class="invalid" data-tooltip="At least one lowercase letter">Lowercase</span>
          <span id="login_password_hints_upper" class="invalid" data-tooltip="At least one uppercase letter">Uppercase</span>
          <span id="login_password_hints_number" class="invalid" data-tooltip="At least one number">Number</span>
          <span id="login_password_hints_special" class="invalid" data-tooltip="At least one special character">Special</span>
          <span id="login_password_hints_length" class="invalid" data-tooltip="Minimum 8 characters">8+ chars</span>
        </div>
        <div class="error-message" id="error_login_password">Password is required</div>
      </div>

	  <div class="form-group">
        <label><i class="fas fa-tag"></i> Account Type</label>
        <select name="account_type" id="account_type" required>
          <option value="" disabled selected>Select your account type</option>
          <option value="staff">Staff</option>
          <option value="subagent">Subagent</option>
          <option value="company">Company</option>
          <option value="ors">ORS</option>
        </select>
        <div class="error-message" id="error_account_type">Please select account type</div>
      </div>

      <div class="button-group">
        <button class="btn-primary" type="submit"><i class="fas fa-arrow-right-to-bracket"></i> Sign in</button>
        <button class="btn-ghost" type="button" onclick="switchToSignup()"><i class="fas fa-user-plus"></i> Create Account</button>
      </div>
    </form>

    <!-- SIGNUP FORM -->
    <form id="signupForm" style="display:none;" action="signup.php" method="POST" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

      <div class="form-group">
        <label><i class="fas fa-user"></i> Full Name</label>
        <input type="text" name="full_name" id="full_name" required>
        <div class="error-message" id="error_full_name">Full name must be 3-80 letters</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-map-marker-alt"></i> Address</label>
        <input type="text" name="address" id="address" required>
        <div class="error-message" id="error_address">Enter your address</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-building"></i> Company Name</label>
        <input type="text" name="company" id="company" required>
        <div class="error-message" id="error_company">Enter company name</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-briefcase"></i> Position</label>
        <input type="text" name="position" id="position" required>
        <div class="error-message" id="error_position">Enter your position</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-envelope"></i> Email Address</label>
        <input type="email" name="email" id="signup_email" required>
        <div class="error-message" id="error_email">Enter a valid email address</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-phone"></i> Phone Number</label>
        <input type="tel" name="phone" id="phone" required>
        <div class="error-message" id="error_phone">Enter a valid phone number (+234...)</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-tag"></i> Account Type</label>
        <select name="account_type" id="account_type_signup" required>
          <option value="" disabled selected>Select account type</option>
          <option value="staff">?? Staff</option>
          <option value="subagent">?? Subagent</option>
          <option value="company">?? Company</option>
          <option value="ors">?? ORS (Operational Recovery Services)</option>
        </select>
        <div class="error-message" id="error_account_type">Please select account type</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" id="signup_password" required>
        <div class="password-strength" id="signup_password_strength"></div>
        <div class="password-hints" id="signup_password_hints">
          <span id="signup_password_hints_lower" class="invalid" data-tooltip="At least one lowercase letter">Lowercase</span>
          <span id="signup_password_hints_upper" class="invalid" data-tooltip="At least one uppercase letter">Uppercase</span>
          <span id="signup_password_hints_number" class="invalid" data-tooltip="At least one number">Number</span>
          <span id="signup_password_hints_special" class="invalid" data-tooltip="At least one special character">Special</span>
          <span id="signup_password_hints_length" class="invalid" data-tooltip="Minimum 8 characters">8+ chars</span>
        </div>
        <div class="error-message" id="error_password">Password does not meet requirements</div>
      </div>

      <div class="form-group">
        <label><i class="fas fa-check-circle"></i> Confirm Password</label>
        <input type="password" name="confirm_password" id="signup_confirm" required>
        <div class="error-message" id="error_confirm_password">Passwords do not match</div>
      </div>

      <div class="button-group">
        <button class="btn-primary" type="submit"><i class="fas fa-user-check"></i> Create Account</button>
        <button class="btn-ghost" type="button" onclick="switchToLogin()"><i class="fas fa-arrow-left"></i> Back to Sign in</button>
      </div>
    </form>
  </div>

  <aside class="hero-sidebar">
    <i class="fas fa-recycle"></i>
    <h3>EcoBlue Billing Portal</h3>
    <p>View invoices, make payments, manage waste schedules and more.</p>
    <ul class="hero-features">
      <li><i class="fas fa-file-invoice-dollar"></i> Instant invoice access</li>
      <li><i class="fas fa-credit-card"></i> Secure online payments</li>
      <li><i class="fas fa-chart-line"></i> Payment history tracking</li>
      <li><i class="fas fa-headset"></i> 24/7 customer support</li>
    </ul>
  </aside>
</div>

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
  const sideMenu = document.getElementById("sideMenu");
  const overlay = document.getElementById("overlay");

  function closeMenu() {
    sideMenu.classList.remove("active");
    overlay.classList.remove("active");
    document.body.style.overflow = "";
  }

  function openMenu() {
    sideMenu.classList.add("active");
    overlay.classList.add("active");
    document.body.style.overflow = "hidden";
  }

  if (hamburgerContainer) {
    hamburgerContainer.addEventListener('click', (e) => {
      e.stopPropagation();
      if (sideMenu.classList.contains("active")) {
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

  // Form switching functions
  function switchToSignup() {
    document.getElementById("loginForm").style.display = "none";
    document.getElementById("signupForm").style.display = "block";
    document.getElementById("formTitle").innerHTML = '<i class="fas fa-user-plus"></i> Create Your Account';
    document.getElementById("formSubtitle").innerHTML = "Register to access the Billing Portal";
  }

  function switchToLogin() {
    document.getElementById("signupForm").style.display = "none";
    document.getElementById("loginForm").style.display = "block";
    document.getElementById("formTitle").innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign in';
    document.getElementById("formSubtitle").innerHTML = "Secure access to invoices & account settings";
  }

  // Password strength and hints update
  function updateHints(input, hintsId, strengthBarId) {
    const val = input.value;
    const lower = /[a-z]/.test(val);
    const upper = /[A-Z]/.test(val);
    const number = /\d/.test(val);
    const special = /[\W_]/.test(val);
    const length = val.length >= 8;
    
    const updateHint = (id, isValid) => {
      const el = document.getElementById(id);
      if (el) el.className = isValid ? "valid" : "invalid";
    };
    
    updateHint(hintsId + '_lower', lower);
    updateHint(hintsId + '_upper', upper);
    updateHint(hintsId + '_number', number);
    updateHint(hintsId + '_special', special);
    updateHint(hintsId + '_length', length);
    
    let score = [lower, upper, number, special, length].filter(Boolean).length;
    const bar = document.getElementById(strengthBarId);
    if (bar) {
      bar.className = "password-strength";
      if (score <= 2) bar.classList.add("weak");
      else if (score <= 4) bar.classList.add("medium");
      else bar.classList.add("strong");
    }
  }

  // Attach event listeners for password fields
  const signupPassword = document.getElementById("signup_password");
  const loginPassword = document.getElementById("login_password");
  
  if (signupPassword) {
    signupPassword.addEventListener("input", function() {
      updateHints(this, "signup_password_hints", "signup_password_strength");
    });
  }
  
  if (loginPassword) {
    loginPassword.addEventListener("input", function() {
      updateHints(this, "login_password_hints", "login_password_strength");
    });
  }

  // Tooltips for social icons
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function(tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
</script>
</body>
</html>