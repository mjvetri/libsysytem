<?php
// test.php - Test script for Library Management System
// Tests database connection, payment functions, and XML functionality

require_once 'config.php';
require_once 'payment_functions.php';
require_once 'xml_functions.php';

// Test database connection
echo "<h2>Database Connection Test</h2>";
try {
    $conn = getDBConnection();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    $conn->close();
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test payment functions
echo "<h2>Payment Functions Test</h2>";

// Test fine calculation
$issueDate = date('Y-m-d', strtotime('-10 days'));
$returnDate = date('Y-m-d');
$fine = calculateFine($issueDate, $returnDate);
echo "<p>Fine calculation (10 days overdue): $" . number_format($fine, 2) . "</p>";

// Test payment processing (mock data)
$paymentData = [
    'member_id' => 1,
    'amount' => 5.00,
    'payment_method' => 'Credit Card',
    'description' => 'Overdue book fine'
];

try {
    $paymentId = processPayment($paymentData);
    echo "<p style='color: green;'>✓ Payment processing successful (ID: $paymentId)</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Payment processing failed: " . $e->getMessage() . "</p>";
}

// Test XML functions
echo "<h2>XML Functions Test</h2>";

// Test XML export
try {
    $xmlContent = exportBooksToXML();
    echo "<p style='color: green;'>✓ Books XML export successful (" . strlen($xmlContent) . " characters)</p>";

    // Save to file for verification
    file_put_contents('test_books_export.xml', $xmlContent);
    echo "<p>✓ XML file saved as test_books_export.xml</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Books XML export failed: " . $e->getMessage() . "</p>";
}

// Test payment receipt XML
try {
    $receiptXML = generatePaymentReceiptXML(1);
    echo "<p style='color: green;'>✓ Payment receipt XML generation successful</p>";

    // Save to file for verification
    file_put_contents('test_payment_receipt.xml', $receiptXML);
    echo "<p>✓ Receipt XML saved as test_payment_receipt.xml</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Payment receipt XML failed: " . $e->getMessage() . "</p>";
}

// Test XML import (using the exported file)
echo "<h2>XML Import Test</h2>";
try {
    $importResult = importBooksFromXML('test_books_export.xml');
    echo "<p style='color: green;'>✓ Books XML import successful: " . $importResult['message'] . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Books XML import failed: " . $e->getMessage() . "</p>";
}

echo "<h2>Test Summary</h2>";
echo "<p>All core functions have been tested. Check the generated XML files for data validation.</p>";
echo "<p><a href='index.php'>Return to Library System</a></p>";
?>