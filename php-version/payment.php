<?php
session_start();
require_once 'config.php';
require_once 'functions.php';
require_once 'payment_functions.php';

$message = '';
$memberId = 1001; // In real app, get from session/user login

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'pay_fine') {
        $amount = (float)$_POST['amount'];
        $paymentMethod = $_POST['payment_method'];

        $result = payFine($memberId, $amount, $paymentMethod);

        if ($result['success']) {
            $message = '<div class="success-message">Payment successful! Transaction ID: ' . $result['transaction_id'] . '</div>';
        } else {
            $message = '<div class="error-message">' . $result['message'] . '</div>';
        }
    }
}

// Get current fines
$fineData = calculateOverdueFines($memberId);
$paymentHistory = getPaymentHistory($memberId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Center - Library Management System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .payment-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .fine-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .fine-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .total-fine {
            font-size: 1.2em;
            font-weight: bold;
            color: #dc3545;
        }
        .payment-form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .payment-history {
            margin-top: 30px;
        }
        .payment-history table {
            width: 100%;
            border-collapse: collapse;
        }
        .payment-history th, .payment-history td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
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
    </style>
</head>
<body>
    <div class="payment-container">
        <h1><i class="fas fa-credit-card"></i> Payment Center</h1>

        <?php echo $message; ?>

        <!-- Fine Summary -->
        <div class="fine-summary">
            <h2>Outstanding Fines</h2>
            <?php if (empty($fineData['fines'])): ?>
                <p>No outstanding fines. Great job!</p>
            <?php else: ?>
                <?php foreach ($fineData['fines'] as $fine): ?>
                <div class="fine-item">
                    <span><?php echo htmlspecialchars($fine['book_title']); ?> (<?php echo $fine['days_overdue']; ?> days overdue)</span>
                    <span>$<?php echo number_format($fine['fine_amount'], 2); ?></span>
                </div>
                <?php endforeach; ?>
                <div class="fine-item total-fine">
                    <span>Total Amount Due:</span>
                    <span>$<?php echo number_format($fineData['total_fine'], 2); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Payment Form -->
        <?php if ($fineData['total_fine'] > 0): ?>
        <div class="payment-form">
            <h2>Make Payment</h2>
            <form method="post">
                <input type="hidden" name="action" value="pay_fine">

                <div class="form-group">
                    <label for="amount">Payment Amount ($)</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="<?php echo $fineData['total_fine']; ?>"
                           value="<?php echo number_format($fineData['total_fine'], 2, '.', ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="debit_card">Debit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                    <i class="fas fa-credit-card"></i> Pay Now
                </button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Payment History -->
        <div class="payment-history">
            <h2>Payment History</h2>
            <?php if (empty($paymentHistory)): ?>
                <p>No payment history found.</p>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Transaction ID</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paymentHistory as $payment): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($payment['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($payment['transaction_id']); ?></td>
                        <td>$<?php echo number_format($payment['amount'], 2); ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></td>
                        <td><?php echo htmlspecialchars($payment['description']); ?></td>
                        <td><span class="status-<?php echo $payment['status']; ?>"><?php echo ucfirst($payment['status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Library
            </a>
        </div>
    </div>
</body>
</html>