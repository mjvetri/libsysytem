<?php
session_start();
require_once 'config.php';
require_once 'xml_functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'export_books') {
        $xmlContent = exportBooksToXML();

        header('Content-Type: application/xml');
        header('Content-Disposition: attachment; filename="library_books_' . date('Y-m-d') . '.xml"');
        echo $xmlContent;
        exit;
    }

    if ($action === 'export_members') {
        $xmlContent = exportMembersToXML();

        header('Content-Type: application/xml');
        header('Content-Disposition: attachment; filename="library_members_' . date('Y-m-d') . '.xml"');
        echo $xmlContent;
        exit;
    }

    if ($action === 'export_payments') {
        $xmlContent = exportPaymentsToXML();

        header('Content-Type: application/xml');
        header('Content-Disposition: attachment; filename="library_payments_' . date('Y-m-d') . '.xml"');
        echo $xmlContent;
        exit;
    }

    if ($action === 'import_books') {
        if (isset($_FILES['xml_file']) && $_FILES['xml_file']['error'] === UPLOAD_ERR_OK) {
            $xmlContent = file_get_contents($_FILES['xml_file']['tmp_name']);
            $result = importBooksFromXML($xmlContent);

            if ($result['success']) {
                $message = '<div class="success-message">' . $result['message'] . '</div>';
            } else {
                $message = '<div class="error-message">' . $result['message'] . '</div>';
            }
        } else {
            $message = '<div class="error-message">Please select a valid XML file to import.</div>';
        }
    }

    if ($action === 'generate_receipt') {
        $transactionId = $_POST['transaction_id'] ?? '';
        $xmlContent = generatePaymentReceiptXML($transactionId);

        if ($xmlContent) {
            header('Content-Type: application/xml');
            header('Content-Disposition: attachment; filename="receipt_' . $transactionId . '.xml"');
            echo $xmlContent;
            exit;
        } else {
            $message = '<div class="error-message">Transaction not found.</div>';
        }
    }
}

// Get recent payments for receipt generation
$sql = "SELECT transaction_id, amount, description, created_at FROM payments ORDER BY created_at DESC LIMIT 10";
$result = $conn->query($sql);
$recentPayments = [];
while ($row = $result->fetch_assoc()) {
    $recentPayments[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XML Data Management - Library Management System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .xml-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        .xml-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .xml-section h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .export-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input[type="file"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .receipt-form {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .recent-payments {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .payment-item {
            padding: 8px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .payment-item:hover {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="xml-container">
        <h1><i class="fas fa-file-code"></i> XML Data Management</h1>

        <?php echo $message; ?>

        <!-- Export Section -->
        <div class="xml-section">
            <h2><i class="fas fa-download"></i> Export Data to XML</h2>
            <p>Export library data in XML format for backup, migration, or external processing.</p>

            <div class="export-buttons">
                <form method="post" style="display: inline;">
                    <input type="hidden" name="action" value="export_books">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-book"></i> Export Books
                    </button>
                </form>

                <form method="post" style="display: inline;">
                    <input type="hidden" name="action" value="export_members">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-users"></i> Export Members
                    </button>
                </form>

                <form method="post" style="display: inline;">
                    <input type="hidden" name="action" value="export_payments">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-credit-card"></i> Export Payments
                    </button>
                </form>
            </div>
        </div>

        <!-- Import Section -->
        <div class="xml-section">
            <h2><i class="fas fa-upload"></i> Import Data from XML</h2>
            <p>Import books data from XML file. Existing books with same ISBN will be updated.</p>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="import_books">

                <div class="form-group">
                    <label for="xml_file">Select XML File:</label>
                    <input type="file" id="xml_file" name="xml_file" accept=".xml" required>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-upload"></i> Import Books
                </button>
            </form>
        </div>

        <!-- Payment Receipts Section -->
        <div class="xml-section">
            <h2><i class="fas fa-receipt"></i> Generate Payment Receipts</h2>
            <p>Generate XML receipts for payment transactions.</p>

            <form method="post" class="receipt-form">
                <input type="hidden" name="action" value="generate_receipt">

                <div class="form-group">
                    <label for="transaction_id">Transaction ID:</label>
                    <input type="text" id="transaction_id" name="transaction_id"
                           placeholder="Enter transaction ID" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-file-invoice"></i> Generate XML Receipt
                </button>
            </form>

            <h3>Recent Payments</h3>
            <div class="recent-payments">
                <?php foreach ($recentPayments as $payment): ?>
                <div class="payment-item" onclick="document.getElementById('transaction_id').value='<?php echo $payment['transaction_id']; ?>'">
                    <strong><?php echo htmlspecialchars($payment['transaction_id']); ?></strong><br>
                    <small>$<?php echo number_format($payment['amount'], 2); ?> - <?php echo htmlspecialchars($payment['description']); ?> (<?php echo date('M d, Y', strtotime($payment['created_at'])); ?>)</small>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Library
            </a>
        </div>
    </div>
</body>
</html>