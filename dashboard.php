<?php

session_start();
require_once 'config.php';
require_once "auth_guard.php";

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);


// Set charset to UTF-8 for database connection
$conn->set_charset("utf8mb4");

/* ================= CURRENT MONTH & YEAR ================= */
$currentMonthNumber = date('m'); // 01-12
$currentMonthName   = date('F'); // March
$currentYear        = date('Y'); // 2026

/* ================= TABLE NAME ================= */
$tableName = "invoices";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE '$tableName'");
if ($tableCheck->num_rows == 0) {
    die("Table '$tableName' does not exist in database '$dbname'");
}

/* ================= DEBUG: Check what status values exist ================= */
$statusCheck = $conn->query("SELECT DISTINCT status, COUNT(*) as count FROM `$tableName` WHERE year = '$currentYear' GROUP BY status");
if ($statusCheck) {
    echo "<!-- Status values in database for $currentYear:\n";
    while($row = $statusCheck->fetch_assoc()) {
        echo "Status: '" . $row['status'] . "' - Count: " . $row['count'] . "\n";
    }
    echo "-->\n";
}

/* ================= SUMMARY DATA FOR CURRENT MONTH ONLY ================= */

// Modified queries to be more robust with month matching
$monthCondition = "(invoice_month = '$currentMonthName' OR invoice_month LIKE '%$currentMonthName%' OR MONTH(invoice_date) = $currentMonthNumber)";

