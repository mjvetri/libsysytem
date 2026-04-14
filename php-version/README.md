# Library Management System - PHP Version

This is a PHP implementation of the Library Management System with MySQL database connectivity.

## Prerequisites

- PHP 7.4 or higher
- MySQL Server 5.7 or higher
- Apache/Nginx web server (or PHP built-in server for development)

## Setup Instructions

### 1. Database Setup

1. Start MySQL Server
2. Create a database and run the SQL script:
   ```sql
   mysql -u root -p < ../database.sql
   ```
3. Add payment functionality by running:
   ```sql
   mysql -u root -p < database_payments.sql
   ```
4. Add chatbot functionality by running:
   ```sql
   mysql -u root -p < database_chatbot.sql
   ```

### 2. Web Server Configuration

#### Using Apache:
- Place the `php-version` folder in your web root (e.g., `htdocs` or `www`)
- Ensure `mod_rewrite` is enabled if needed
- Access at: `http://localhost/php-version/`

#### Using PHP Built-in Server:
```bash
cd php-version
php -S localhost:8000
```
Access at: `http://localhost:8000/`

### 3. Database Configuration

Update `config.php` with your database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'library_db');
```

## Features

- **Public Features:**
  - Browse featured books
  - Search books with real-time AJAX
  - View book categories
  - Responsive design

- **Admin Features:**
  - Secure login system (username: admin, password: admin123)
  - Add/edit/delete books
  - View library analytics
  - Payment management and fine collection
  - XML data export/import
  - Session-based authentication

- **Payment Features:**
  - Fine calculation for overdue books ($0.50/day)
  - Multiple payment methods (Credit Card, PayPal, etc.)
  - Payment history tracking
  - Transaction receipts

- **XML Features:**
  - Export books, members, and payments to XML
  - Import books from XML (with duplicate handling)
  - Generate payment receipts in XML format
  - Data migration and backup support

- **Chatbot Features:**
  - Rule-based AI assistant for library queries
  - Answers about library hours, borrowing policies, fines
  - Book search assistance and recommendations
  - Membership information and support
  - Floating widget for easy access
  - Full-page chatbot interface (double-click widget to open)

## Project Structure

```
php-version/
├── index.php                  # Main application page
├── admin.php                  # Admin actions handler
├── payment.php                # Payment center page
├── xml_management.php         # XML data management page
├── chatbot.php                # Full-page chatbot interface
├── config.php                 # Database configuration
├── functions.php              # Database functions
├── payment_functions.php      # Payment processing functions
├── xml_functions.php          # XML export/import functions
├── chatbot_functions.php      # Chatbot logic and responses
├── styles.css                 # CSS styles (includes chatbot styling)
├── script.js                  # JavaScript functionality
├── test.php                   # Database connection test
├── database_payments.sql      # Payment table schema
├── database_chatbot.sql       # Chatbot conversations table schema
├── api/
│   ├── search.php             # AJAX search endpoint
│   ├── chatbot.php            # Chatbot API endpoint
│   └── ...
└── README.md                  # This file
```

## Security Features

- Prepared statements for SQL injection prevention
- Session-based authentication
- Input sanitization with `htmlspecialchars()`
- CSRF protection through POST requests

## API Endpoints

- `GET /api/search.php?q={query}&filter={filter}` - Search books
  - Filters: `all`, `books`, `authors`, `genres`
- `POST /api/chatbot.php` - Send message to chatbot
  - Request: `{"message": "user query"}`
  - Response: `{"success": true, "message": "bot response", "suggestions": [...], "intent": "..."}`
- `GET /api/chatbot.php?action=suggestions&intent={intent}` - Get quick reply suggestions

## How to Use the Chatbot

### Chatbot Widget (Bottom Right)
1. Click the chat button (💬) at the bottom right of any page
2. The chatbot widget will open with suggested questions
3. Type your question or click on a suggestion
4. The chatbot will provide helpful information

### Chatbot Topics
The chatbot can help with:
- **Library Hours:** Opening times, holiday schedules
- **Borrowing Policy:** How many books, loan duration, renewals
- **Returning Books:** Return deadline, late fees, renewal process
- **Fines & Payments:** Fine amounts, payment methods, payment history
- **Membership:** Registration, member benefits, fees
- **Book Search:** How to search, filters, recommendations
- **Contact Information:** Phone, email, address

### Full-Page Chatbot
- Double-click the chatbot button to open the full-page interface
- Provides extended conversation view
- Easily access chatbot history and suggestions

## Technologies Used

- **Backend:** PHP 7.4+, MySQL
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Database:** MySQL with prepared statements
- **AJAX:** Fetch API for real-time search and chatbot
- **Chatbot:** Rule-based intent matching with keyword detection

## Development Notes

- Uses MySQLi extension for database connectivity
- Implements MVC-like structure with separation of concerns
- AJAX search with debouncing for better performance
- Responsive design that works on mobile and desktop

## Production Deployment

For production deployment:
1. Use proper password hashing for authentication
2. Implement HTTPS
3. Configure proper session settings
4. Set up database connection pooling
5. Add error logging and monitoring
6. Use environment variables for sensitive data