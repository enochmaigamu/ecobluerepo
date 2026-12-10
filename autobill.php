<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ecoblue Invoice Portal</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<style>
@page { size: A4; margin: 15mm; }
body { font-family: "Segoe UI", Arial, sans-serif; background: #e9eef3; padding: 10px; text-align:center; }
.invoice-wrapper { background:#fff; width:100%; max-width:800px; margin:auto; padding:25px; position:relative; border: 4px solid #0b7a3b; border-radius:5px; box-sizing:border-box; }
.invoice-wrapper::before { content: attr(data-watermark); position:absolute; top:45%; left:50%; transform:translate(-50%,-50%) rotate(-30deg); font-size:120px; font-weight:700; color:rgba(0,128,0,0.07); z-index:0; white-space:nowrap; }
.invoice-content { position: relative; z-index:1; padding:5px; box-sizing:border-box; }
.header { display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #0b7a3b; padding-bottom:5px; }
.logo { height:80px; }
.company-details { text-align:right; font-size:13px; }
.company-details h2 { margin:0; color:#0b7a3b; font-size:20px; }
.company-details small { font-size:12px; display:block; margin-top:2px; }
.title { text-align:center; margin:15px 0; }
.title h1 { margin:0; font-size:24px; color:#333; letter-spacing:1px; }
.title span { font-size:13px; color:#555; }
.grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:10px; }
.box { border:1px solid #ccc; padding:8px; border-radius:4px; font-size:13px; box-sizing:border-box; }
.box strong { display:block; font-size:13px; margin-bottom:4px; color:#333; }
table { width:100%; border-collapse:collapse; margin-top:5px; font-size:13px; table-layout:fixed; }
table th, table td { border:1px solid #999; padding:8px; text-align:left; word-wrap:break-word; }
table th { background:#f0f4f7; }
.total { margin-top:10px; text-align:right; font-size:13px; }
.total h2 { margin:0; color:#0b7a3b; font-size:15px; }
.payment { margin-top:10px; padding:10px; border:1px solid #ccc; border-radius:5px; background:#f8f8f8; font-size:13px; text-align:left; }
.footer { margin-top:20px; display:flex; justify-content:space-between; align-items:center; font-size:13px; flex-wrap:wrap; }
.signature { width:220px; text-align:center; font-weight:bold; padding-top:5px; }
.buttons { text-align:center; margin-top:10px; }
button { padding:8px 16px; border:none; cursor:pointer; font-size:13px; margin:3px; border-radius:4px; }
.print { background:#333; color:#fff; }
.generate { background:#0b7a3b; color:#fff; }
.receiptBtn { background:#0b7a3b; color:#fff; }
.resetBtn { background:#c0392b; color:#fff; }
form { max-width:800px; background:#fff; margin:auto; padding:18px; border-radius:6px; box-shadow:0 0 8px rgba(0,0,0,0.1); margin-bottom:10px; font-size:13px; text-align:left; }
form label { display:block; font-weight:bold; margin-top:6px; }
form input, form textarea, form select { width:100%; padding:6px; margin-top:2px; border-radius:4px; border:1px solid #ccc; }
.additional-paid { display:none; border:1px solid #ccc; padding:8px; margin-top:10px; border-radius:5px; font-size:13px; background:#f0f8f8; box-sizing:border-box; }

@media print {
body { padding:0; margin:0; }
.invoice-wrapper { margin:0 auto; width:100%; max-width:100%; box-shadow:none; padding:15px; border: 4px solid #0b7a3b; box-sizing:border-box; }
body * { visibility:hidden; }
#invoice, #invoice * { visibility:visible; }
#invoice { position:absolute; left:0; top:0; width:100%; padding:0; }
.buttons { display:none; }
#qrcode { display:none !important; }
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
<input type="text" id="amountInput" required placeholder="0">
<div id="paidFields" class="additional-paid">
<label>Original Invoice No</label>
<input type="text" id="originalInvoiceNo">
<label>Officer Generating Receipt</label>
<input type="text" id="officerName">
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

<div class="invoice-wrapper" id="invoice" style="display:none;" data-watermark="UNPAID">
<div class="invoice-content">

<div class="header">
<img src="logo.jfif" alt="Logo" style="width:15%;"/>
<div class="company-details">
<h2>ECOBLUE WASTE MANAGEMENT COMPANY LTD</h2>
<small>Kaduna State, Nigeria<br>info@ecoblue.com.ng</small>
<small>Kaduna Office: KEPA Building, No 10 Link Road, Television Village, Kaduna</small>
</div>
</div>

<div class="title">
<h1 id="invoiceTitle">OFFICIAL INVOICE</h1>
<span>Official Consultant to the Kaduna State Government on Waste Management Services in Special Workplaces</span>
</div>

<div class="grid">
<div class="box">
<strong>Billed To</strong>
<span id="companyName"></span><br>
<span id="companyAddress"></span>
</div>

<div class="box">
<strong>Invoice Details</strong> Invoice No: <span id="invoiceNo"></span><br> Month: <span id="invoiceMonth"></span><br> Status: <span id="status"></span>
</div>
</div>

<div id="paidInfo" class="additional-paid">
<strong>Receipt Info (Paid Status)</strong><br> Original Invoice No: <span id="displayOriginalInvoiceNo"></span><br> Date Paid: <span id="datePaid"></span><br> Date Receipt Generated: <span id="dateReceipt"></span><br> Officer Generating Receipt: <span id="displayOfficerName"></span>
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
<strong>Payment Details:</strong><br> Bank: Jaiz Bank<br> Account Name: Ecoblue Waste Management Company Ltd<br> Account Number: 0018232277
</div>

<div class="footer">
<div class="signature">
<img src="edsign.jpg" alt="Signature" style="width:100%;"/><br>Hon. Uchenna Jumbo<br>Executive Director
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
document.getElementById("amountInput").addEventListener("input", function(){
let value = this.value.replace(/,/g,'').replace(/[^\d]/g,'');
this.value = value ? Number(value).toLocaleString() : '';
});

function togglePaidFields(){
const status = document.getElementById("statusInput").value;
const paidFields = document.getElementById("paidFields");
if(status==="Paid"){
paidFields.style.display="block";
const today = new Date().toLocaleDateString();
document.getElementById("datePaidInput").value = today;
document.getElementById("dateReceiptInput").value = today;
} else {
paidFields.style.display="none";
document.getElementById("datePaidInput").value = "";
document.getElementById("dateReceiptInput").value = "";
}
}

function generateInvoice(){ generateDocument("Invoice"); }
function generateReceipt(){
document.getElementById("statusInput").value = "Paid";
togglePaidFields();
generateDocument("Receipt");
}

function generateDocument(type){
const invoiceEl = document.getElementById("invoice");
invoiceEl.style.display = "block";
document.getElementById("invoiceButtons").style.display = "block";
invoiceEl.setAttribute("data-watermark", type==="Receipt" ? "PAID" : "UNPAID");

const name = document.getElementById("companyNameInput").value.trim() || "N/A";
const address = document.getElementById("companyAddressInput").value.trim() || "N/A";
const monthInput = document.getElementById("invoiceMonthInput").value;
const status = document.getElementById("statusInput").value;
const rawAmount = document.getElementById("amountInput").value;

/* Month formatted correctly */
const parts = monthInput.split("-");
const monthNames = ["January","February","March","April","May","June","July","August","September","October","November","December"];
const monthFormatted = monthNames[parseInt(parts[1],10)-1] + " " + parts[0];

const randomPart = Math.floor(1000 + Math.random() * 9000);
const invNo = "ECO/INV/" + new Date().getFullYear() + "/" + randomPart + "/" + invoiceCounter;
invoiceCounter++;

document.getElementById("invoiceTitle").innerText = type==="Receipt" ? "OFFICIAL RECEIPT" : "OFFICIAL INVOICE";
document.getElementById("companyName").innerText = name;
document.getElementById("companyAddress").innerText = address;
document.getElementById("invoiceMonth").innerText = monthFormatted;
document.getElementById("status").innerText = status;
document.getElementById("invoiceNo").innerText = invNo;
document.getElementById("amountDisplay").innerText = rawAmount;
document.getElementById("amountDisplay2").innerText = rawAmount;
document.getElementById("amountWords").innerText = numberToWords(Number(rawAmount.replace(/,/g,''))) + " Naira Only";

if(status==="Paid"){
const originalInv = document.getElementById("originalInvoiceNo").value.trim() || "N/A";
const officer = document.getElementById("officerName").value.trim() || "N/A";
const today = new Date().toLocaleDateString();
document.getElementById("paidInfo").style.display = "block";
document.getElementById("displayOriginalInvoiceNo").innerText = originalInv;
document.getElementById("datePaid").innerText = today;
document.getElementById("dateReceipt").innerText = today;
document.getElementById("displayOfficerName").innerText = officer;
} else { document.getElementById("paidInfo").style.display = "none"; }
}

function resetForm(){
document.getElementById("invoiceForm").reset();
document.getElementById("invoice").style.display = "none";
document.getElementById("invoiceButtons").style.display = "none";
togglePaidFields();
}

function numberToWords(num){
if(!num||isNaN(num)) return "Zero";
const a=["","One","Two","Three","Four","Five","Six","Seven","Eight","Nine","Ten",
"Eleven","Twelve","Thirteen","Fourteen","Fifteen","Sixteen","Seventeen","Eighteen","Nineteen"];
const b=["","","Twenty","Thirty","Forty","Fifty","Sixty","Seventy","Eighty","Ninety"];
function convert(n){
if(n<20) return a[n];
if(n<100) return b[Math.floor(n/10)] + (n%10>0?" "+a[n%10]:"");
if(n<1000) return a[Math.floor(n/100)] + " Hundred" + (n%100>0?" and "+convert(n%100):"");
if(n<1000000) return convert(Math.floor(n/1000)) + " Thousand" + (n%1000>0?", "+convert(n%1000):"");
if(n<1000000000) return convert(Math.floor(n/1000000)) + " Million" + (n%1000000>0?", "+convert(n%1000000):"");
if(n<1000000000000) return convert(Math.floor(n/1000000000)) + " Billion" + (n%1000000000>0?", "+convert(n%1000000000):"");
return convert(Math.floor(n/1000000000000)) + " Trillion" + (n%1000000000000>0?", "+convert(n%1000000000000):"");
}
return convert(Math.floor(num));
}
</script>
</body>
</html>
