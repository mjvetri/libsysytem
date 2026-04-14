<?php
/**
 * chatbot_test.php
 * Test script for chatbot functionality
 */

require_once 'config.php';
require_once 'chatbot_functions.php';

$testResults = [];

// Test 1: Greeting Intent
echo "<h2>Testing Chatbot Responses</h2>";
echo "<table border='1' cellpadding='10' style='width:100%; margin-bottom:20px;'>";
echo "<tr><th>Test</th><th>Query</th><th>Detected Intent</th><th>Response Preview</th><th>Status</th></tr>";

$testQueries = [
    "Hello" => "greeting",
    "What are your hours?" => "hours",
    "How do I borrow books?" => "borrowing",
    "What's the late fee?" => "fines",
    "How do I become a member?" => "membership",
    "How do I search for books?" => "search",
    "When do I need to return books?" => "return",
    "Tell me about recommendations" => "recommendations",
    "Contact information" => "contact",
    "Random question xyz" => null
];

$testNum = 1;
foreach ($testQueries as $query => $expectedIntent) {
    $response = getChatbotResponse($query);
    $intent = $response['intent'];
    $message = substr($response['message'], 0, 50) . "...";
    
    $status = ($expectedIntent === null || $intent === $expectedIntent) ? "✓ PASS" : "✗ FAIL";
    $statusColor = ($expectedIntent === null || $intent === $expectedIntent) ? "green" : "red";
    
    echo "<tr>";
    echo "<td>Test " . $testNum . "</td>";
    echo "<td>" . htmlspecialchars($query) . "</td>";
    echo "<td>$intent</td>";
    echo "<td>" . htmlspecialchars($message) . "</td>";
    echo "<td style='color: $statusColor; font-weight: bold;'>$status</td>";
    echo "</tr>";
    
    $testResults[] = [
        'test' => $testNum,
        'query' => $query,
        'expected_intent' => $expectedIntent,
        'detected_intent' => $intent,
        'passed' => ($expectedIntent === null || $intent === $expectedIntent)
    ];
    
    $testNum++;
}

echo "</table>";

// Test 2: Response Structure
echo "<h2>Response Structure Test</h2>";
$response = getChatbotResponse("How long can I borrow a book?");

if (isset($response['message']) && isset($response['suggestions']) && isset($response['intent'])) {
    echo "<p style='color: green;'>✓ Response structure is valid</p>";
    echo "<pre>";
    echo "Message: " . htmlspecialchars(substr($response['message'], 0, 100)) . "...\n";
    echo "Suggestions: " . implode(", ", $response['suggestions']) . "\n";
    echo "Intent: " . $response['intent'] . "\n";
    echo "</pre>";
} else {
    echo "<p style='color: red;'>✗ Response structure is invalid</p>";
}

// Test 3: Quick Replies
echo "<h2>Quick Replies Test</h2>";
echo "<table border='1' cellpadding='10' style='width:100%;'>";
echo "<tr><th>Intent</th><th>Quick Replies</th></tr>";

$intents = ['greeting', 'hours', 'membership', 'borrowing', 'contact'];
foreach ($intents as $intent) {
    $replies = getQuickReplies($intent);
    echo "<tr>";
    echo "<td>" . ucfirst($intent) . "</td>";
    echo "<td>" . implode(", ", $replies) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Test 4: Message Length Validation
echo "<h2>Input Validation Test</h2>";
$longMessage = str_repeat("a", 600);
$response = getChatbotResponse($longMessage);
echo "<p>Long message (600 chars): " . htmlspecialchars(substr($response['message'], 0, 50)) . "...</p>";

$emptyMessage = "";
$response = getChatbotResponse($emptyMessage);
echo "<p>Empty message: " . htmlspecialchars(substr($response['message'], 0, 50)) . "...</p>";

// Test 5: Intent Matching Accuracy
echo "<h2>Intent Matching Accuracy Test</h2>";

$testCases = [
    // Positive cases
    ["What time do you open?", "hours", true],
    ["Library hours please", "hours", true],
    ["When can I borrow books?", "borrowing", true],
    ["How many books can I take?", "borrowing", true],
    ["What's the fine per day?", "fines", true],
    ["How much does membership cost?", "membership", true],
    ["Can I search books online?", "search", true],
    
    // Negative/ambiguous cases
    ["The quick brown fox", null, false],
    ["123456789", null, false],
    ["Restaurant recommendations", "recommendations", true],
];

$passCount = 0;
$failCount = 0;

echo "<table border='1' cellpadding='10' style='width:100%;'>";
echo "<tr><th>Query</th><th>Expected</th><th>Detected</th><th>Accuracy</th></tr>";

foreach ($testCases as [$query, $expectedIntent, $shouldMatch]) {
    $response = getChatbotResponse($query);
    $detected = $response['intent'];
    
    if ($shouldMatch) {
        $accuracy = ($detected === $expectedIntent) ? "✓ Correct" : "✗ Wrong";
        if ($detected === $expectedIntent) $passCount++;
        else $failCount++;
    } else {
        $accuracy = "N/A";
        $passCount++;
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($query) . "</td>";
    echo "<td>" . ($expectedIntent ?? "N/A") . "</td>";
    echo "<td>" . $detected . "</td>";
    echo "<td>$accuracy</td>";
    echo "</tr>";
}

echo "</table>";

// Summary
echo "<h2>Test Summary</h2>";
echo "<div style='padding: 15px; background: #f0f0f0; border-radius: 5px;'>";
echo "<p><strong>Total Tests:</strong> " . count($testResults) . "</p>";
echo "<p><strong>Passed:</strong> <span style='color: green;'>" . array_filter($testResults, function($r) { return $r['passed']; }) . "</span></p>";
echo "<p><strong>Failed:</strong> <span style='color: red;'>" . array_filter($testResults, function($r) { return !$r['passed']; }) . "</span></p>";
echo "<p><strong>Accuracy:</strong> " . round(count(array_filter($testResults, fn($r) => $r['passed'])) / count($testResults) * 100, 2) . "%</p>";
echo "</div>";

// Performance Test
echo "<h2>Performance Test</h2>";
$start = microtime(true);
for ($i = 0; $i < 100; $i++) {
    getChatbotResponse("How can I help?");
}
$elapsed = microtime(true) - $start;
$avgTime = ($elapsed / 100) * 1000;

echo "<p>Time to process 100 queries: " . round($elapsed, 4) . " seconds</p>";
echo "<p>Average response time: " . round($avgTime, 2) . " ms</p>";
echo ($avgTime < 10 ? "<p style='color: green;'>✓ Performance is excellent</p>" : "<p style='color: orange;'>⚠ Consider optimization</p>");

echo "<hr>";
echo "<p><strong>Test completed at: " . date('Y-m-d H:i:s') . "</strong></p>";

?>