// Total Bills Generated: count ALL records (invoices) for current month/year
$totalBillsResult = $conn->query("
    SELECT COUNT(*) AS total
    FROM `$tableName`
    WHERE year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$totalBills = ($totalBillsResult && $totalBillsResult->num_rows > 0) ? (int)$totalBillsResult->fetch_assoc()['total'] : 0;

// Proposed Amount: SUM of ALL amounts (both paid and unpaid) for current month/year
$proposedAmountResult = $conn->query("
    SELECT COALESCE(SUM(CAST(REPLACE(amount, ',', '') AS DECIMAL(15,2))), 0) AS total
    FROM `$tableName`
    WHERE year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$proposedAmount = ($proposedAmountResult && $proposedAmountResult->num_rows > 0) ? (float)$proposedAmountResult->fetch_assoc()['total'] : 0;

// Total Payments Made: SUM of amounts where status = 'PAID' for current month/year
$totalPaymentsResult = $conn->query("
    SELECT COALESCE(SUM(CAST(REPLACE(amount, ',', '') AS DECIMAL(15,2))), 0) AS total
    FROM `$tableName`
    WHERE UPPER(TRIM(status)) = 'PAID'
    AND year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$totalPayments = ($totalPaymentsResult && $totalPaymentsResult->num_rows > 0) ? (float)$totalPaymentsResult->fetch_assoc()['total'] : 0;

// Total Outstanding: SUM of amounts where status = 'UNPAID' for current month/year
$totalOutstandingResult = $conn->query("
    SELECT COALESCE(SUM(CAST(REPLACE(amount, ',', '') AS DECIMAL(15,2))), 0) AS total
    FROM `$tableName`
    WHERE UPPER(TRIM(status)) = 'UNPAID'
    AND year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$totalOutstanding = ($totalOutstandingResult && $totalOutstandingResult->num_rows > 0) ? (float)$totalOutstandingResult->fetch_assoc()['total'] : 0;

// Get count of paid invoices
$paidCountResult = $conn->query("
    SELECT COUNT(*) AS count
    FROM `$tableName`
    WHERE UPPER(TRIM(status)) = 'PAID'
    AND year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$paidCount = ($paidCountResult && $paidCountResult->num_rows > 0) ? (int)$paidCountResult->fetch_assoc()['count'] : 0;

// Get count of unpaid invoices
$unpaidCountResult = $conn->query("
    SELECT COUNT(*) AS count
    FROM `$tableName`
    WHERE UPPER(TRIM(status)) = 'UNPAID'
    AND year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$unpaidCount = ($unpaidCountResult && $unpaidCountResult->num_rows > 0) ? (int)$unpaidCountResult->fetch_assoc()['count'] : 0;

// Total Clients: distinct companies for current month/year
$clientsResult = $conn->query("
    SELECT COUNT(DISTINCT company_name) AS total
    FROM `$tableName`
    WHERE year = '$currentYear'
    AND ($monthCondition OR invoice_month = '$currentMonthName')
");
$totalClients = ($clientsResult && $clientsResult->num_rows > 0) ? (int)$clientsResult->fetch_assoc()['total'] : 0;

// Verification: Proposed Amount should equal Payments + Outstanding
$verificationTotal = $totalPayments + $totalOutstanding;
$verificationDiff = $proposedAmount - $verificationTotal;

/* ================= CALCULATE DYNAMIC METRICS ================= */
$collectionRate = ($proposedAmount > 0) ? round(($totalPayments / $proposedAmount) * 100, 2) : 0;
$outstandingPercentage = ($proposedAmount > 0) ? round(($totalOutstanding / $proposedAmount) * 100, 2) : 0;
$avgOutstandingPerClient = ($totalClients > 0) ? round($totalOutstanding / $totalClients, 2) : 0;
$estimatedPayingClients = ($totalPayments > 0) ? ceil($totalPayments / 5000) : 0;
$nonPayingClients = max($totalClients - $estimatedPayingClients, 0);
$collectionEfficiency = ($proposedAmount > 0) ? round(($totalPayments / $proposedAmount) * 100, 2) : 0;

// Determine risk level
if ($collectionRate >= 80) {
    $riskLevel = "LOW";
    $riskColor = "#2ecc71";
    $riskIcon = "fa-check-circle";
} elseif ($collectionRate >= 50) {
    $riskLevel = "MODERATE";
    $riskColor = "#f39c12";
    $riskIcon = "fa-exclamation-circle";
} elseif ($collectionRate >= 20) {
    $riskLevel = "HIGH";
    $riskColor = "#e67e22";
    $riskIcon = "fa-exclamation-triangle";
} else {
    $riskLevel = "CRITICAL";
    $riskColor = "#e74c3c";
    $riskIcon = "fa-skull-crosswalk";
}

// Business health status
if ($collectionRate > 95) {
    $healthStatus = "EXCELLENT";
    $healthColor = "#2ecc71";
} elseif ($collectionRate > 80) {
    $healthStatus = "GOOD";
    $healthColor = "#27ae60";
} elseif ($collectionRate > 50) {
    $healthStatus = "FAIR";
    $healthColor = "#f39c12";
} elseif ($collectionRate > 20) {
    $healthStatus = "POOR";
    $healthColor = "#e67e22";
} else {
    $healthStatus = "CRITICAL";
    $healthColor = "#e74c3c";
}

/* ================= DATA FOR CHART ================= */
$chartLabels = ['Proposed Amount', 'Total Payments Made', 'Total Outstanding'];
$chartData   = [$proposedAmount, $totalPayments, $totalOutstanding];

// Format currency function with Naira symbol
function formatMoney($amount) {
    return '?' . number_format($amount, 2);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>EcoBlue Waste Management Company Ltd - Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ================= STYLES ================= */
body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#f4f6f8;color:#1b263b;}
.sidebar{width:250px;height:100vh;position:fixed;background:#0d1b2a;color:white;padding-top:20px;display:flex;flex-direction:column;align-items:center;z-index:100;justify-content:flex-start;overflow-y:auto;}
.sidebar a{display:flex;align-items:center;width:90%;padding:12px 15px;margin:5px 0;color:#ccc;text-decoration:none;font-weight:bold;border-radius:8px;transition:0.3s;font-size:16px;}
.sidebar a:hover{background:#1b3a57;color:#fff;transform:translateX(5px);}
.sidebar a i{margin-right:10px;font-size:18px;}
.sidebar .section-heading{width:100%;text-align:center;font-size:14px;font-weight:bold;color:#00ffff;margin-top:15px;margin-bottom:5px;border-top:1px solid #2c3e50;padding-top:10px;}
.sidebar .contact-heading{width:100%;text-align:center;font-size:16px;font-weight:bold;color:#00ffff;margin-top:20px;margin-bottom:10px;}
.sidebar .social-links{width:100%;display:flex;justify-content:center;gap:15px;margin-bottom:10px;}
.sidebar .social-links a{color:#fff;font-size:20px;transition:0.3s;}
.sidebar .social-links a:hover{color:#00bfff;}
.sidebar .contact-info{width:100%;text-align:center;font-size:14px;color:#00bfff;font-weight:bold;padding:5px 0;}
.main{margin-left:250px;padding:30px;}
.header-container{text-align:center;margin-bottom:30px;}
.company-title-top{font-size:36px;font-weight:800;color:#fff;background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);padding:25px 35px;border-radius:15px;box-shadow:0 8px 25px rgba(0,0,0,0.35);display:inline-block;margin-bottom:8px;letter-spacing:1px;text-transform:uppercase;transition: transform 0.3s;}
.company-title-top:hover{transform: scale(1.02);}
.company-title-top::after{content:"";display:block;width:80px;height:4px;background:#f1c40f;margin:15px auto 0 auto;border-radius:2px;}
.live-clock{font-size:18px;color:#2c3e50;margin-bottom:30px;font-weight:600;}
.cards{display:flex;gap:20px;flex-wrap:wrap;margin-bottom:30px;}
.card{padding:20px;flex:1;min-width:220px;border-radius:12px;display:flex;align-items:center;gap:15px;color:white;font-weight:bold;transition: transform 0.3s, box-shadow 0.3s, background 0.6s;}
.card i{font-size:40px;}
.card h3{margin:0;font-size:16px;}
.card h2{margin-top:5px;font-size:22px;}
.card-bills{background: linear-gradient(135deg,#3498db,#2980b9);}
.card-bills:hover{transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.25);}
.card-proposed{background: linear-gradient(135deg,#f1c40f,#f39c12);}
.card-proposed:hover{transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.25);}
.card-payments{background: linear-gradient(135deg,#2ecc71,#27ae60);}
.card-payments:hover{transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.25);}
.card-outstanding{background: linear-gradient(135deg,#e74c3c,#c0392b);}
.card-outstanding:hover{transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.25);}
.card-clients{background: linear-gradient(135deg,#9b59b6,#8e44ad);}
.card-clients:hover{transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.25);}
.chart-box{background:white;padding:25px;border-radius:12px;box-shadow:0 5px 25px rgba(0,0,0,0.15);max-width:700px;margin:auto;margin-bottom:30px;text-align:center;transition: transform 0.3s, box-shadow 0.3s;}
.chart-box:hover{transform: translateY(-5px); box-shadow:0 12px 25px rgba(0,0,0,0.2);}
.month-badge{background:#3498db;color:white;padding:8px 25px;border-radius:50px;display:inline-block;margin-bottom:20px;font-weight:bold;font-size:18px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.month-badge i{margin-right:8px;}
.summary-container{background:white;border-radius:15px;padding:25px;margin-bottom:30px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
.summary-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;}
.summary-title{font-size:24px;font-weight:bold;color:#1b263b;display:flex;align-items:center;gap:10px;}
.risk-badge{padding:8px 20px;border-radius:50px;font-weight:bold;font-size:18px;display:inline-flex;align-items:center;gap:10px;}
.metrics-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px;margin-bottom:25px;}
.metric-card{background:#f8f9fa;border-radius:12px;padding:20px;border-left:5px solid;transition:transform 0.3s;}
.metric-card:hover{transform:translateY(-3px);box-shadow:0 8px 15px rgba(0,0,0,0.1);}
.metric-title{font-size:14px;color:#7f8c8d;margin-bottom:8px;display:flex;align-items:center;gap:8px;}
.metric-value{font-size:28px;font-weight:bold;color:#2c3e50;margin-bottom:5px;}
.metric-subtitle{font-size:13px;color:#95a5a6;}
.progress-container{margin-top:15px;}
.progress-bar{height:10px;background:#ecf0f1;border-radius:5px;overflow:hidden;margin-bottom:5px;}
.progress-fill{height:100%;background:linear-gradient(90deg,#3498db,#2980b9);border-radius:5px;transition:width 1s ease-in-out;}
.insights-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-top:25px;padding-top:25px;border-top:2px solid #ecf0f1;}
.insight-item{display:flex;align-items:center;gap:15px;}
.insight-icon{width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;}
.insight-content h4{margin:0 0 5px 0;font-size:16px;color:#7f8c8d;}
.insight-content p{margin:0;font-size:18px;font-weight:bold;color:#2c3e50;}
.warning-box{background:#fff3cd;border:1px solid #ffc107;border-radius:10px;padding:20px;margin-top:25px;display:flex;align-items:center;gap:15px;}
.warning-icon{font-size:30px;color:#856404;}
.warning-text{color:#856404;font-weight:500;}
.recommendations{margin-top:25px;}
.recommendation-item{display:flex;align-items:center;gap:15px;padding:12px;border-bottom:1px solid #ecf0f1;}
.recommendation-item:last-child{border-bottom:none;}
.recommendation-item i{width:25px;color:#27ae60;}
.status-note{background:#e8f4fd;border-left:4px solid #3498db;padding:12px 15px;margin-bottom:20px;border-radius:8px;font-size:14px;}
.verification-note{background:#f0f0f0;border-left:4px solid #95a5a6;padding:8px 15px;margin-bottom:15px;border-radius:8px;font-size:12px;color:#7f8c8d;}
@media(max-width:1024px){.main{padding:20px;}}
@media(max-width:768px){.sidebar{width:100%;height:auto;position:relative;flex-direction:row;justify-content:space-around;padding:10px 0;}.sidebar a{margin:0 5px;padding:10px;font-size:14px;flex:1;justify-content:center;}.main{margin-left:0;padding:15px;}.cards{flex-direction:column;}}
@media(max-width:480px){.company-title-top{font-size:28px;padding:20px 25px;}}
</style>
</head>
<body>

<div class="sidebar">
    <div>
       <a href="dashboard.php"><i class="fa-solid fa-house"></i>Home</a>
       <a href="bills.php"><i class="fa-solid fa-file-invoice"></i>Bills Generated</a>
       <a href="payments.php"><i class="fa-solid fa-hand-holding-dollar"></i>Payments Made</a>
       <a href="outstanding.php"><i class="fa-solid fa-exclamation-triangle"></i>Total Outstanding</a>
       <a href="clients.php"><i class="fa-solid fa-users"></i>Clients</a>
    </div>
    
    <div class="section-heading">
        <i class="fa-solid fa-receipt"></i> Billing Pages
    </div>
    <div>
        <a href="billingdb.php"><i class="fa-solid fa-file-invoice-dollar"></i>Billing (Auto)</a>
        <a href="billing.html"><i class="fa-solid fa-language"></i>Billing (Man)</a>
        <a href="billkg.html"><i class="fa-solid fa-language"></i>Billing (KG/Man)</a>
        <a href="billkg.php"><i class="fa-solid fa-language"></i>Billing (KG/Auto)</a>
    </div>
    
    <div class="section-heading">
        <i class="fa-solid fa-receipt"></i> Receipt Pages
    </div>
    <div>
        <a href="receipt.html"><i class="fa-solid fa-receipt"></i>Receipt Manager (Man)</a>
        <a href="print_receipts.php"><i class="fa-solid fa-print"></i>Receipt Manager (Auto)</a>
    </div>
    
    <br>
    <div class="contact-heading">Contact Us</div>
    <div class="social-links">
        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
    </div>
    <div class="contact-info">
        Contact us: info@ecoblue.com.ng | Phone: 08128928075
    </div>
    <br><br>
    <a href="https://5x.kuj.com.ng/"><small>Powered by 5X Continental Ltd<br><center>5x.kuj.com.ng</center></small></a>
</div>

<div class="main">
    <div class="header-container">
        <div class="company-title-top">EcoBlue Waste Management Company Ltd Dashboard</div>
        <div class="live-clock" id="liveClock"></div>
    </div>

    <div style="text-align: center;">
        <div class="month-badge">
            <i class="fa-solid fa-calendar-alt"></i> 
            Showing: <?php echo $currentMonthName . ' ' . $currentYear; ?>
        </div>
    </div>

    <!-- Show message if no data found -->
    <?php if ($totalBills == 0): ?>
    <div class="status-note" style="background: #fff3cd; border-left-color: #ffc107;">
        <i class="fa-solid fa-info-circle" style="margin-right: 10px; color: #ffc107;"></i>
        <strong>No invoices found for <?php echo $currentMonthName . ' ' . $currentYear; ?>.</strong> 
        Please add some invoices to see the dashboard data.
    </div>
    <?php endif; ?>

    <?php if ($totalBills > 0): ?>
    <div class="status-note">
        <i class="fa-solid fa-info-circle" style="margin-right: 10px; color: #3498db;"></i>
        <strong>Payment Status Summary:</strong> 
        <span style="color: #27ae60;">Paid Invoices: <?php echo $paidCount; ?></span> | 
        <span style="color: #e74c3c;">Unpaid Invoices: <?php echo $unpaidCount; ?></span> | 
        Total Invoices: <?php echo $totalBills; ?>
    </div>
    <?php endif; ?>

    <div class="cards">
        <div class="card card-bills">
            <i class="fa-solid fa-file-invoice"></i>
            <div>
                <h3>Total Bills Generated</h3>
                <h2><?php echo $totalBills; ?></h2>
                <small style="font-size:12px">Total invoices for <?php echo $currentMonthName; ?></small>
            </div>
        </div>
        <div class="card card-proposed">
            <i class="fa-solid fa-coins"></i>
            <div>
                <h3>Proposed Amount</h3>
                <h2><?php echo formatMoney($proposedAmount); ?></h2>
                <small style="font-size:12px">All records (PAID + UNPAID)</small>
            </div>
        </div>
        <div class="card card-payments">
            <i class="fa-solid fa-hand-holding-dollar"></i>
            <div>
                <h3>Total Payments Made</h3>
                <h2><?php echo formatMoney($totalPayments); ?></h2>
                <small style="font-size:12px">Status: PAID (<?php echo $paidCount; ?> invoices)</small>
            </div>
        </div>
        <div class="card card-outstanding">
            <i class="fa-solid fa-exclamation-triangle"></i>
            <div>
                <h3>Total Outstanding</h3>
                <h2><?php echo formatMoney($totalOutstanding); ?></h2>
                <small style="font-size:12px">Status: UNPAID (<?php echo $unpaidCount; ?> invoices)</small>
            </div>
        </div>
        <div class="card card-clients">
            <i class="fa-solid fa-users"></i>
            <div>
                <h3>Clients</h3>
                <h2><?php echo $totalClients; ?></h2>
                <small style="font-size:12px">Active clients this month</small>
            </div>
        </div>
    </div>

    <?php if ($totalBills > 0): ?>
    <div class="summary-container">
        <div class="summary-header">
            <div class="summary-title">
                <i class="fa-solid fa-chart-pie" style="color: #3498db;"></i>
                Financial Health Summary - <?php echo $currentMonthName . ' ' . $currentYear; ?>
            </div>
            <div class="risk-badge" style="background: <?php echo $riskColor; ?>20; color: <?php echo $riskColor; ?>; border: 2px solid <?php echo $riskColor; ?>">
                <i class="fa-solid <?php echo $riskIcon; ?>"></i>
                <?php echo $riskLevel; ?> RISK LEVEL
            </div>
        </div>

        <div class="metrics-grid">
            <div class="metric-card" style="border-left-color: #3498db;">
                <div class="metric-title">
                    <i class="fa-solid fa-percent" style="color: #3498db;"></i>
                    Collection Rate
                </div>
                <div class="metric-value"><?php echo $collectionRate; ?>%</div>
                <div class="metric-subtitle">Industry Standard: >95%</div>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo min($collectionRate, 100); ?>%; background: <?php echo $collectionRate > 80 ? '#2ecc71' : ($collectionRate > 50 ? '#f39c12' : '#e74c3c'); ?>"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; color: #7f8c8d;">
                        <span>0%</span>
                        <span>50%</span>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <div class="metric-card" style="border-left-color: #e74c3c;">
                <div class="metric-title">
                    <i class="fa-solid fa-exclamation-triangle" style="color: #e74c3c;"></i>
                    Outstanding Percentage
                </div>
                <div class="metric-value"><?php echo $outstandingPercentage; ?>%</div>
                <div class="metric-subtitle">Of total proposed amount</div>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo min($outstandingPercentage, 100); ?>%; background: #e74c3c;"></div>
                    </div>
                </div>
            </div>

            <div class="metric-card" style="border-left-color: #9b59b6;">
                <div class="metric-title">
                    <i class="fa-solid fa-users" style="color: #9b59b6;"></i>
                    Average Outstanding per Client
                </div>
                <div class="metric-value"><?php echo formatMoney($avgOutstandingPerClient); ?></div>
                <div class="metric-subtitle">Across <?php echo $totalClients; ?> active clients</div>
            </div>
        </div>

        <div style="text-align: center; margin-bottom: 20px;">
            <div style="display: inline-block; padding: 10px 30px; border-radius: 50px; background: <?php echo $healthColor; ?>20; color: <?php echo $healthColor; ?>; font-weight: bold; font-size: 20px;">
                <i class="fa-solid fa-heart-pulse"></i>
                Business Health: <?php echo $healthStatus; ?>
            </div>
        </div>

        <div class="insights-grid">
            <div class="insight-item">
                <div class="insight-icon" style="background: #3498db20; color: #3498db;">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div class="insight-content">
                    <h4>Average Bill Value</h4>
                    <p><?php echo formatMoney($proposedAmount / max($totalBills, 1)); ?></p>
                </div>
            </div>

            <div class="insight-item">
                <div class="insight-icon" style="background: #2ecc7120; color: #2ecc71;">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <div class="insight-content">
                    <h4>Estimated Paying Clients</h4>
                    <p><?php echo $estimatedPayingClients; ?> out of <?php echo $totalClients; ?></p>
                </div>
            </div>

            <div class="insight-item">
                <div class="insight-icon" style="background: #e74c3c20; color: #e74c3c;">
                    <i class="fa-solid fa-users-slash"></i>
                </div>
                <div class="insight-content">
                    <h4>Non-Paying Clients</h4>
                    <p><?php echo $nonPayingClients; ?> clients</p>
                </div>
            </div>

            <div class="insight-item">
                <div class="insight-icon" style="background: #f39c1220; color: #f39c12;">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div class="insight-content">
                    <h4>Collection Efficiency</h4>
                    <p><?php echo $collectionEfficiency; ?>%</p>
                </div>
            </div>
        </div>

        <?php if ($collectionRate < 20): ?>
        <div class="warning-box">
            <div class="warning-icon">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div class="warning-text">
                <strong>CRITICAL WARNING:</strong> Your collection rate is only <?php echo $collectionRate; ?>%. This means 
                <strong><?php echo formatMoney($proposedAmount - $totalPayments); ?></strong> of work has been done but not paid for.
                Immediate action required to avoid cash flow crisis.
            </div>
        </div>
        <?php endif; ?>

        <div class="recommendations">
            <h3 style="color: #2c3e50; margin-bottom: 15px;">
                <i class="fa-solid fa-list-check"></i>
                Recommended Actions Based on Your Data
            </h3>
            
            <?php if ($collectionRate < 10): ?>
            <div class="recommendation-item">
                <i class="fa-solid fa-circle-exclamation" style="color: #e74c3c;"></i>
                <span><strong>EMERGENCY:</strong> Contact ALL <?php echo $totalClients; ?> clients immediately about outstanding payments</span>
            </div>
            <div class="recommendation-item">
                <i class="fa-solid fa-phone" style="color: #3498db;"></i>
                <span>Call top 20 debtors with highest outstanding amounts today</span>
            </div>
            <?php elseif ($collectionRate < 50): ?>
            <div class="recommendation-item">
                <i class="fa-solid fa-envelope" style="color: #f39c12;"></i>
                <span>Send payment reminders to all <?php echo $nonPayingClients; ?> non-paying clients</span>
            </div>
            <?php else: ?>
            <div class="recommendation-item">
                <i class="fa-solid fa-check-circle" style="color: #2ecc71;"></i>
                <span>Maintain good collection practices with the <?php echo $estimatedPayingClients; ?> paying clients</span>
            </div>
            <?php endif; ?>

            <?php if ($avgOutstandingPerClient > 50000): ?>
            <div class="recommendation-item">
                <i class="fa-solid fa-scale-balanced" style="color: #9b59b6;"></i>
                <span>Consider payment plans for clients with average outstanding of <?php echo formatMoney($avgOutstandingPerClient); ?></span>
            </div>
            <?php endif; ?>

            <div class="recommendation-item">
                <i class="fa-solid fa-gear" style="color: #3498db;"></i>
                <span>Implement automated payment reminders via SMS/Email for next month's billing</span>
            </div>

            <div class="recommendation-item">
                <i class="fa-solid fa-chart-line" style="color: #27ae60;"></i>
                <span>Target: Increase collection rate from <?php echo $collectionRate; ?>% to at least 50% next month</span>
            </div>
        </div>

        <div style="margin-top: 25px; padding: 15px; background: #f8f9fa; border-radius: 10px; text-align: center;">
            <p style="margin: 0; color: #2c3e50; font-size: 16px;">
                <i class="fa-solid fa-calculator" style="color: #3498db; margin-right: 10px;"></i>
                <strong>Summary:</strong> You've invoiced <strong><?php echo formatMoney($proposedAmount); ?></strong> across <strong><?php echo $totalBills; ?> invoices</strong> for <strong><?php echo $totalClients; ?> clients</strong>, 
                but only collected <strong><?php echo formatMoney($totalPayments); ?></strong> (<?php echo $collectionRate; ?>%). 
                <strong style="color: #e74c3c;"><?php echo formatMoney($totalOutstanding); ?></strong> remains outstanding.
                <?php if ($collectionRate < 20): ?>
                This is a critical cash flow situation requiring immediate attention.
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="chart-box">
        <h3>Financial Overview for <?php echo $currentMonthName.' '.$currentYear; ?></h3>
        <canvas id="financialChart"></canvas>
    </div>
    <?php endif; ?>
</div>

<script>
function updateClock(){
    const now = new Date();
    const options = { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit' };
    const clockElement = document.getElementById('liveClock');
    if(clockElement) {
        clockElement.textContent = now.toLocaleString('en-US', options);
    }
}
setInterval(updateClock,1000);
updateClock();

<?php if ($totalBills > 0): ?>
Chart.register(ChartDataLabels);
const ctx = document.getElementById('financialChart').getContext('2d');
const gradientProposed = ctx.createLinearGradient(0,0,0,400);
gradientProposed.addColorStop(0,'#f1c40f'); gradientProposed.addColorStop(1,'#f39c12');
const gradientPayments = ctx.createLinearGradient(0,0,0,400);
gradientPayments.addColorStop(0,'#2ecc71'); gradientPayments.addColorStop(1,'#27ae60');
const gradientOutstanding = ctx.createLinearGradient(0,0,0,400);
gradientOutstanding.addColorStop(0,'#e74c3c'); gradientOutstanding.addColorStop(1,'#c0392b');

new Chart(ctx,{
type:'bar',
data:{
labels:<?php echo json_encode($chartLabels); ?>,
datasets:[{
label:'Amount (?)',
data:<?php echo json_encode($chartData); ?>,
backgroundColor:[gradientProposed, gradientPayments, gradientOutstanding],
borderColor:['#f39c12','#27ae60','#c0392b'],
borderWidth:1
}]
},
options:{
responsive:true,
animation:{duration:1500,easing:'easeOutBounce'},
plugins:{
datalabels:{
anchor:'end',
align:'end',
color:'#000',
font:{weight:'bold', size:14},
formatter: function(value) {
    return '?' + value.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
}
},
legend:{display:true, position:'bottom', labels:{font:{size:14}}}
},
scales:{
y:{
beginAtZero:true,
title:{display:true, text:'Amount (?)'},
ticks: {
callback: function(value) { 
    return '?' + value.toLocaleString(); 
}
}
}
}
}
});
<?php endif; ?>
</script>

</body>
</html>

<?php $conn->close(); ?>

