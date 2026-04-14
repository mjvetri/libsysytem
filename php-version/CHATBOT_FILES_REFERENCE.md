# Chatbot Files Reference Guide

## 📁 Complete File List

### Core Chatbot Files

#### 1. **chatbot_functions.php** ⭐ **ESSENTIAL**
- **Location:** `php-version/chatbot_functions.php`
- **Purpose:** Main chatbot logic and intent matching
- **Size:** ~12 KB
- **Lines:** 400+
- **Functions:**
  - `getChatbotResponse()` - Main chatbot logic
  - `findBestMatch()` - Intent matching algorithm
  - `getQuickReplies()` - Generates suggestions
  - `logChatbotConversation()` - Analytics logging
  - `getChatbotStats()` - Admin statistics

**Key Features:**
```php
// 9 Intent Categories
- hours (library opening times)
- membership (registration)
- borrowing (lending policies)
- return (return policies)
- search (book search help)
- fines (fine information)
- contact (location/phone)
- recommendations (book suggestions)
- greeting (welcome responses)
```

---

#### 2. **api/chatbot.php** ⭐ **ESSENTIAL**
- **Location:** `php-version/api/chatbot.php`
- **Purpose:** REST API endpoint for chatbot
- **Size:** ~3 KB
- **Lines:** 80+
- **Endpoints:**
  - `POST /api/chatbot.php` - Process user message
  - `GET /api/chatbot.php?action=suggestions` - Get suggestions
  - `GET /api/chatbot.php?action=stats` - Admin stats

**Handles:**
- POST requests with JSON messages
- Response validation and formatting
- Error handling
- Admin authentication

---

#### 3. **chatbot.php** ⭐ **ESSENTIAL**
- **Location:** `php-version/chatbot.php`
- **Purpose:** Full-page chatbot interface
- **Size:** ~10 KB
- **Lines:** 290+
- **Features:**
  - Professional chat layout
  - Message history
  - Real-time updates
  - Responsive design
  - Typing indicators

**UI Components:**
- Chat header with title
- Messages container (scrollable)
- Input area with send button
- Suggestion buttons
- Typing animation

---

### Database Setup

#### 4. **database_chatbot.sql**
- **Location:** `php-version/database_chatbot.sql`
- **Purpose:** Create chatbot database table
- **Size:** ~1 KB
- **SQL:**
  - Creates `chatbot_conversations` table
  - Sets up indexes for performance
  - UTF-8 character set

**Table Schema:**
```sql
chatbot_conversations {
    id: INT PRIMARY KEY AUTO_INCREMENT
    session_id: VARCHAR(100)
    user_message: TEXT
    bot_response: TEXT
    intent: VARCHAR(50)
    user_ip: VARCHAR(45)
    timestamp: TIMESTAMP
    indexes: session_id, intent, timestamp
}
```

---

### Testing & Documentation

#### 5. **chatbot_test.php** ✅ **TEST SUITE**
- **Location:** `php-version/chatbot_test.php`
- **Purpose:** Comprehensive test suite
- **Size:** ~7 KB
- **Lines:** 200+
- **Tests:**
  1. Intent matching (10 test cases)
  2. Response structure validation
  3. Quick replies generation
  4. Input validation
  5. Performance benchmarking
  6. Accuracy testing (9+ test cases)

**Test Output:**
- HTML table with results
- Pass/fail indicators
- Performance metrics
- Accuracy percentages

---

#### 6. **CHATBOT_DOCUMENTATION.md** 📖 **REFERENCE**
- **Location:** `php-version/CHATBOT_DOCUMENTATION.md`
- **Purpose:** Complete technical documentation
- **Size:** ~15 KB
- **Contents:**
  - Architecture overview
  - Function reference
  - Intent matching algorithm
  - Security features
  - Performance notes
  - Troubleshooting guide
  - Deployment checklist
  - Browser compatibility

---

#### 7. **CHATBOT_QUICKSTART.md** 📖 **BEGINNER**
- **Location:** `php-version/CHATBOT_QUICKSTART.md`
- **Purpose:** 5-minute setup guide
- **Size:** ~8 KB
- **Contents:**
  - Quick start (5 minutes)
  - Feature overview
  - Testing instructions
  - Customization guide
  - API reference
  - Troubleshooting

---

#### 8. **CHATBOT_DEPLOYMENT.md** 📖 **DEPLOYMENT**
- **Location:** `php-version/CHATBOT_DEPLOYMENT.md`
- **Purpose:** Deployment and operations guide
- **Size:** ~12 KB
- **Contents:**
  - Pre-deployment checklist
  - Testing procedures
  - Performance benchmarks
  - Security verification
  - Post-deployment tasks
  - Maintenance schedule
  - Version info
  - Roadmap

---

### Main Documentation

#### 9. **CHATBOT_IMPLEMENTATION.md** 📖 **OVERVIEW**
- **Location:** `wt labs/CHATBOT_IMPLEMENTATION.md`
- **Purpose:** High-level implementation summary
- **Size:** ~12 KB
- **Contents:**
  - Feature overview
  - Files structure
  - Key features
  - Statistics
  - Quick start
  - Tech highlights
  - Example conversations

---

## 📊 File Statistics

### Code Files
| File | Type | Size | Lines | Purpose |
|------|------|------|-------|---------|
| chatbot_functions.php | PHP | 12 KB | 400+ | Core logic |
| api/chatbot.php | PHP | 3 KB | 80+ | API endpoint |
| chatbot.php | PHP/HTML | 10 KB | 290+ | UI interface |
| database_chatbot.sql | SQL | 1 KB | 20+ | Database |
| chatbot_test.php | PHP | 7 KB | 200+ | Tests |
| **TOTAL** | | **33 KB** | **990+** | |

