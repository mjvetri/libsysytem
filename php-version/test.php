<?php
// Test database connection
require_once 'config.php';

echo "<h1>Database Connection Test</h1>";

if ($conn->connect_error) {
    echo "<p style='color: red;'>Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>Database connection successful!</p>";

    // Test query
    $result = $conn->query("SELECT COUNT(*) as count FROM books");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>Books in database: " . $row['count'] . "</p>";
    } else {
        echo "<p style='color: red;'>Query failed: " . $conn->error . "</p>";
    }
}

$conn->close();
?>