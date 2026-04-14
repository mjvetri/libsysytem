<?php
/**
 * chatbot_functions.php
 * Rule-based chatbot functions for library assistance
 */

/**
 * Get response from chatbot based on user query
 * @param string $userQuery User's question
 * @return array Response with message and suggestions
 */
function getChatbotResponse($userQuery) {
    // Normalize query
    $query = strtolower(trim($userQuery));
    $response = [
        'message' => '',
        'suggestions' => [],
        'intent' => 'general'
    ];

    // Check for specific book titles or authors
    if (strpos($query, 'find') !== false || strpos($query, 'search for') !== false || 
        strpos($query, 'looking for') !== false || strpos($query, 'show me') !== false) {
        
        // Extract book name from query
        $bookName = preg_replace('/^.*(find|search for|looking for|show me)\s+/', '', $query);
        $bookName = trim($bookName, '?.,! ');
        
        if (strlen($bookName) > 2) {
            $books = searchBooksForChatbot($bookName);
            
            if (!empty($books)) {
                $response['message'] = "📚 I found " . count($books) . " book(s) for you:\n\n";
                
                foreach ($books as $book) {
                    $status = $book['available_copies'] > 0 ? "✅ Available" : "❌ Unavailable";
                    $response['message'] .= "**" . htmlspecialchars($book['title']) . "**\n";
                    $response['message'] .= "   Author: " . htmlspecialchars($book['author']) . "\n";
                    $response['message'] .= "   Genre: " . htmlspecialchars($book['genre']) . "\n";
                    $response['message'] .= "   Status: " . $status . " (" . $book['available_copies'] . "/" . $book['total_copies'] . ")\n\n";
                }
                
                $response['suggestions'] = ['Book details', 'Borrow a book', 'Search again'];
                $response['intent'] = 'search';
                return $response;
            }
        }
    }

    // Define intents and keywords
    $intents = [
        'hours' => [
            'keywords' => ['hours', 'open', 'close', 'timing', 'when', 'available', 'time'],
            'responses' => [
                "📚 Our library hours are:\nMonday - Friday: 9:00 AM - 6:00 PM\nSaturday: 10:00 AM - 4:00 PM\nSunday: Closed\n\nFor holidays, please check our announcements.",
                "⏰ We're open:\nWeekdays: 9 AM - 6 PM\nSaturdays: 10 AM - 4 PM\nClosed on Sundays"
            ],
            'suggestions' => ['Borrowing policy', 'Book search', 'Contact us']
        ],
        'membership' => [
            'keywords' => ['member', 'register', 'signup', 'account', 'join', 'subscription', 'fee'],
            'responses' => [
                "👤 To become a member:\n1. Visit our library or contact us online\n2. Provide valid ID and address proof\n3. Complete the registration form\n4. Membership is FREE for students/seniors, $5/year for adults\n\nYou get instant access to our digital resources and can borrow up to 5 books.",
                "Membership is simple and free for most! Students and seniors get free membership. Adults pay $5/year. Just bring your ID and address proof."
            ],
            'suggestions' => ['How to search books', 'Borrowing policy', 'Fines and fees']
        ],
        'borrowing' => [
            'keywords' => ['borrow', 'checkout', 'loan', 'issue', 'lending', 'take', 'how to'],
            'responses' => [
                "📖 Borrowing policy:\n• Members can borrow up to 5 books at a time\n• Loan period: 14 days\n• Renewal: Available 2 times (if no pending requests)\n• Late fee: $0.50 per day\n• No fee for renewals\n\nVisit our desk or use our online system to borrow books.",
                "You can borrow up to 5 books for 14 days. Renew up to 2 times for free. Late fees are $0.50/day."
            ],
            'suggestions' => ['Return policy', 'Fines and fees', 'How to search books']
        ],
        'return' => [
            'keywords' => ['return', 'back', 'due', 'deadline', 'extend', 'renew'],
            'responses' => [
                "↩️ Return policy:\n• Books must be returned within 14 days\n• Return at library desk or use book drop\n• Renew online before due date (limit 2 times)\n• Late return incurs $0.50/day fine\n• Lost books: Pay 150% of book value\n\nCan't return on time? Renew online now!",
                "Return books within 14 days or renew online. Late fees are $0.50/day. Lost books cost 150% of their value."
            ],
            'suggestions' => ['Renew my books', 'Fines and fees', 'Borrowing policy']
        ],
        'search' => [
            'keywords' => ['search', 'find', 'book', 'author', 'title', 'look', 'available'],
            'responses' => [
                "🔍 How to search for books:\n1. Use the search bar on our homepage\n2. Search by: Title, Author, Genre, or ISBN\n3. View availability in real-time\n4. Check ratings and reviews from members\n5. Reserve books that are currently borrowed\n\nTry searching now!",
                "You can search by title, author, genre, or ISBN. See availability, ratings, and reviews instantly."
            ],
            'suggestions' => ['Browse genres', 'Recommendations', 'Help with search']
        ],
        'fines' => [
            'keywords' => ['fine', 'fee', 'payment', 'charge', 'overdue', 'late', 'pay'],
            'responses' => [
                "💰 Fine information:\n• Late return fee: $0.50 per day\n• Damage fee: $2-10 depending on damage\n• Lost book: 150% of book value\n\nPay fines online through our payment system. Need help? Contact us.",
                "Late fees: $0.50/day | Damage: $2-10 | Lost books: 150% value. Pay online or at the desk."
            ],
            'suggestions' => ['Pay fines now', 'Borrowing policy', 'Contact us']
        ],
        'contact' => [
            'keywords' => ['contact', 'phone', 'email', 'address', 'help', 'support', 'reach'],
            'responses' => [
                "📞 Contact us:\nPhone: (555) 123-4567\nEmail: info@library.com\nAddress: 123 Library Street, City, ST 12345\nWebsite: www.library.com\n\nWe're here to help!",
                "Call us at (555) 123-4567, email info@library.com, or visit us at 123 Library Street."
            ],
            'suggestions' => ['Library hours', 'Membership info', 'Back to main']
        ],
        'recommendations' => [
            'keywords' => ['recommend', 'suggest', 'popular', 'trending', 'best', 'new'],
            'responses' => [
                "⭐ Popular recommendations:\n• Top Fiction: The Midnight Library, Project Hail Mary\n• Top Non-Fiction: Humble Pi, Educated\n• Staff Picks: Check our homepage for latest curated selections\n\nBrowse our catalog or ask librarians for personalized recommendations!",
                "Check our trending books and staff picks on the homepage. Ask our librarians for personalized recommendations!"
            ],
            'suggestions' => ['Search books', 'Browse by genre', 'Contact us']
        ],
        'greeting' => [
            'keywords' => ['hi', 'hello', 'hey', 'greetings', 'howdy'],
            'responses' => [
                "👋 Hello! Welcome to our library. How can I help you today? You can ask about:\n• Library hours\n• Borrowing & returning books\n• Fines and fees\n• Membership\n• Book search\n• Or anything else library-related!",
                "Hi there! 👋 I'm here to help. Ask me about borrowing, search, hours, or anything else!"
            ],
            'suggestions' => ['Library hours', 'How to search', 'Membership info']
        ]
    ];

    // Find matching intent
    $bestMatch = findBestMatch($query, $intents);

    if ($bestMatch) {
        $intent = $intents[$bestMatch['intent']];
        $response['message'] = $intent['responses'][array_rand($intent['responses'])];
        $response['suggestions'] = $intent['suggestions'];
        $response['intent'] = $bestMatch['intent'];
    } else {
        // Default fallback response
        $response['message'] = "I'm not sure about that. Could you rephrase your question? I can help with:\n• Library hours & location\n• Borrowing & returning books\n• Membership info\n• Book search\n• Fines and payment\n• Contact information";
        $response['suggestions'] = ['Library hours', 'How to search books', 'Membership info', 'Contact us'];
    }

    return $response;
}

