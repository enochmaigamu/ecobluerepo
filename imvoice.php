<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ecoblue Invoice/Receipt Generator</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<style>
@page { size: A4; margin: 15mm; }
body { font-family: "Segoe UI", Arial, sans-serif; background: #e9eef3; padding: 10px; text-align:center; }

.invoice-wrapper { 
    background:#fff; 
    width:100%; 
    max-width:800px; 
    margin:auto; 
    padding:25px; 
    position:relative; 
    border: 4px solid #0b7a3b; /* BIG GREEN BORDER */
    border-radius:5px; 
}

.invoice-wrapper::before { 
    content:"ECOBLUE"; 
    position:absolute; 
    top:45%; left:50%; 
    transform:translate(-50%,-50%) rotate(-30deg); 
    font-size:120px; 
    font-weight:700; 
    color:rgba(0,128,0,0.07); 
    z-index:0; 
    white-space:nowrap; 
}

.invoice-content { position: relative; z-index:1; padding:5px; }

.header { display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #0b7a3b; padding-bottom:5px; }
.logo { height:80px; }
.company-details { text-align:right; font-size:13px; }
.company-details h2 { margin:0; color:#0b7a3b; font-size:20px; }
.company-details small { font-size:12px; }

.title { text-align:center; margin:15px 0; }
.title h1 { margin:0; font-size:24px; color:#333; letter-spacing:1px; }
.title span { font-size:13px; color:#555; }

.grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:10px; }
.box { border:1px solid #ccc; padding:8px; border-radius:4px; font-size:13px; }
.box strong { display:block; font-size:13px; margin-bottom:4px; color:#333; }

table { width:100%; border-collapse:collapse; margin-top:5px; font-size:13px; }
table th, table td { border:1px solid #999; padding:8px; text-align:left; }
table th { background:#f0f4f7; }

.total { margin-top:10px; text-align:right; font-size:13px; }
.total h2 { margin:0; color:#0b7a3b; font-size:15px; }

.payment { margin-top:10px; padding:10px; border:1px solid #ccc; border-radius:5px; background:#f8f8f8; font-size:13px; text-align:left; }

.footer { margin-top:20px; display:flex; justify-content:space-between; align-items:center; font-size:13px; }
.signature { width:220px; text-align:center; font-weight:bold; padding-top:5px; }

.qr { text-align:right; margin-top:5px; }

.buttons { text-align:center; margin-top:10px; }
button { padding:8px 16px; border:none; cursor:pointer; font-size:13px; margin:3px; border-radius:4px; }
.print { background:#333; color:#fff; }
.generate { background:#0b7a3b; color:#fff; }
.receiptBtn { background:#0b7a3b; color:#fff; }
.resetBtn { background:#c0392b; color:#fff; }

form { max-width:800px; background:#fff; margin:auto; padding:18px; border-radius:6px; box-shadow:0 0 8px rgba(0,0,0,0.1); margin-bottom:10px; font-size:13px; text-align:left; }
form label { display:block; font-weight:bold; margin-top:6px; }
form input, form textarea, form select { width:100%; padding:6px; margin-top:2px; border-radius:4px; border:1px solid #ccc; }

.additional-paid { display:none; border:1px solid #ccc; padding:8px; margin-top:10px; border-radius:5px; font-size:13px; background:#f0f8f8; }

@media print {
    body { text-align:center; padding:0; margin:0; }
    .invoice-wrapper { 
        margin:auto; 
        width:100%; 
        max-width:100%; 
        box-shadow:none; 
        padding:15px; 
        border: 4px solid #0b7a3b; 
    }
    body * { visibility:hidden; }
    #invoice, #invoice * { visibility:visible; }
    #invoice { position:absolute; left:0; top:0; width:100%; padding:0; }
}
</style>
</head>
<body>

<form id="invoiceForm">
    <h2>Enter Details</h2>

    <label>Client Company Name</label>
    <input type="text" id="companyNameInput" required>

    <label>Client Company Address</label>
    <textarea id="companyAddressInput" rows="2" required></textarea>

    <label>Month</label>
    <input type="month" id="invoiceMonthInput" required>

    <label>Status</label>
    <select id="statusInput" onchange="togglePaidFields()">
        <option>Unpaid</option>
        <option>Paid</option>
    </select>

    <label>Amount</label>
    <input type="number" id="amountInput" required>

    <div id="paidFields" class="additional-paid">
        <label>Original Invoice No</label>
        <input type="text" id="originalInvoiceNo" placeholder="Original Invoice Number">

        <label>Officer Generating Receipt</label>
        <input type="text" id="officerName" placeholder="Officer Name">

        <label>Date Paid</label>
        <input type="text" id="datePaidInput" readonly>

        <label>Date Receipt Generated</label>
        <input type="text" id="dateReceiptInput" readonly>
    </div>

    <div class="buttons">
        <button type="button" class="generate" onclick="generateInvoice()">Generate Invoice</button>
        <button type="button" class="receiptBtn" onclick="generateReceipt()">Generate Receipt</button>
        <button type="button" class="resetBtn" onclick="resetForm()">Reset</button>
    </div>
</form>

<div class="invoice-wrapper" id="invoice" style="display:none;">
<div class="invoice-content">
    <div class="header">
        <img src="images/ecobluelogo.jfif" class="logo" alt="Ecoblue Logo">
        <div class="company-details">
            <h2>ECOBLUE WASTE MANAGEMENT COMPANY LTD</h2>
            <small>Kaduna State, Nigeria<br>info@ecoblue.com.ng</small>
        </div>
    </div>

    <div class="title">
        <h1 id="invoiceTitle">OFFICIAL INVOICE</h1>
        <span>Government & Corporate Waste Management Services</span>
    </div>

    <div class="grid">
        <div class="box">
            <strong>Billed To</strong>
            <span id="companyName"></span><br>
            <span id="companyAddress"></span>
        </div>
        <div class="box">
            <strong>Invoice Details</strong>
            Invoice No: <span id="invoiceNo"></span><br>
            Month: <span id="invoiceMonth"></span><br>
            Status: <span id="status"></span>
        </div>
    </div>

    <div id="paidInfo" class="additional-paid">
        <strong>Receipt Info (Paid Status)</strong><br>
        Original Invoice No: <span id="displayOriginalInvoiceNo"></span><br>
        Date Paid: <span id="datePaid"></span><br>
        Date Receipt Generated: <span id="dateReceipt"></span><br>
        Officer Generating Receipt: <span id="displayOfficerName"></span>
    </div>

    <table>
        <tr>
            <th>Description</th>
            <th>Amount</th>
        </tr>
        <tr>
            <td>Monthly Waste Evacuation & Environmental Services</td>
            <td><span id="amountDisplay"></span></td>
        </tr>
    </table>

    <div class="total">
        <p><strong>Amount in Words:</strong> <span id="amountWords"></span></p>
        <h2>Total: <span id="amountDisplay2"></span></h2>
    </div>

    <div class="payment">
        <strong>Payment Details:</strong><br>
        Bank: Jaiz Bank<br>
        Account Name: Ecoblue Waste Management Company Ltd<br>
        Account Number: 0018232277
    </div>
<br><br><br>
    <div class="qr">
        <canvas id="qrcode"></canvas>
        <small>Scan to verify invoice/receipt</small>
    </div>

    <div class="footer">
        <div class="signature">
            <img src="images/uche_sign.jpg" alt="Signature" style="width:100%;"/>
            <br>Hon. Uchenna Jumbo<br>Executive Director
        </div>
        <div><strong>For: ECOBLUE WASTE MANAGEMENT CO. LTD</strong></div>
    </div>
</div>
</div>

<div class="buttons" id="invoiceButtons" style="display:none;">
    <button class="print" onclick="window.print()">Print</button>
</div>

<script>
let invoiceCounter = 1;

function togglePaidFields(){
    const status = document.getElementById("statusInput").value;
    const paidFields = document.getElementById("paidFields");
    if(status === "Paid"){
        paidFields.style.display = "block";
        const today = new Date().toLocaleDateString();
        document.getElementById("datePaidInput").value = today;
        document.getElementById("dateReceiptInput").value = today;
    } else {
        paidFields.style.display = "none";
        document.getElementById("datePaidInput").value = "";
        document.getElementById("dateReceiptInput").value = "";
    }
}

function generateInvoice(){
    generateDocument("Invoice");
}

function generateReceipt(){
    // Pre-fill fields for receipt
    document.getElementById("statusInput").value = "Paid";
    togglePaidFields();
    generateDocument("Receipt");
}

function generateDocument(type){
    document.getElementById("invoice").style.display = "block";
    document.getElementById("invoiceButtons").style.display = "block";

    const name = document.getElementById("companyNameInput").value.trim() || "N/A";
    const address = document.getElementById("companyAddressInput").value.trim() || "N/A";
    const monthInput = document.getElementById("invoiceMonthInput").value;
    const status = document.getElementById("statusInput").value;
    const amount = document.getElementById("amountInput").value || "0";

    const monthObj = new Date(monthInput + "-01");
    const options = { month: "long", year: "numeric" };
    const monthFormatted = monthObj.toLocaleDateString("en-US", options);

    const randomPart = Math.floor(1000 + Math.random() * 9000);
    const invNo = "ECO/INV/" + new Date().getFullYear() + "/" + randomPart + "/" + invoiceCounter;
    invoiceCounter++;

    document.getElementById("invoiceTitle").innerText = type === "Receipt" ? "OFFICIAL RECEIPT" : "OFFICIAL INVOICE";

    document.getElementById("companyName").innerText = name;
    document.getElementById("companyAddress").innerText = address;
    document.getElementById("invoiceMonth").innerText = monthFormatted;
    document.getElementById("status").innerText = status;
    document.getElementById("invoiceNo").innerText = invNo;
    document.getElementById("amountDisplay").innerText = amount;
    document.getElementById("amountDisplay2").innerText = amount;
    document.getElementById("amountWords").innerText = numberToWords(amount) + " Naira Only";

    if(status === "Paid"){
        const originalInv = document.getElementById("originalInvoiceNo").value.trim() || "N/A";
        const officer = document.getElementById("officerName").value.trim() || "N/A";
        const today = new Date().toLocaleDateString();

        document.getElementById("paidInfo").style.display = "block";
        document.getElementById("displayOriginalInvoiceNo").innerText = originalInv;
        document.getElementById("datePaid").innerText = today;
        document.getElementById("dateReceipt").innerText = today;
        document.getElementById("displayOfficerName").innerText = officer;
    } else {
        document.getElementById("paidInfo").style.display = "none";
    }

    const qr = new QRious({ element: document.getElementById('qrcode'), size: 80, value: invNo });
}

function resetForm(){
    document.getElementById("invoiceForm").reset();
    document.getElementById("invoice").style.display = "none";
    document.getElementById("invoiceButtons").style.display = "none";
    togglePaidFields();
}

function numberToWords(num) {
    if (!num || isNaN(num)) return "Zero";
    const a = ["","One","Two","Three","Four","Five","Six","Seven","Eight","Nine","Ten",
    "Eleven","Twelve","Thirteen","Fourteen","Fifteen","Sixteen","Seventeen","Eighteen","Nineteen"];
    const b = ["","","Twenty","Thirty","Forty","Fifty","Sixty","Seventy","Eighty","Ninety"];
    num = parseInt(num);
    if (num < 20) return a[num];
    if (num < 100) return b[Math.floor(num/10)] + " " + a[num%10];
    if (num < 1000) return a[Math.floor(num/100)] + " Hundred " + numberToWords(num%100);
    if (num < 1000000) return numberToWords(Math.floor(num/1000)) + " Thousand " + numberToWords(num%1000);
    return "Amount too large";
}
</script>

</body>
</html>
