<?php
// Payment processing functions

function processPayment($amount, $paymentMethod, $userId, $description) {
    global $conn;

    // Validate payment amount
    if ($amount <= 0) {
        return ['success' => false, 'message' => 'Invalid payment amount'];
    }

    // In a real implementation, integrate with payment gateway here
    // For demo purposes, we'll simulate payment processing

    $transactionId = 'TXN_' . time() . '_' . rand(1000, 9999);
    $status = 'completed'; // In real implementation, this would come from payment gateway

    // Record payment in database
    $sql = "INSERT INTO payments (transaction_id, user_id, amount, payment_method, description, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sidsss", $transactionId, $userId, $amount, $paymentMethod, $description, $status);

    if ($stmt->execute()) {
        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'message' => 'Payment processed successfully'
        ];
    } else {
        return ['success' => false, 'message' => 'Payment processing failed'];
    }
}

function getPaymentHistory($userId = null) {
    global $conn;

    $sql = "SELECT * FROM payments";
    $params = [];
    $types = "";

    if ($userId) {
        $sql .= " WHERE user_id = ?";
        $params[] = $userId;
        $types = "i";
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $payments = [];
    while ($row = $result->fetch_assoc()) {
        $payments[] = $row;
    }

    return $payments;
}

function calculateOverdueFines($memberId) {
    global $conn;

    $sql = "SELECT b.title, ib.due_date, DATEDIFF(CURDATE(), ib.due_date) as days_overdue
            FROM issued_books ib
            JOIN books b ON ib.book_id = b.id
            WHERE ib.member_id = ? AND ib.status = 'overdue'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $memberId);
    $stmt->execute();
    $result = $stmt->get_result();

    $fines = [];
    $totalFine = 0;
    $finePerDay = 0.50; // $0.50 per day overdue

    while ($row = $result->fetch_assoc()) {
        $days = max(0, $row['days_overdue']);
        $fine = $days * $finePerDay;
        $totalFine += $fine;

        $fines[] = [
            'book_title' => $row['title'],
            'days_overdue' => $days,
            'fine_amount' => $fine
        ];
    }

    return [
        'fines' => $fines,
        'total_fine' => $totalFine
    ];
}

function payFine($memberId, $amount, $paymentMethod) {
    $fineData = calculateOverdueFines($memberId);

    if ($fineData['total_fine'] == 0) {
        return ['success' => false, 'message' => 'No outstanding fines'];
    }

    if ($amount < $fineData['total_fine']) {
        return ['success' => false, 'message' => 'Payment amount insufficient'];
    }

    // Process payment
    $result = processPayment($amount, $paymentMethod, $memberId, 'Library fine payment');

    if ($result['success']) {
        // Mark overdue books as returned (in real system, might have separate fine payment tracking)
        global $conn;
        $sql = "UPDATE issued_books SET status = 'returned' WHERE member_id = ? AND status = 'overdue'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $memberId);
        $stmt->execute();
    }

    return $result;
}
?>