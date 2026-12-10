<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoBlue â€“ Smart Invoice</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
body{background:#f6f8fa;font-family:Arial}
.top-nav{background:#006400;color:#fff;padding:10px;position:fixed;top:0;width:100%;z-index:1000}
.content{margin-top:80px;padding:20px}
.invoice-card{background:#fff;padding:25px;border-radius:14px}
.invoice-sheet{border:2px solid #000;padding:20px;position:relative}
.items-table th,.items-table td{border:1px solid #000;padding:6px;font-size:14px}
#qrcode{position:absolute;top:20px;right:20px}

/* PAGE BREAK CONTROL */
.page-break{
  page-break-after: always;
  break-after: page;
}

@media print{
  .top-nav,form,.btn{display:none!important}
}
</style>
</head>

<body>

<div class="top-nav">
  <i class="fa-solid fa-file-invoice"></i> EcoBlue Invoice Portal
</div>

<main class="content">
<div class="invoice-card mx-auto col-md-11">

<form id="invoiceForm">

<div class="row g-3">
  <div class="col-md-3">
    <label>Zone</label>
    <select id="zone" class="form-control" required>
      <option value="">Select</option>
      <option>A</option><option>B</option><option>C</option><option>D</option>
    </select>
  </div>

  <div class="col-md-3">
    <label>Payment Month</label>
    <select id="paymentMonth" class="form-control" required>
      <option>January</option><option>February</option><option>March</option>
      <option>April</option><option>May</option><option>June</option>
      <option>July</option><option>August</option><option>September</option>
      <option>October</option><option>November</option><option>December</option>
    </select>
  </div>

  <div class="col-md-3">
    <label>Client Email</label>
    <input type="email" id="clientEmail" class="form-control" required>
  </div>

  <div class="col-md-3">
    <label>Payment Date</label>
    <input type="date" id="paymentDate" class="form-control" required>
  </div>
</div>

<hr>

<div id="items">
<div class="row g-2 item mb-2">
  <div class="col-md-2">
    <select class="form-control category" onchange="recalculate(this)" required>
      <option value="">Category</option>
      <option value="750">Plaza</option>
      <option value="500">Small Shop</option>
      <option value="1500">Big Shop</option>
    </select>
  </div>

  <div class="col-md-2">
    <input type="number" class="form-control shops" value="1" min="1" onchange="recalculate(this)" required>
  </div>

  <div class="col-md-2">
    <input class="form-control price" readonly>
  </div>

  <div class="col-md-3">
    <input class="form-control desc" placeholder="Service Description" required>
  </div>

  <div class="col-md-3">
    <input class="form-control amount" readonly>
  </div>
</div>
</div>

<button type="button" class="btn btn-sm btn-secondary" onclick="addItem()">âž• Add Service</button>

<hr>
<button type="button" class="btn btn-success w-100" onclick="generateInvoice()">Generate Invoice</button>
</form>

<!-- ================= INVOICE ================= -->
<div id="invoicePreview" style="display:none" class="mt-5">

<div id="invoiceContent"></div>

<div class="text-center mt-4">
  <button class="btn btn-dark" onclick="exportPDF()">ðŸ–¨ï¸ Print / PDF</button>
</div>

</div>

</div>
</main>

<script>
function addItem(){
  items.insertAdjacentHTML('beforeend', items.children[0].outerHTML);
}

function recalculate(el){
  const row=el.closest('.item');
  const price=row.querySelector('.category').value;
  const shops=row.querySelector('.shops').value;
  row.querySelector('.price').value=price;
  row.querySelector('.amount').value=(price*shops).toLocaleString();
}

function numberToWords(n){
  const a=["","One","Two","Three","Four","Five","Six","Seven","Eight","Nine","Ten","Eleven","Twelve","Thirteen","Fourteen","Fifteen","Sixteen","Seventeen","Eighteen","Nineteen"];
  const b=["","","Twenty","Thirty","Forty","Fifty","Sixty","Seventy","Eighty","Ninety"];
  function w(num){
    if(num<20)return a[num];
    if(num<100)return b[Math.floor(num/10)]+" "+a[num%10];
    if(num<1000)return a[Math.floor(num/100)]+" Hundred "+w(num%100);
    if(num<1000000)return w(Math.floor(num/1000))+" Thousand "+w(num%1000);
    return "";
  }
  return w(n)+" Naira Only";
}

function generateInvoice(){
  invoiceContent.innerHTML="";
  let total=0;

  document.querySelectorAll('.item').forEach((r,i)=>{
    const cat=r.querySelector('.category').selectedOptions[0].text;
    const shops=r.querySelector('.shops').value;
    const amt=parseInt(r.querySelector('.category').value)*shops;
    total+=amt;

    invoiceContent.innerHTML+=`
    <div class="invoice-sheet page-break">
      <div id="qrcode-${i}"></div>

      <h4 class="text-center">ECOBLUE WASTE MANAGEMENT LTD</h4>
      <p class="text-center small">
        No 10 Link Road, Television, Kaduna<br>
        Tel: 08128928075, 07036664168
      </p>

      <table class="table table-borderless">
        <tr>
          <td><strong>Zone:</strong> ${zone.value}</td>
          <td><strong>Invoice No:</strong> INV-${Date.now()+i}</td>
        </tr>
        <tr>
          <td><strong>Email:</strong> ${clientEmail.value}</td>
          <td><strong>Month:</strong> ${paymentMonth.value}</td>
        </tr>
      </table>

      <table class="items-table w-100">
        <tr>
          <th>Category</th>
          <th>No. Shops</th>
          <th>Service</th>
          <th>Amount</th>
        </tr>
        <tr>
          <td>${cat}</td>
          <td>${shops}</td>
          <td>${r.querySelector('.desc').value}</td>
          <td>â‚¦${amt.toLocaleString()}</td>
        </tr>
      </table>

      <p class="mt-3"><strong>Amount in Words:</strong> ${numberToWords(amt)}</p>

      <div class="text-end mt-5">
        <div style="border-top:1px solid #000;width:200px;margin-left:auto"></div>
        Authorized Signature
      </div>
    </div>
    `;

    new QRCode(document.getElementById(`qrcode-${i}`),{
      text:`INV-${Date.now()+i}`,width:90,height:90
    });
  });

  invoicePreview.style.display="block";
}

function exportPDF(){
  html2pdf().set({
    filename:'EcoBlue_Invoice.pdf',
    pagebreak:{mode:'css'}
  }).from(invoiceContent).save();
}
</script>

</body>
</html>
