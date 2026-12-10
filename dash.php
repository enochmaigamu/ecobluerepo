<?php
require_once 'config.php';
require_once "auth_guard.php";


/* Fetch users */
$result = $conn->query("
    SELECT id, full_name, email, phone, account_type, company, position, created_at
    FROM users
    ORDER BY created_at DESC
");
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>EcoBlue Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --green:#0a8f2f;
    --bg:#f4f6f8;
    --panel:#fff;
    --radius:14px;
    --shadow:0 8px 18px rgba(0,0,0,.08);
    font-family:Inter,system-ui;
}
body{margin:0;background:var(--bg);}
.sidebar{
    width:240px;height:100vh;background:#0f1417;
    position:fixed;color:#fff;padding:20px;
}
.sidebar h2{color:#00ff7f;}
.sidebar a{
    display:block;color:#ddd;text-decoration:none;
    padding:12px 0;
}
.sidebar a:hover{color:#00ff7f}
.main{
    margin-left:240px;padding:30px;
}
.card{
    background:var(--panel);
    border-radius:var(--radius);
    padding:20px;
    box-shadow:var(--shadow);
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:left;
}
th{background:#f0f4f2}
.badge{
    padding:4px 10px;
    border-radius:8px;
    font-size:.8rem;
}
.staff{background:#e0f2ff}
.subagent{background:#fff4d6}
.company{background:#e6ffe6}
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}
.logout{
    color:#d93025;
    text-decoration:none;
    font-weight:600;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2><i class="fa fa-recycle"></i> EcoBlue</h2>
    <a href="#"><i class="fa fa-users"></i> Users</a>
    <a href="#"><i class="fa fa-file-invoice"></i> Invoices</a>
    <a href="#"><i class="fa fa-wallet"></i> Payments</a>
    <a href="#"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="logout.php" class="logout">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>
</div>

<div class="main">

<div class="topbar">
    <h1>Admin Dashboard</h1>
    <span>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></span>
</div>

<div class="card">
<h3>Registered Users</h3>

<table>
<thead>
<tr>
    <th>Full Name</th>
	<th>Address</th>
	<th>Position</th>
	<th>Company</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Cartegory</th>
    <th>Registered Date</th>
</tr>
</thead>
<tbody>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($row['full_name']) ?></td>
<td><?= htmlspecialchars($row['address']) ?></td>
<td><?= htmlspecialchars($row['position']) ?></td>
<td><?= htmlspecialchars($row['company']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td>
<span class="badge <?= $row['account_type'] ?>">
<?= ucfirst($row['account_type']) ?>
</span>
</td>
<td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
