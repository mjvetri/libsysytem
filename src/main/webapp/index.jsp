<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ taglib prefix="c" uri="http://java.sun.com/jsp/jstl/core" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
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
            <div class="featured-book" id="featuredBook">
                <c:if test="${not empty featuredBook}">
                <div class="book-info">
                    <h1 class="book-title">${featuredBook.title}</h1>
                    <div class="book-meta">
                        <span>By <strong>${featuredBook.author}</strong></span>
                        <span>Read by <strong>${featuredBook.narrator}</strong></span>
                    </div>
                    <div class="book-stats">
                        <span><i class="fas fa-star"></i> ${featuredBook.rating}</span>
                        <span><i class="fas fa-clock"></i> ${featuredBook.duration}</span>
                    </div>
                    <p class="book-description">${featuredBook.description}</p>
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
                    <img src="${featuredBook.cover}" alt="${featuredBook.title} by ${featuredBook.author}">
                </div>
                </c:if>
            </div>

            <!-- Similar Books Section -->
            <div class="section">
                <h2 class="section-title">MORE SIMILAR BOOKS</h2>
                <div class="books-grid" id="similarBooks">
                    <c:forEach var="book" items="${similarBooks}">
                    <div class="book-card">
                        <img src="${book.cover}" alt="${book.title}">
                        <div class="book-card-info">
                            <h3>${book.title}</h3>
                            <p>${book.author}</p>
                            <div class="book-rating">
                                <i class="fas fa-star"></i> ${book.rating}
                            </div>
                        </div>
                    </div>
                    </c:forEach>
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
                <c:forEach var="book" items="${searchResults}">
                <div class="search-result-item">
                    <img src="${book.cover}" alt="${book.title}">
                    <div class="result-info">
                        <h3>${book.title}</h3>
                        <p>By ${book.author}</p>
                        <span class="genre">${book.genre}</span>
                    </div>
                </div>
                </c:forEach>
            </div>
        </section>

        <!-- Categories Page -->
        <section id="categories" class="page">
            <h1 class="page-title">Categories</h1>
            <div class="categories-grid" id="categoriesGrid">
                <c:forEach var="category" items="${categories}">
                <div class="category-card">
                    <i class="fas ${category.icon}"></i>
                    <h3>${category.name}</h3>
                    <p>${category.count} books</p>
                </div>
                </c:forEach>
            </div>
        </section>

        <!-- Admin Page -->
        <section id="admin" class="page">
            <h1 class="page-title">Admin Panel</h1>

            <!-- Login Form (shown when not authenticated) -->
            <div id="adminLogin" class="admin-login">
                <div class="login-card">
                    <h2>Admin Login</h2>
                    <form id="loginForm" action="admin" method="post">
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
            <c:if test="${sessionScope.adminLoggedIn}">
            <div id="adminDashboard" class="admin-dashboard">
                <div class="admin-header">
                    <h2>Library Management</h2>
                    <form action="admin" method="post" style="display: inline;">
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
                                <c:forEach var="book" items="${books}">
                                <tr>
                                    <td>${book.id}</td>
                                    <td>${book.title}</td>
                                    <td>${book.author}</td>
                                    <td>${book.genre}</td>
                                    <td>${book.available}</td>
                                    <td>${book.total}</td>
                                    <td>
                                        <button class="btn btn-sm btn-edit" onclick="editBook(${book.id})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form action="admin" method="post" style="display: inline;">
                                            <input type="hidden" name="action" value="deleteBook">
                                            <input type="hidden" name="bookId" value="${book.id}">
                                            <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Delete this book?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                </c:forEach>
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
                                <p class="stat-number">${analytics.totalBooks}</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-users"></i>
                            <div class="stat-info">
                                <h4>Total Members</h4>
                                <p class="stat-number">${analytics.totalMembers}</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-book-open"></i>
                            <div class="stat-info">
                                <h4>Books Issued</h4>
                                <p class="stat-number">${analytics.booksIssued}</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-clock"></i>
                            <div class="stat-info">
                                <h4>Overdue Books</h4>
                                <p class="stat-number">${analytics.overdueBooks}</p>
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
                            <a href="payment" class="btn btn-primary" target="_blank">
                                <i class="fas fa-credit-card"></i> Payment Center
                            </a>
                            <a href="xml" class="btn btn-secondary" style="margin-left: 10px;">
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
                            <a href="xml" class="btn btn-primary">
                                <i class="fas fa-file-code"></i> Open XML Management
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            </c:if>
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
            <form id="bookForm" action="admin" method="post">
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

    <script src="script.js"></script>
</body>
</html>