/**
 * Find best matching intent based on keywords
 * @param string $query User query
 * @param array $intents Intent definitions
 * @return array|false Best matching intent or false
 */
function findBestMatch($query, $intents) {
    $bestScore = 0;
    $bestMatch = false;

    foreach ($intents as $intentName => $intent) {
        $score = 0;
        $matchCount = 0;

        foreach ($intent['keywords'] as $keyword) {
            if (strpos($query, $keyword) !== false) {
                $score += strlen($keyword); // Weight by keyword length
                $matchCount++;
            }
        }

        // Normalize score by query length to prefer more specific matches
        if ($matchCount > 0) {
            $score = $score / strlen($query) * 100;
        }

        if ($score > $bestScore) {
            $bestScore = $score;
            $bestMatch = [
                'intent' => $intentName,
                'score' => $score,
                'matchCount' => $matchCount
            ];
        }
    }

    // Only return match if confidence is reasonable
    return ($bestScore > 0.2) ? $bestMatch : false;
}

/**
 * Get quick reply buttons based on context
 * @param string $intent Current conversation intent
 * @return array Quick reply options
 */
function getQuickReplies($intent = '') {
    $replies = [
        'hours' => ['Library hours', 'Membership info', 'Contact us'],
        'membership' => ['Borrowing policy', 'Book search', 'Contact us'],
        'borrowing' => ['Return policy', 'Fines info', 'Book search'],
        'return' => ['Renew books', 'Fines info', 'Membership'],
        'search' => ['Browse genres', 'Recommendations', 'Contact us'],
        'fines' => ['Pay now', 'Borrowing policy', 'Contact us'],
        'contact' => ['Hours', 'Membership', 'Book search'],
        'recommendations' => ['Search books', 'Browse genres', 'Contact us'],
        'greeting' => ['Library hours', 'How to search', 'Membership info']
    ];

    return $replies[$intent] ?? ['Library hours', 'Borrowing policy', 'Book search', 'Contact us'];
}

