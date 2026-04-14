<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

// Get data for the page
$featuredBook = getFeaturedBook($conn);
$similarBooks = getSimilarBooks($conn, $featuredBook ? $featuredBook['id'] : 0);
$categories = getCategories($conn);
$analytics = getAnalytics($conn);
$books = getAllBooks($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System - PHP</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-book-open"></i>
        </div>
        <nav class="nav-menu">
            <a href="#" class="nav-item active" data-page="home">
                <i class="fas fa-home"></i>
            </a>
            <a href="#" class="nav-item" data-page="search">
                <i class="fas fa-search"></i>
            </a>
            <a href="chatbot.php" class="nav-item" title="Chat with Library Assistant">
                <i class="fas fa-robot"></i>
            </a>
            <a href="#" class="nav-item" data-page="categories">
                <i class="fas fa-th-large"></i>
            </a>
            <a href="#" class="nav-item" data-page="admin">
                <i class="fas fa-user-shield"></i>
            </a>
            <a href="#" class="nav-item" data-page="settings">
                <i class="fas fa-cog"></i>
            </a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <main class="main-content">
        <!-- Home Page -->
        <section id="home" class="page active">
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="homeSearch" class="search-input" placeholder="Search for books, authors, or genres...">
            </div>

            <!-- Featured Book -->
            <?php if ($featuredBook): ?>
            <div class="featured-book" id="featuredBook">
                <div class="book-info">
                    <h1 class="book-title"><?php echo htmlspecialchars($featuredBook['title']); ?></h1>
                    <div class="book-meta">
                        <span>By <strong><?php echo htmlspecialchars($featuredBook['author']); ?></strong></span>
                        <span>Read by <strong><?php echo htmlspecialchars($featuredBook['narrator']); ?></strong></span>
                    </div>
                    <div class="book-stats">
                        <span><i class="fas fa-star"></i> <?php echo $featuredBook['rating']; ?></span>
                        <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($featuredBook['duration']); ?></span>
                    </div>
                    <p class="book-description"><?php echo htmlspecialchars($featuredBook['description']); ?></p>
                    <div class="book-actions">
                        <button class="btn btn-primary">
                            <i class="fas fa-play"></i> LISTEN NOW
                        </button>
                        <button class="btn btn-secondary">
                            <i class="fas fa-heart"></i> ADD TO WISHLIST
                        </button>
                    </div>
                </div>
                <div class="book-cover">
                    <img src="<?php echo htmlspecialchars($featuredBook['cover']); ?>" alt="<?php echo htmlspecialchars($featuredBook['title']); ?> by <?php echo htmlspecialchars($featuredBook['author']); ?>">
                </div>
            </div>
            <?php endif; ?>

            <!-- Similar Books Section -->
            <div class="section">
                <h2 class="section-title">MORE SIMILAR BOOKS</h2>
                <div class="books-grid" id="similarBooks">
                    <?php foreach ($similarBooks as $book): ?>
                    <div class="book-card">
                        <img src="<?php echo htmlspecialchars($book['cover']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                        <div class="book-card-info">
                            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p><?php echo htmlspecialchars($book['author']); ?></p>
                            <div class="book-rating">
                                <i class="fas fa-star"></i> <?php echo $book['rating']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Search Page -->
        <section id="search" class="page">
            <h1 class="page-title">Search Library</h1>
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="mainSearch" class="search-input" placeholder="Search for books, authors, or genres...">
            </div>
            <div class="search-filters">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="books">Books</button>
                <button class="filter-btn" data-filter="authors">Authors</button>
                <button class="filter-btn" data-filter="genres">Genres</button>
            </div>
            <div class="search-results" id="searchResults">
                <!-- Search results will appear here -->
            </div>
        </section>

        <!-- Categories Page -->
        <section id="categories" class="page">
            <h1 class="page-title">Categories</h1>
            <div class="categories-grid" id="categoriesGrid">
                <?php foreach ($categories as $category): ?>
                <div class="category-card">
                    <i class="fas <?php echo htmlspecialchars($category['icon']); ?>"></i>
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo $category['count']; ?> books</p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Admin Page -->
        <section id="admin" class="page">
            <h1 class="page-title">Admin Panel</h1>

            <!-- Login Form (shown when not authenticated) -->
            <div id="adminLogin" class="admin-login" <?php if (isset($_SESSION['admin_logged_in'])) echo 'style="display: none;"'; ?>>
                <div class="login-card">
                    <h2>Admin Login</h2>
                    <?php if (isset($_SESSION['login_error'])): ?>
                        <div class="error-message"><?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?></div>
                    <?php endif; ?>
                    <form action="admin.php" method="post">
                        <input type="hidden" name="action" value="login">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                </div>
            </div>

            <!-- Admin Dashboard (shown when authenticated) -->
            <?php if (isset($_SESSION['admin_logged_in'])): ?>
            <div id="adminDashboard" class="admin-dashboard">
                <div class="admin-header">
                    <h2>Library Management</h2>
                    <form action="admin.php" method="post" style="display: inline;">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>

                <div class="admin-tabs">
                    <button class="tab-btn active" data-tab="books">Manage Books</button>
                    <button class="tab-btn" data-tab="members">Manage Members</button>
                    <button class="tab-btn" data-tab="issued">Issued Books</button>
                    <button class="tab-btn" data-tab="analytics">Analytics</button>
                    <button class="tab-btn" data-tab="payments">Payments</button>
                    <button class="tab-btn" data-tab="xml">XML Data</button>
                </div>

                <!-- Manage Books Tab -->
                <div id="booksTab" class="tab-content active">
                    <div class="tab-header">
                        <h3>Books Inventory</h3>
                        <button class="btn btn-primary" onclick="showBookModal()">
                            <i class="fas fa-plus"></i> Add New Book
                        </button>
                    </div>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Genre</th>
                                    <th>Available</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?php echo $book['id']; ?></td>
                                    <td><?php echo htmlspecialchars($book['title']); ?></td>
                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                    <td><?php echo htmlspecialchars($book['genre']); ?></td>
                                    <td><?php echo $book['available']; ?></td>
                                    <td><?php echo $book['total']; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-edit" onclick="editBook(<?php echo $book['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="admin.php" method="post" style="display: inline;">
                                            <input type="hidden" name="action" value="deleteBook">
                                            <input type="hidden" name="bookId" value="<?php echo $book['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Delete this book?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Analytics Tab -->
                <div id="analyticsTab" class="tab-content">
                    <h3>Library Analytics</h3>
                    <div class="analytics-grid">
                        <div class="stat-card">
                            <i class="fas fa-book"></i>
                            <div class="stat-info">
                                <h4>Total Books</h4>
                                <p class="stat-number"><?php echo $analytics['totalBooks']; ?></p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-users"></i>
                            <div class="stat-info">
                                <h4>Total Members</h4>
                                <p class="stat-number"><?php echo $analytics['totalMembers']; ?></p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-book-open"></i>
                            <div class="stat-info">
                                <h4>Books Issued</h4>
                                <p class="stat-number"><?php echo $analytics['booksIssued']; ?></p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-clock"></i>
                            <div class="stat-info">
                                <h4>Overdue Books</h4>
                                <p class="stat-number"><?php echo $analytics['overdueBooks']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payments Tab -->
                <div id="paymentsTab" class="tab-content">
                    <h3>Payment Management</h3>
                    <div class="admin-section">
                        <p>Manage library payments, fines, and financial transactions.</p>
                        <div style="margin-top: 20px;">
                            <a href="payment.php" class="btn btn-primary" target="_blank">
                                <i class="fas fa-credit-card"></i> Payment Center
                            </a>
                            <a href="xml_management.php" class="btn btn-secondary" style="margin-left: 10px;">
                                <i class="fas fa-file-code"></i> XML Management
                            </a>
                        </div>
                    </div>
                </div>

                <!-- XML Data Tab -->
                <div id="xmlTab" class="tab-content">
                    <h3>XML Data Management</h3>
                    <div class="admin-section">
                        <p>Export and import library data in XML format.</p>
                        <div style="margin-top: 20px;">
                            <a href="xml_management.php" class="btn btn-primary">
                                <i class="fas fa-file-code"></i> Open XML Management
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </section>

        <!-- Settings Page -->
        <section id="settings" class="page">
            <h1 class="page-title">Settings</h1>
            <div class="settings-container">
                <div class="settings-section">
                    <h3>General Settings</h3>
                    <div class="setting-item">
                        <label>Library Name</label>
                        <input type="text" value="Central Library" class="setting-input">
                    </div>
                    <div class="setting-item">
                        <label>Books Per Page</label>
                        <select class="setting-input">
                            <option>10</option>
                            <option>20</option>
                            <option selected>30</option>
                            <option>50</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal for Add/Edit Book -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeBookModal()">&times;</span>
            <h2 id="modalTitle">Add New Book</h2>
            <form id="bookForm" action="admin.php" method="post">
                <input type="hidden" name="action" value="saveBook">
                <input type="hidden" name="bookId" id="bookId">
                <div class="form-row">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="author">Author</label>
                        <input type="text" id="author" name="author" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="genre">Genre</label>
                        <input type="text" id="genre" name="genre" required>
                    </div>
                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="total">Total Copies</label>
                        <input type="number" id="total" name="total" required min="1">
                    </div>
                    <div class="form-group">
                        <label for="available">Available Copies</label>
                        <input type="number" id="available" name="available" required min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label for="cover">Cover Image URL</label>
                    <input type="url" id="cover" name="cover">
                </div>
                <button type="submit" class="btn btn-primary">Save Book</button>
            </form>
        </div>
    </div>

    <!-- Chatbot Widget -->
    <div id="chatbotWidget" class="chatbot-widget">
        <div class="chatbot-widget-header">
            <span>Library Assistant 🤖</span>
            <button id="closeChatbot" class="close-chatbot">×</button>
        </div>
        <div class="chatbot-widget-body">
            <div class="chatbot-widget-messages" id="chatbotMessages">
                <div class="chatbot-widget-message bot-message">
                    <p>Hi! 👋 I'm your library assistant. How can I help?</p>
                </div>
            </div>
            <div class="chatbot-widget-input">
                <input type="text" id="chatbotInput" placeholder="Ask me anything..." autocomplete="off">
                <button id="sendChatbot" class="send-btn">➤</button>
            </div>
        </div>
    </div>

    <!-- Chatbot Toggle Button -->
    <button id="chatbotToggle" class="chatbot-toggle" title="Open Chat">
        <i class="fas fa-comments"></i>
    </button>

    <script src="script.js"></script>
    <script>
        // Chatbot Widget JS
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotWidget = document.getElementById('chatbotWidget');
        const closeChatbot = document.getElementById('closeChatbot');
        const chatbotInput = document.getElementById('chatbotInput');
        const sendChatbot = document.getElementById('sendChatbot');
        const chatbotMessages = document.getElementById('chatbotMessages');

        // Toggle chatbot visibility
        chatbotToggle.addEventListener('click', function() {
            chatbotWidget.classList.toggle('active');
            chatbotToggle.classList.toggle('hidden');
            if (chatbotWidget.classList.contains('active')) {
                chatbotInput.focus();
            }
        });

        // Close chatbot
        closeChatbot.addEventListener('click', function() {
            chatbotWidget.classList.remove('active');
            chatbotToggle.classList.remove('hidden');
        });

        // Send message
        function sendChatbotMessage() {
            const message = chatbotInput.value.trim();
            if (!message) return;

            // Add user message
            const userMessageDiv = document.createElement('div');
            userMessageDiv.className = 'chatbot-widget-message user-message';
            userMessageDiv.innerHTML = '<p>' + escapeHtml(message) + '</p>';
            chatbotMessages.appendChild(userMessageDiv);

            chatbotInput.value = '';

            // Add typing indicator
            const typingDiv = document.createElement('div');
            typingDiv.className = 'chatbot-widget-message bot-message typing';
            typingDiv.innerHTML = '<p>⏳ Typing...</p>';
            chatbotMessages.appendChild(typingDiv);

            // Scroll to bottom
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;

            // Send to API
            fetch('api/chatbot.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ message: message })
            })
            .then(response => response.json())
            .then(data => {
                // Remove typing indicator
                typingDiv.remove();

                if (data.success) {
                    const botMessageDiv = document.createElement('div');
                    botMessageDiv.className = 'chatbot-widget-message bot-message';
                    botMessageDiv.innerHTML = '<p>' + escapeHtml(data.message).replace(/\n/g, '<br>') + '</p>';
                    chatbotMessages.appendChild(botMessageDiv);
                } else {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'chatbot-widget-message bot-message error';
                    errorDiv.innerHTML = '<p>Sorry, I encountered an error. Please try again.</p>';
                    chatbotMessages.appendChild(errorDiv);
                }

                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            })
            .catch(error => {
                typingDiv.remove();
                console.error('Error:', error);
                const errorDiv = document.createElement('div');
                errorDiv.className = 'chatbot-widget-message bot-message error';
                errorDiv.innerHTML = '<p>Error connecting to chatbot service.</p>';
                chatbotMessages.appendChild(errorDiv);
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
            });
        }

        sendChatbot.addEventListener('click', sendChatbotMessage);
        chatbotInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendChatbotMessage();
            }
        });

        // Utility function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Open full chatbot on double click
        chatbotToggle.addEventListener('dblclick', function() {
            window.location.href = 'chatbot.php';
        });
    </script>
</body>
</html>