### Documentation Files
| File | Type | Size | Purpose |
|------|------|------|---------|
| CHATBOT_DOCUMENTATION.md | Markdown | 15 KB | Technical docs |
| CHATBOT_QUICKSTART.md | Markdown | 8 KB | Quick start |
| CHATBOT_DEPLOYMENT.md | Markdown | 12 KB | Deployment |
| CHATBOT_IMPLEMENTATION.md | Markdown | 12 KB | Overview |
| **TOTAL** | | **47 KB** | |

### Grand Total
- **Code:** 33 KB / 990+ lines
- **Documentation:** 47 KB
- **Total:** 80 KB / 1,200+ lines

---

## 📋 Updated Files

### 1. **index.php**
- **Changes:** Added chatbot widget HTML and JavaScript
- **Lines Added:** 100+
- **Sections Modified:**
  - Before `</body>` tag: Added widget HTML
  - Added JavaScript event handlers
  - Added styling for toggle button

---

### 2. **styles.css**
- **Changes:** Added complete chatbot styling
- **Lines Added:** 200+
- **Sections Added:**
  ```css
  .chatbot-toggle          /* Toggle button */
  .chatbot-widget          /* Widget container */
  .chatbot-widget-header   /* Header styling */
  .chatbot-widget-body     /* Body container */
  .chatbot-widget-messages /* Messages area */
  .message                 /* Message styling */
  .chatbot-widget-input    /* Input area */
  .send-btn                /* Send button */
  /* ... plus responsive design */
  ```

**Color Palette:**
- Primary Purple: #667eea
- Secondary Purple: #764ba2
- Light Gray: #e0e0e0
- Error Red: #ffebee

---

### 3. **README.md**
- **Changes:** Added chatbot documentation
- **Sections Added:**
  - Chatbot features section
  - How to Use the Chatbot
  - Updated API endpoints
  - Updated project structure
  - Updated technologies used
  - Database setup for chatbot

---

## 🗂️ Directory Structure

```
php-version/
├── chatbot.php                    ⭐ Full-page interface
├── chatbot_functions.php          ⭐ Core logic
├── chatbot_test.php               ✅ Tests
├── database_chatbot.sql           ✅ Database schema
├── CHATBOT_DOCUMENTATION.md       📖 Technical docs
├── CHATBOT_QUICKSTART.md          📖 Quick start
├── CHATBOT_DEPLOYMENT.md          📖 Deployment
├── api/
│   └── chatbot.php                ⭐ API endpoint
├── styles.css                     (Updated)
├── index.php                      (Updated)
└── README.md                      (Updated)

wt labs/
└── CHATBOT_IMPLEMENTATION.md      📖 Overview
```

---

## 🚀 Deployment Filesize Reference

### Minimum Upload (Core Files Only)
```
chatbot_functions.php    12 KB
api/chatbot.php           3 KB
chatbot.php              10 KB
database_chatbot.sql      1 KB
─────────────────────────────
TOTAL                    26 KB
+ Updated files          20 KB
─────────────────────────────
TOTAL WITH UPDATES       46 KB
```

### Recommended Upload (With Documentation)
```
Core files               26 KB
Documentation           47 KB
─────────────────────────────
TOTAL                   73 KB
+ Updated files         20 KB
─────────────────────────────
TOTAL                   93 KB
```

---

## 📝 Function Reference

### chatbot_functions.php

```php
// Main function
getChatbotResponse($userQuery): array
  Returns: {
    'message': string,
    'suggestions': array,
    'intent': string
  }

// Helper functions
findBestMatch($query, $intents): array|false
getQuickReplies($intent): array
logChatbotConversation($userMessage, $botResponse, $intent): void
getChatbotStats(): array

// Intent categories
'greeting', 'hours', 'membership', 'borrowing',
'return', 'search', 'fines', 'contact', 'recommendations'
```

### api/chatbot.php

```php
// POST endpoint
POST /api/chatbot.php
Request: { "message": "user question" }
Response: { "success": bool, "message": string, "suggestions": array }

// GET endpoints
GET /api/chatbot.php?action=suggestions&intent=INTENT
GET /api/chatbot.php?action=stats (admin only)
```

---

## 🔍 File Dependencies

### Dependency Graph
```
index.php
├── styles.css           (Updated with chatbot CSS)
├── script.js            (No changes)
└── chatbot widget JS    (Embedded in index.php)
    └── api/chatbot.php
        └── chatbot_functions.php
            └── config.php
                └── database

chatbot.php
├── config.php
├── chatbot_functions.php
└── styles.css

chatbot_test.php
├── config.php
└── chatbot_functions.php
```

---

## ✅ Verification Checklist

- [x] All code files created
- [x] All documentation created
- [x] Database schema created
- [x] Test suite included
- [x] UI styling complete
- [x] API endpoint functional
- [x] Security measures implemented
- [x] Mobile responsive
- [x] Browser compatible
- [x] Performance optimized

---

## 📚 How to Use This Guide

1. **Quick Start:** Read CHATBOT_QUICKSTART.md
2. **Setup:** Run database_chatbot.sql
3. **Testing:** Open chatbot_test.php in browser
4. **Deployment:** Follow CHATBOT_DEPLOYMENT.md
5. **Customization:** Edit chatbot_functions.php
6. **Troubleshooting:** Check CHATBOT_DOCUMENTATION.md

---

## 🎯 Next Actions

1. ✅ Upload files to server
2. ✅ Run database setup script
3. ✅ Test with chatbot_test.php
4. ✅ Verify widget appears
5. ✅ Monitor error logs
6. ✅ Gather user feedback

---

*Last Updated: April 14, 2026*
*Version: 1.0*
*Status: Complete & Ready for Deployment* ✅