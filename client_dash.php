<?php
// ============================================
// index.php - Main dashboard (PROTECTED)
// MUST BE THE VERY FIRST THING - no HTML or whitespace before this
// ============================================
ob_start(); // Start output buffering
require_once 'config.php';      // Database config and session start
require_once 'auth_check.php';  // This will redirect and exit if not authenticated

// If we reach here, authentication passed
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>EcoBlue Client Portal | Premium Dashboard</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
    background: linear-gradient(135deg, #f5f7f5 0%, #e8efe8 100%);
    color: #1a2e1f;
    overflow-x: hidden;
  }

  :root {
    --primary: #1e4a3a;
    --primary-dark: #0f3326;
    --primary-light: #52b788;
    --accent: #ffb347;
    --gray-light: #f8faf8;
    --gray-border: #e2ece2;
    --text-muted: #5a6e5a;
  }

  /* Premium Sidebar */
  .dashboard-container {
    display: flex;
    min-height: 100vh;
  }

  .sidebar {
    width: 280px;
    background: linear-gradient(180deg, #0f2a1c 0%, #081a10 100%);
    color: #e8f0e8;
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    z-index: 1000;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow-y: auto;
    box-shadow: 4px 0 24px rgba(0, 0, 0, 0.12);
  }

  .sidebar-header {
    padding: 28px 24px;
    border-bottom: 1px solid rgba(82, 183, 136, 0.2);
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .sidebar-header img {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    border: 2px solid #52b788;
    object-fit: cover;
    transition: transform 0.3s;
  }

  .sidebar-header img:hover {
    transform: scale(1.05);
  }

  .sidebar-header h4 {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0;
    background: linear-gradient(135deg, #fff, #c8e6c9);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }

  .sidebar-header p {
    font-size: 0.7rem;
    opacity: 0.65;
    margin: 0;
  }

  .sidebar-nav {
    padding: 24px 0;
  }

  .sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 24px;
    color: #c8e0c8;
    text-decoration: none;
    transition: all 0.25s;
    font-size: 0.9rem;
    font-weight: 500;
    border-left: 3px solid transparent;
    margin: 4px 0;
  }

  .sidebar-nav a i {
    width: 24px;
    font-size: 1.1rem;
    color: #74c69d;
    transition: transform 0.2s;
  }

  .sidebar-nav a:hover,
  .sidebar-nav a.active {
    background: rgba(82, 183, 136, 0.12);
    border-left-color: #52b788;
    color: white;
  }

  .sidebar-nav a:hover i {
    transform: translateX(4px);
  }

  .logout-link {
    margin-top: 32px;
    border-top: 1px solid rgba(82, 183, 136, 0.2);
    padding-top: 20px;
  }

  /* Main Content */
  .main-content {
    flex: 1;
    margin-left: 280px;
    padding: 28px 36px;
  }

  /* Top Bar */
  .top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 16px;
  }

  .welcome-text h2 {
    font-size: 1.8rem;
    font-weight: 700;
    background: linear-gradient(135deg, #1a3a2a, #2d6a4f);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin: 0;
  }

  .welcome-text p {
    color: #5a6e5a;
    margin: 6px 0 0;
    font-size: 0.9rem;
  }

  .user-badge {
    display: flex;
    align-items: center;
    gap: 16px;
    background: white;
    padding: 8px 24px;
    border-radius: 60px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2ece2;
  }

  .user-badge i {
    font-size: 1.6rem;
    color: #2d6a4f;
  }

  /* Premium Stat Cards */
  .stat-card {
    background: white;
    border-radius: 28px;
    padding: 22px 18px;
    transition: all 0.3s;
    border: 1px solid #e2ece2;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
    position: relative;
    overflow: hidden;
  }

  .stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: #52b788;
    transition: width 0.3s;
  }

  .stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 35px rgba(30, 74, 58, 0.12);
    border-color: #52b788;
  }

  .stat-card i {
    font-size: 2.2rem;
    color: #2d6a4f;
    margin-bottom: 12px;
  }

  .stat-card h3 {
    font-size: 1.8rem;
    font-weight: 800;
    margin: 0;
    color: #1a3a2a;
  }

  .stat-card p {
    color: #5a6e5a;
    margin: 6px 0 0;
    font-size: 0.8rem;
    font-weight: 500;
  }

  /* Section Cards */
  .section-card {
    background: white;
    border-radius: 28px;
    padding: 28px;
    margin-bottom: 32px;
    border: 1px solid #e2ece2;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    transition: box-shadow 0.3s;
  }

  .section-card:hover {
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
  }

  .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 2px solid #e8f0e8;
    padding-bottom: 16px;
  }

  .section-header h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1a3a2a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .section-header h3 i {
    color: #52b788;
    font-size: 1.3rem;
  }

  /* Tables */
  .payment-table {
    width: 100%;
    border-collapse: collapse;
  }

  .payment-table th,
  .payment-table td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #e8f0e8;
  }

  .payment-table th {
    font-weight: 700;
    color: #1e4a3a;
    background: #fafdfa;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
  }

  .status-paid {
    background: #d4ecd4;
    color: #1e4a3a;
    padding: 5px 14px;
    border-radius: 40px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-block;
  }

  .status-pending {
    background: #fff3e0;
    color: #c96b2c;
    padding: 5px 14px;
    border-radius: 40px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-block;
  }

  /* Payment Methods */
  .payment-methods {
    display: flex;
    gap: 16px;
    margin-bottom: 24px;
    flex-wrap: wrap;
  }

  .method-btn {
    flex: 1;
    padding: 16px 12px;
    border: 2px solid #e2ece2;
    border-radius: 20px;
    background: white;
    cursor: pointer;
    transition: all 0.25s;
    text-align: center;
    font-weight: 600;
  }

  .method-btn i {
    font-size: 1.6rem;
    display: block;
    margin-bottom: 8px;
  }

  .method-btn.active {
    border-color: #2d6a4f;
    background: #e8f3e8;
    color: #1e4a3a;
  }

  .btn-pay {
    background: linear-gradient(135deg, #2d6a4f, #1e4a3a);
    color: white;
    padding: 14px 24px;
    border-radius: 50px;
    font-weight: 700;
    width: 100%;
    border: none;
    transition: all 0.25s;
    font-size: 1rem;
  }

  .btn-pay:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(30, 74, 58, 0.3);
  }

  .btn-outline-success-custom {
    background: transparent;
    border: 2px solid #52b788;
    color: #2d6a4f;
    padding: 8px 20px;
    border-radius: 40px;
    font-weight: 600;
    transition: all 0.25s;
  }

  .btn-outline-success-custom:hover {
    background: #52b788;
    color: white;
  }

  /* Complaint Items */
  .complaint-item {
    background: #fafdfa;
    border-radius: 20px;
    padding: 18px;
    margin-bottom: 14px;
    border: 1px solid #e2ece2;
    transition: all 0.2s;
  }

  .complaint-item:hover {
    border-color: #52b788;
    background: white;
  }

  .complaint-status {
    font-size: 0.7rem;
    padding: 5px 12px;
    border-radius: 30px;
    font-weight: 600;
  }

  .status-resolved {
    background: #d4ecd4;
    color: #1e4a3a;
  }

  .status-pending-complaint {
    background: #fff3e0;
    color: #c96b2c;
  }

  /* Form Elements */
  .form-control-premium {
    width: 100%;
    padding: 14px 18px;
    border-radius: 20px;
    border: 1.5px solid #e2ece2;
    font-size: 0.9rem;
    transition: all 0.25s;
  }

  .form-control-premium:focus {
    border-color: #52b788;
    outline: none;
    box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15);
  }

  /* Chart */
  .chart-container {
    max-height: 280px;
    position: relative;
  }

  /* Mobile Menu */
  .mobile-menu-btn {
    display: none;
    background: white;
    border: 1px solid #e2ece2;
    padding: 10px 18px;
    border-radius: 40px;
    cursor: pointer;
    font-weight: 600;
  }

  .overlay-dashboard {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1050;
  }

  /* Alert Success */
  .alert-success-custom {
    background: #d4ecd4;
    border-radius: 20px;
    padding: 14px 20px;
    color: #1e4a3a;
    font-weight: 500;
  }

  @media (max-width: 992px) {
    .sidebar {
      left: -280px;
      z-index: 1100;
    }
    .sidebar.active {
      left: 0;
    }
    .main-content {
      margin-left: 0;
    }
    .mobile-menu-btn {
      display: block;
    }
    .overlay-dashboard.active {
      display: block;
    }
  }

  @media (max-width: 768px) {
    .main-content {
      padding: 20px;
    }
    .welcome-text h2 {
      font-size: 1.4rem;
    }
    .stat-card h3 {
      font-size: 1.3rem;
    }
    .payment-table {
      font-size: 0.75rem;
    }
  }