/**
 * Log chatbot conversations for analytics
 * @param string $userMessage User's message
 * @param string $botResponse Bot's response
 * @param string $intent Detected intent
 */
function logChatbotConversation($userMessage, $botResponse, $intent) {
    global $mysqli;

    $timestamp = date('Y-m-d H:i:s');
    $sessionId = session_id();
    $userIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $query = "INSERT INTO chatbot_conversations 
              (session_id, user_message, bot_response, intent, user_ip, timestamp) 
              VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($query);
    if ($stmt) {
        $stmt->bind_param("ssssss", $sessionId, $userMessage, $botResponse, $intent, $userIP, $timestamp);
        $stmt->execute();
        $stmt->close();
    }
}

/**
 * Enhanced book search from chatbot
 * @param string $searchQuery Search query
 * @return array Books found
 */
function searchBooksForChatbot($searchQuery) {
    global $mysqli;

    $searchQuery = trim($searchQuery);
    if (strlen($searchQuery) < 2) {
        return [];
    }

    // Escape for SQL
    $searchTerm = "%" . $mysqli->real_escape_string($searchQuery) . "%";

    $query = "SELECT id, title, author, genre, available_copies, total_copies 
              FROM books 
              WHERE title LIKE ? OR author LIKE ? OR genre LIKE ? 
              LIMIT 5";

    $stmt = $mysqli->prepare($query);
    if (!$stmt) {
        return [];
    }

    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $books = [];
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }

    $stmt->close();
    return $books;
}

/**
 * Get chatbot statistics for admin
 * @return array Statistics
 */
function getChatbotStats() {
    global $mysqli;

    $stats = [
        'total_conversations' => 0,
        'total_messages' => 0,
        'top_intents' => [],
        'average_messages_per_session' => 0
    ];

    // Get total conversations
    $result = $mysqli->query("SELECT COUNT(DISTINCT session_id) as count FROM chatbot_conversations");
    if ($result) {
        $statsRow = $result->fetch_assoc();
        $stats['total_conversations'] = $statsRow['count'] ?? 0;
        $result->close();
    }

    // Get total messages
    $result = $mysqli->query("SELECT COUNT(*) as count FROM chatbot_conversations");
    if ($result) {
        $statsRow = $result->fetch_assoc();
        $stats['total_messages'] = $statsRow['count'] ?? 0;
        $result->close();
    }

    // Get top intents
    $result = $mysqli->query("
        SELECT intent, COUNT(*) as count 
        FROM chatbot_conversations 
        WHERE intent != '' 
        GROUP BY intent 
        ORDER BY count DESC 
        LIMIT 5
    ");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $stats['top_intents'][] = [
                'intent' => $row['intent'],
                'count' => $row['count']
            ];
        }
        $result->close();
    }

    // Calculate average
    if ($stats['total_conversations'] > 0) {
        $stats['average_messages_per_session'] = round($stats['total_messages'] / $stats['total_conversations'], 2);
    }

    return $stats;
}

/**
 * Process AJAX chatbot requests
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'talk') {
    header('Content-Type: application/json');

    $userMessage = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($userMessage)) {
        echo json_encode(['error' => 'Message cannot be empty']);
        exit;
    }

    // Limit message length
    $userMessage = substr($userMessage, 0, 500);

    try {
        $response = getChatbotResponse($userMessage);
        $intent = $response['intent'] ?? 'general';

        // Log conversation
        if (function_exists('logChatbotConversation')) {
            logChatbotConversation($userMessage, $response['message'], $intent);
        }

        echo json_encode([
            'success' => true,
            'message' => $response['message'],
            'suggestions' => $response['suggestions'] ?? [],
            'timestamp' => date('H:i')
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'error' => 'An error occurred: ' . $e->getMessage()
        ]);
    }

    exit;
}

?>