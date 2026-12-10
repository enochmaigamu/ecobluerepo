<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Send Email with EmailJS</title>

<!-- EmailJS CDN -->
<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>

<script>
// Initialize EmailJS
(function() {
    emailjs.init("pr7OTHMcadLk3umUk");  // <-- PUT YOUR PUBLIC KEY HERE
})();
</script>

</head>
<body>

<h3>Send Email to Client</h3>

<form id="emailForm">
    <label>Client Name:</label><br>
    <input type="text" id="client_name" required><br><br>

    <label>Message:</label><br>
    <textarea id="client_message" rows="4" required></textarea><br><br>

    <button type="submit">Send Email</button>
</form>

<script>
// Handle Form Submit
document.getElementById("emailForm").addEventListener("submit", function(event) {
    event.preventDefault();

    // Send email through EmailJS
    emailjs.send("invoice1", "invoice2", {
        to_email: "enochmaigamu@gmail.com",
        from_email: "edecoblue@ecoblue.com.ng",
        client_name: document.getElementById("client_name").value,
        message: document.getElementById("client_message").value
    })
    .then(function(response) {
        alert("Email successfully sent!");
    }, function(error) {
        alert("Failed to send email. Please check your EmailJS setup.");
        console.log(error);
    });
});
</script>

</body>
</html>