</style>
</head>
<body>

<div class="dashboard-container">
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%232d6a4f'/%3E%3Ctext x='50' y='67' font-size='40' text-anchor='middle' fill='white' font-weight='bold'%3EE%3C/text%3E%3C/svg%3E" alt="EcoBlue">
      <div>
        <h4>EcoBlue Portal</h4>
        <p>Client Dashboard</p>
      </div>
    </div>
    <div class="sidebar-nav">
      <a href="#" class="active" data-tab="dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a href="#" data-tab="payments"><i class="fas fa-credit-card"></i> Make Payment</a>
      <a href="#" data-tab="history"><i class="fas fa-clock"></i> Payment History</a>
      <a href="#" data-tab="complaints"><i class="fas fa-comment-dots"></i> Complaints</a>
      <a href="#" data-tab="profile"><i class="fas fa-user-circle"></i> Profile</a>
      <div class="logout-link">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
  </div>

  <div class="overlay-dashboard" id="overlayDashboard"></div>

  <div class="main-content">
    <div class="top-bar">
      <div>
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fas fa-bars"></i> Menu</button>
      </div>
      <div class="user-badge">
        <i class="fas fa-building"></i>
        <div>
          <strong><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Greenfield Industries'); ?></strong><br>
          <small style="font-size: 0.7rem;"><?php echo ucfirst(htmlspecialchars($_SESSION['account_type'] ?? 'Client')); ?></small>
        </div>
      </div>
    </div>

    <!-- Dashboard Tab -->
    <div id="dashboardTab">
      <div class="welcome-text mb-4">
        <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Valued Customer'); ?></h2>
        <p>Your waste management ecosystem at a glance</p>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
          <div class="stat-card">
            <i class="fas fa-wallet"></i>
            <h3>?245,500</h3>
            <p>Total Paid (YTD)</p>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-card">
            <i class="fas fa-hourglass-half"></i>
            <h3>?32,500</h3>
            <p>Pending Balance</p>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <h3>12</h3>
            <p>Completed Pickups</p>
          </div>
        </div>
        <div class="col-md-3 col-6">
          <div class="stat-card">
            <i class="fas fa-calendar-week"></i>
            <h3>2</h3>
            <p>Upcoming Services</p>
          </div>
        </div>
      </div>

      <div class="section-card">
        <div class="section-header">
          <h3><i class="fas fa-chart-line"></i> Payment Trends</h3>
        </div>
        <div class="chart-container">
          <canvas id="paymentChart"></canvas>
        </div>
      </div>

      <div class="section-card">
        <div class="section-header">
          <h3><i class="fas fa-receipt"></i> Recent Transactions</h3>
          <button class="btn-outline-success-custom" onclick="showTab('history')">View All</button>
        </div>
        <div class="table-responsive">
          <table class="payment-table">
            <thead>
              <tr><th>Date</th><th>Invoice</th><th>Amount</th><th>Status</th></tr>
            </thead>
            <tbody id="recentPaymentsBody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Make Payment Tab -->
    <div id="paymentsTab" style="display: none;">
      <div class="section-card">
        <div class="section-header">
          <h3><i class="fas fa-credit-card"></i> Secure Payment</h3>
        </div>
        <div class="row">
          <div class="col-lg-6">
            <div class="alert alert-success-custom mb-4">
              <i class="fas fa-info-circle"></i> Outstanding: <strong>?32,500.00</strong>
            </div>
            <label class="fw-semibold mb-2">Payment Method</label>
            <div class="payment-methods">
              <div class="method-btn active" data-method="card"><i class="fab fa-cc-visa"></i> Card</div>
              <div class="method-btn" data-method="transfer"><i class="fas fa-university"></i> Bank</div>
              <div class="method-btn" data-method="ussd"><i class="fas fa-mobile-alt"></i> USSD</div>
            </div>
            <div class="mb-3">
              <label class="fw-semibold mb-2">Amount (?)</label>
              <input type="number" id="paymentAmount" class="form-control-premium" value="32500">
            </div>
            <button class="btn-pay" id="processPaymentBtn"><i class="fas fa-lock"></i> Process Payment</button>
            <div id="paymentMessage" class="mt-3" style="display:none;"></div>
          </div>
          <div class="col-lg-6">
            <div class="p-4 bg-light rounded-4" style="background:#f8faf8; border-radius:24px;">
              <i class="fas fa-shield-alt text-success fs-1 mb-2"></i>
              <h5>100% Secure Transactions</h5>
              <p class="text-muted small">All payments are encrypted and PCI compliant. Receipts sent instantly to your registered email.</p>
              <hr class="my-3">
              <div><i class="fas fa-check-circle text-success me-2"></i> Instant confirmation</div>
              <div><i class="fas fa-check-circle text-success me-2 mt-2"></i> 24/7 payment support</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment History Tab -->
    <div id="historyTab" style="display: none;">
      <div class="section-card">
        <div class="section-header">
          <h3><i class="fas fa-history"></i> Full Payment History</h3>
        </div>
        <div class="table-responsive">
          <table class="payment-table">
            <thead><tr><th>Date</th><th>Invoice</th><th>Description</th><th>Amount</th><th>Status</th><th>Receipt</th></tr></thead>
            <tbody id="fullHistoryBody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Complaints Tab -->
    <div id="complaintsTab" style="display: none;">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="section-card">
            <div class="section-header">
              <h3><i class="fas fa-pen-alt"></i> Lodge Complaint</h3>
            </div>
            <select id="complaintCategory" class="form-control-premium mb-3">
              <option value="">Select Issue Type</option>
              <option>Missed Collection</option>
              <option>Billing Issue</option>
              <option>Damaged Bin</option>
              <option>Staff Conduct</option>
              <option>Other</option>
            </select>
            <textarea id="complaintMessage" rows="4" class="form-control-premium mb-3" placeholder="Describe your issue in detail..."></textarea>
            <button class="btn-pay" id="submitComplaintBtn"><i class="fas fa-paper-plane"></i> Submit Complaint</button>
            <div id="complaintFeedback" class="mt-3"></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="section-card">
            <div class="section-header">
              <h3><i class="fas fa-list-ul"></i> My Complaints</h3>
            </div>
            <div id="complaintsList"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Profile Tab -->
    <div id="profileTab" style="display: none;">
      <div class="section-card">
        <div class="section-header">
          <h3><i class="fas fa-user-edit"></i> Account Profile</h3>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3"><strong>Full Name:</strong> <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'N/A'); ?></div>
            <div class="mb-3"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email'] ?? 'N/A'); ?></div>
            <div class="mb-3"><strong>Account Type:</strong> <?php echo ucfirst(htmlspecialchars($_SESSION['account_type'] ?? 'N/A')); ?></div>
            <div class="mb-3"><strong>Account ID:</strong> ECO-<?php echo htmlspecialchars($_SESSION['user_id'] ?? '0000'); ?></div>
          </div>
          <div class="col-md-6">
            <div class="mb-3"><strong>Service Plan:</strong> Premium Commercial</div>
            <div class="mb-3"><strong>Next Billing:</strong> April 15, 2026</div>
            <div class="mb-3"><strong>Schedule:</strong> Mon, Wed, Fri</div>
            <button class="btn-outline-success-custom mt-2" onclick="showTab('payments')"><i class="fas fa-arrow-right"></i> Make Payment</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Sample Payment Data
  const paymentHistory = [
    { date: "2026-02-15", invoice: "INV-001", desc: "Monthly Collection Fee", amount: 45000, status: "paid" },
    { date: "2026-01-15", invoice: "INV-002", desc: "January Service", amount: 45000, status: "paid" },
    { date: "2025-12-20", invoice: "INV-003", desc: "December + Recycling", amount: 52000, status: "paid" },
    { date: "2026-03-10", invoice: "INV-004", desc: "March Invoice", amount: 32500, status: "pending" },
    { date: "2025-11-10", invoice: "INV-005", desc: "November Services", amount: 45000, status: "paid" },
    { date: "2025-10-05", invoice: "INV-006", desc: "October + Special", amount: 58000, status: "paid" },
  ];

  const recentPayments = paymentHistory.slice(0, 3);
  let paymentChart;

  function initChart() {
    const ctx = document.getElementById('paymentChart').getContext('2d');
    paymentChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb'],
        datasets: [{
          label: 'Payment (?)',
          data: [45000, 58000, 45000, 52000, 45000, 32500],
          backgroundColor: '#52b788',
          borderRadius: 10,
          barPercentage: 0.65
        }]
      },
      options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'top' } } }
    });
  }

  function loadRecentPayments() {
    document.getElementById('recentPaymentsBody').innerHTML = recentPayments.map(p => `
      <tr>
        <td>${p.date}</td>
        <td>${p.invoice}</td>
        <td>?${p.amount.toLocaleString()}</td>
        <td><span class="status-${p.status}">${p.status === 'paid' ? 'Paid' : 'Pending'}</span></td>
      </tr>
    `).join('');
  }

  function loadFullHistory() {
    document.getElementById('fullHistoryBody').innerHTML = paymentHistory.map(p => `
      <tr>
        <td>${p.date}</td>
        <td>${p.invoice}</td>
        <td>${p.desc}</td>
        <td>?${p.amount.toLocaleString()}</td>
        <td><span class="status-${p.status}">${p.status === 'paid' ? 'Paid' : 'Pending'}</span></td>
        <td>${p.status === 'paid' ? '<i class="fas fa-download text-success"></i>' : '--'}</td>
      </tr>
    `).join('');
  }

  let complaints = [
    { id: 1, category: "Missed Collection", message: "Scheduled pickup missed on Feb 28", date: "2026-03-01", status: "resolved" },
    { id: 2, category: "Billing Issue", message: "Invoice amount seems higher than usual", date: "2026-03-05", status: "pending" }
  ];

  function loadComplaints() {
    const container = document.getElementById('complaintsList');
    if (complaints.length === 0) { container.innerHTML = '<div class="text-center text-muted p-4">No complaints yet.</div>'; return; }
    container.innerHTML = complaints.map(c => `
      <div class="complaint-item">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
          <div><strong><i class="fas fa-tag"></i> ${c.category}</strong><p class="mb-1 mt-1 small">${c.message}</p><small class="text-muted">${c.date}</small></div>
          <span class="complaint-status status-${c.status === 'resolved' ? 'resolved' : 'pending-complaint'}">${c.status === 'resolved' ? 'Resolved ?' : 'Under Review'}</span>
        </div>
      </div>
    `).join('');
  }

  function showTab(tabName) {
    document.querySelectorAll('.sidebar-nav a').forEach(link => link.classList.remove('active'));
    document.querySelector(`.sidebar-nav a[data-tab="${tabName}"]`)?.classList.add('active');
    ['dashboard', 'payments', 'history', 'complaints', 'profile'].forEach(t => document.getElementById(t + 'Tab').style.display = 'none');
    document.getElementById(tabName + 'Tab').style.display = 'block';
    if (tabName === 'history') loadFullHistory();
    if (tabName === 'complaints') loadComplaints();
    if (window.innerWidth <= 992) { document.getElementById('sidebar').classList.remove('active'); document.getElementById('overlayDashboard').classList.remove('active'); }
  }

  // Payment Method Selection
  document.querySelectorAll('.method-btn').forEach(btn => {
    btn.addEventListener('click', function() { document.querySelectorAll('.method-btn').forEach(b => b.classList.remove('active')); this.classList.add('active'); });
  });

  document.getElementById('processPaymentBtn')?.addEventListener('click', function() {
    const amount = document.getElementById('paymentAmount').value;
    if (!amount || amount <= 0) { alert('Enter valid amount'); return; }
    const msgDiv = document.getElementById('paymentMessage');
    msgDiv.innerHTML = '<div class="alert alert-success-custom"><i class="fas fa-spinner fa-pulse"></i> Processing...</div>';
    msgDiv.style.display = 'block';
    setTimeout(() => {
      msgDiv.innerHTML = `<div class="alert alert-success-custom"><i class="fas fa-check-circle"></i> Payment of ?${Number(amount).toLocaleString()} successful! Receipt sent.</div>`;
      setTimeout(() => msgDiv.style.display = 'none', 4000);
    }, 1500);
  });

  document.getElementById('submitComplaintBtn')?.addEventListener('click', function() {
    const category = document.getElementById('complaintCategory').value;
    const message = document.getElementById('complaintMessage').value.trim();
    if (!category || !message) { alert('Please fill all fields'); return; }
    complaints.unshift({ id: Date.now(), category, message, date: new Date().toISOString().slice(0,10), status: 'pending' });
    loadComplaints();
    document.getElementById('complaintCategory').value = '';
    document.getElementById('complaintMessage').value = '';
    const fb = document.getElementById('complaintFeedback');
    fb.innerHTML = '<div class="alert alert-success-custom">Complaint submitted! We\'ll respond within 24hrs.</div>';
    setTimeout(() => fb.innerHTML = '', 4000);
  });

  // Mobile toggle
  const mobileBtn = document.getElementById('mobileMenuBtn'), sidebar = document.getElementById('sidebar'), overlayDash = document.getElementById('overlayDashboard');
  if(mobileBtn) mobileBtn.onclick = () => { sidebar.classList.toggle('active'); overlayDash.classList.toggle('active'); };
  if(overlayDash) overlayDash.onclick = () => { sidebar.classList.remove('active'); overlayDash.classList.remove('active'); };

  document.querySelectorAll('.sidebar-nav a[data-tab]').forEach(link => { link.addEventListener('click', (e) => { e.preventDefault(); showTab(link.getAttribute('data-tab')); }); });

  window.addEventListener('DOMContentLoaded', () => { loadRecentPayments(); initChart(); showTab('dashboard'); });
</script>
</body>
</html>