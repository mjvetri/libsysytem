<?php
// XML functionality for data export/import

function exportBooksToXML() {
    global $conn;

    $sql = "SELECT * FROM books ORDER BY title";
    $result = $conn->query($sql);

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $root = $xml->createElement('library');
    $xml->appendChild($root);

    $books = $xml->createElement('books');
    $root->appendChild($books);

    while ($row = $result->fetch_assoc()) {
        $book = $xml->createElement('book');
        $book->setAttribute('id', $row['id']);

        $book->appendChild($xml->createElement('title', htmlspecialchars($row['title'])));
        $book->appendChild($xml->createElement('author', htmlspecialchars($row['author'])));
        $book->appendChild($xml->createElement('genre', htmlspecialchars($row['genre'])));
        $book->appendChild($xml->createElement('isbn', htmlspecialchars($row['isbn'])));
        $book->appendChild($xml->createElement('total', $row['total']));
        $book->appendChild($xml->createElement('available', $row['available']));
        $book->appendChild($xml->createElement('description', htmlspecialchars($row['description'])));
        $book->appendChild($xml->createElement('cover', htmlspecialchars($row['cover'])));
        $book->appendChild($xml->createElement('rating', $row['rating']));
        $book->appendChild($xml->createElement('duration', htmlspecialchars($row['duration'])));
        $book->appendChild($xml->createElement('narrator', htmlspecialchars($row['narrator'])));

        $books->appendChild($book);
    }

    return $xml->saveXML();
}

function exportMembersToXML() {
    global $conn;

    $sql = "SELECT * FROM members ORDER BY name";
    $result = $conn->query($sql);

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $root = $xml->createElement('library');
    $xml->appendChild($root);

    $members = $xml->createElement('members');
    $root->appendChild($members);

    while ($row = $result->fetch_assoc()) {
        $member = $xml->createElement('member');
        $member->setAttribute('id', $row['id']);

        $member->appendChild($xml->createElement('name', htmlspecialchars($row['name'])));
        $member->appendChild($xml->createElement('email', htmlspecialchars($row['email'])));
        $member->appendChild($xml->createElement('phone', htmlspecialchars($row['phone'])));
        $member->appendChild($xml->createElement('address', htmlspecialchars($row['address'])));
        $member->appendChild($xml->createElement('books_issued', $row['books_issued']));
        $member->appendChild($xml->createElement('status', $row['status']));

        $members->appendChild($member);
    }

    return $xml->saveXML();
}

function exportPaymentsToXML($userId = null) {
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

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $root = $xml->createElement('library');
    $xml->appendChild($root);

    $payments = $xml->createElement('payments');
    $root->appendChild($payments);

    while ($row = $result->fetch_assoc()) {
        $payment = $xml->createElement('payment');
        $payment->setAttribute('id', $row['id']);

        $payment->appendChild($xml->createElement('transaction_id', htmlspecialchars($row['transaction_id'])));
        $payment->appendChild($xml->createElement('user_id', $row['user_id']));
        $payment->appendChild($xml->createElement('amount', $row['amount']));
        $payment->appendChild($xml->createElement('payment_method', htmlspecialchars($row['payment_method'])));
        $payment->appendChild($xml->createElement('description', htmlspecialchars($row['description'])));
        $payment->appendChild($xml->createElement('status', htmlspecialchars($row['status'])));
        $payment->appendChild($xml->createElement('created_at', $row['created_at']));

        $payments->appendChild($payment);
    }

    return $xml->saveXML();
}

function importBooksFromXML($xmlContent) {
    global $conn;

    $xml = new DOMDocument();
    if (!$xml->loadXML($xmlContent)) {
        return ['success' => false, 'message' => 'Invalid XML format'];
    }

    $books = $xml->getElementsByTagName('book');
    $imported = 0;
    $errors = [];

    foreach ($books as $book) {
        try {
            $title = $book->getElementsByTagName('title')->item(0)->textContent;
            $author = $book->getElementsByTagName('author')->item(0)->textContent;
            $genre = $book->getElementsByTagName('genre')->item(0)->textContent;
            $isbn = $book->getElementsByTagName('isbn')->item(0)->textContent;
            $total = (int)$book->getElementsByTagName('total')->item(0)->textContent;
            $available = (int)$book->getElementsByTagName('available')->item(0)->textContent;
            $description = $book->getElementsByTagName('description')->item(0)->textContent;
            $cover = $book->getElementsByTagName('cover')->item(0)->textContent;
            $rating = (float)$book->getElementsByTagName('rating')->item(0)->textContent;
            $duration = $book->getElementsByTagName('duration')->item(0)->textContent;
            $narrator = $book->getElementsByTagName('narrator')->item(0)->textContent;

            $sql = "INSERT INTO books (title, author, genre, isbn, total, available, description, cover, rating, duration, narrator)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                    title=VALUES(title), author=VALUES(author), genre=VALUES(genre),
                    total=VALUES(total), available=VALUES(available), description=VALUES(description),
                    cover=VALUES(cover), rating=VALUES(rating), duration=VALUES(duration), narrator=VALUES(narrator)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssisssds", $title, $author, $genre, $isbn, $total, $available,
                            $description, $cover, $rating, $duration, $narrator);

            if ($stmt->execute()) {
                $imported++;
            } else {
                $errors[] = "Failed to import book: $title";
            }
        } catch (Exception $e) {
            $errors[] = "Error importing book: " . $e->getMessage();
        }
    }

    return [
        'success' => true,
        'imported' => $imported,
        'errors' => $errors,
        'message' => "Imported $imported books successfully" . (count($errors) > 0 ? " with " . count($errors) . " errors" : "")
    ];
}

function generatePaymentReceiptXML($transactionId) {
    global $conn;

    $sql = "SELECT * FROM payments WHERE transaction_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $transactionId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        return null;
    }

    $payment = $result->fetch_assoc();

    $xml = new DOMDocument('1.0', 'UTF-8');
    $xml->formatOutput = true;

    $receipt = $xml->createElement('payment_receipt');
    $xml->appendChild($receipt);

    $receipt->appendChild($xml->createElement('transaction_id', htmlspecialchars($payment['transaction_id'])));
    $receipt->appendChild($xml->createElement('amount', $payment['amount']));
    $receipt->appendChild($xml->createElement('payment_method', htmlspecialchars($payment['payment_method'])));
    $receipt->appendChild($xml->createElement('description', htmlspecialchars($payment['description'])));
    $receipt->appendChild($xml->createElement('status', htmlspecialchars($payment['status'])));
    $receipt->appendChild($xml->createElement('date', $payment['created_at']));

    // Add library info
    $library = $xml->createElement('library');
    $library->appendChild($xml->createElement('name', 'Central Library'));
    $library->appendChild($xml->createElement('address', '123 Library Street, City, State'));
    $receipt->appendChild($library);

    return $xml->saveXML();
}
?>