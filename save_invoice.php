<?php
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$dbname = 'ecoblue_invoices';
$username = 'root';
$password = '@Password6832';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get JSON data from POST request
    $jsonData = file_get_contents('php://input');
    $data = json_decode($jsonData, true);
    
    if (!$data) {
        throw new Exception('Invalid data received');
    }
    
    // Prepare SQL statement
    $sql = "INSERT INTO saved_invoices (
        invoice_number, 
        client_id, 
        company_name, 
        company_address, 
        zone, 
        months, 
        year, 
        service_zones, 
        amount_excl_vat, 
        vat_amount, 
        total_amount, 
        status, 
        notes,
        invoice_date
    ) VALUES (
        :invoice_number, 
        :client_id, 
        :company_name, 
        :company_address, 
        :zone, 
        :months, 
        :year, 
        :service_zones, 
        :amount_excl_vat, 
        :vat_amount, 
        :total_amount, 
        :status, 
        :notes,
        NOW()
    )";
    
    $stmt = $pdo->prepare($sql);
    
    // Execute with data from the request
    $result = $stmt->execute([
        ':invoice_number' => $data['invoiceNumber'] ?? '',
        ':client_id' => $data['clientId'] ?? '',
        ':company_name' => $data['companyName'] ?? '',
        ':company_address' => $data['companyAddress'] ?? '',
        ':zone' => $data['zone'] ?? '',
        ':months' => $data['months'] ?? '',
        ':year' => $data['year'] ?? '',
        ':service_zones' => $data['serviceZones'] ?? '',
        ':amount_excl_vat' => $data['amountExclVat'] ?? 0,
        ':vat_amount' => $data['vatAmount'] ?? 0,
        ':total_amount' => $data['totalAmount'] ?? 0,
        ':status' => $data['status'] ?? 'Unpaid',
        ':notes' => $data['notes'] ?? ''
    ]);
    
    if ($result) {
        $invoiceId = $pdo->lastInsertId();
        echo json_encode([
            'success' => true,
            'message' => 'Invoice saved successfully!',
            'invoice_id' => $invoiceId
        ]);
    } else {
        throw new Exception('Failed to save invoice');
    }
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>