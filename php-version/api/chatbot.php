<?php
/**
 * api/chatbot.php
 * Chatbot API endpoint for handling user queries
 */

header('Content-Type: application/json');
require_once '../config.php';
require_once '../chatbot_functions.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['message']) || empty(trim($input['message']))) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Message is required'
        ]);
        exit;
    }

    $userMessage = trim($input['message']);

    // Validate message length
    if (strlen($userMessage) > 500) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Message is too long (max 500 characters)'
        ]);
        exit;
    }

    // Get chatbot response
    $response = getChatbotResponse($userMessage);

    // Log conversation
    try {
        logChatbotConversation($userMessage, $response['message'], $response['intent']);
    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Chatbot logging error: ' . $e->getMessage());
    }

    // Return response
    echo json_encode([
        'success' => true,
        'message' => $response['message'],
        'suggestions' => $response['suggestions'],
        'intent' => $response['intent']
    ]);
    exit;
}

// Handle GET request for suggestions (for initial load)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'suggestions') {
        $intent = $_GET['intent'] ?? 'greeting';
        $suggestions = getQuickReplies($intent);
        echo json_encode([
            'success' => true,
            'suggestions' => $suggestions
        ]);
        exit;
    }

    if ($action === 'stats' && isAdmin()) {
        $stats = getChatbotStats();
        echo json_encode([
            'success' => true,
            'stats' => $stats
        ]);
        exit;
    }

    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid action'
    ]);
    exit;
}

http_response_code(405);
echo json_encode([
    'success' => false,
    'error' => 'Method not allowed'
]);

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

?>