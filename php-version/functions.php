<?php
function getFeaturedBook($conn) {
    $sql = "SELECT * FROM books ORDER BY rating DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

function getSimilarBooks($conn, $excludeId) {
    $sql = "SELECT * FROM books WHERE id != ? ORDER BY rating DESC LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $excludeId);
    $stmt->execute();
    $result = $stmt->get_result();

    $books = [];
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    return $books;
}

function getCategories($conn) {
    $sql = "SELECT genre, COUNT(*) as count FROM books GROUP BY genre";
    $result = $conn->query($sql);

    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = [
            'name' => $row['genre'],
            'icon' => 'fa-book', // Default icon
            'count' => $row['count']
        ];
    }
    return $categories;
}

function getAllBooks($conn) {
    $sql = "SELECT * FROM books ORDER BY title";
    $result = $conn->query($sql);

    $books = [];
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    return $books;
}

function getAnalytics($conn) {
    $analytics = [];

    // Total books
    $sql = "SELECT SUM(total) as total_books FROM books";
    $result = $conn->query($sql);
    $analytics['totalBooks'] = $result->fetch_assoc()['total_books'] ?? 0;

    // Total members
    $sql = "SELECT COUNT(*) as total_members FROM members";
    $result = $conn->query($sql);
    $analytics['totalMembers'] = $result->fetch_assoc()['total_members'] ?? 0;

    // Books issued
    $sql = "SELECT COUNT(*) as books_issued FROM issued_books WHERE status = 'issued'";
    $result = $conn->query($sql);
    $analytics['booksIssued'] = $result->fetch_assoc()['books_issued'] ?? 0;

    // Overdue books
    $sql = "SELECT COUNT(*) as overdue_books FROM issued_books WHERE status = 'overdue'";
    $result = $conn->query($sql);
    $analytics['overdueBooks'] = $result->fetch_assoc()['overdue_books'] ?? 0;

    return $analytics;
}

function authenticateAdmin($conn, $username, $password) {
    // Simple authentication (in production, use proper password hashing)
    if ($username === 'admin' && $password === 'admin123') {
        return true;
    }
    return false;
}

function saveBook($conn, $bookData) {
    if (empty($bookData['bookId'])) {
        // Insert new book
        $sql = "INSERT INTO books (title, author, genre, isbn, total, available, description, cover, rating, duration, narrator)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0.0, '', '')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssis", $bookData['title'], $bookData['author'], $bookData['genre'],
                         $bookData['isbn'], $bookData['total'], $bookData['available'],
                         $bookData['description'], $bookData['cover']);
    } else {
        // Update existing book
        $sql = "UPDATE books SET title=?, author=?, genre=?, isbn=?, total=?, available=?, description=?, cover=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssissi", $bookData['title'], $bookData['author'], $bookData['genre'],
                         $bookData['isbn'], $bookData['total'], $bookData['available'],
                         $bookData['description'], $bookData['cover'], $bookData['bookId']);
    }

    return $stmt->execute();
}

function deleteBook($conn, $bookId) {
    $sql = "DELETE FROM books WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $bookId);
    return $stmt->execute();
}

function searchBooks($conn, $query, $filter = 'all') {
    $sql = "SELECT * FROM books WHERE ";
    $params = [];
    $types = "";

    switch ($filter) {
        case 'books':
            $sql .= "title LIKE ?";
            $params[] = "%$query%";
            $types .= "s";
            break;
        case 'authors':
            $sql .= "author LIKE ?";
            $params[] = "%$query%";
            $types .= "s";
            break;
        case 'genres':
            $sql .= "genre LIKE ?";
            $params[] = "%$query%";
            $types .= "s";
            break;
        default:
            $sql .= "(title LIKE ? OR author LIKE ? OR genre LIKE ?)";
            $params[] = "%$query%";
            $params[] = "%$query%";
            $params[] = "%$query%";
            $types .= "sss";
    }

    $sql .= " ORDER BY title";

    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $books = [];
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
    return $books;
}
?>