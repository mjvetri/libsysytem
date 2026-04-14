// Navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.nav-item');
    const pages = document.querySelectorAll('.page');

    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();

            // Remove active class from all nav items and pages
            navItems.forEach(nav => nav.classList.remove('active'));
            pages.forEach(page => page.classList.remove('active'));

            // Add active class to clicked nav item
            this.classList.add('active');

            // Show corresponding page
            const pageId = this.getAttribute('data-page');
            document.getElementById(pageId).classList.add('active');
        });
    });

    // Admin tabs functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all tabs and contents
            tabBtns.forEach(tab => tab.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            // Add active class to clicked tab
            this.classList.add('active');

            // Show corresponding content
            const tabId = this.getAttribute('data-tab') + 'Tab';
            document.getElementById(tabId).classList.add('active');
        });
    });

    // Search functionality
    const homeSearch = document.getElementById('homeSearch');
    const mainSearch = document.getElementById('mainSearch');
    const searchResults = document.getElementById('searchResults');
    const filterBtns = document.querySelectorAll('.filter-btn');

    let currentFilter = 'all';

    // Filter buttons
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            performSearch();
        });
    });

    // Search input handlers
    function setupSearch(input) {
        let searchTimeout;
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
    }

    setupSearch(homeSearch);
    setupSearch(mainSearch);

    function performSearch() {
        const query = mainSearch.value.trim() || homeSearch.value.trim();
        if (query.length < 2) {
            searchResults.innerHTML = '';
            return;
        }

        fetch(`api/search.php?q=${encodeURIComponent(query)}&filter=${currentFilter}`)
            .then(response => response.json())
            .then(data => {
                displaySearchResults(data);
            })
            .catch(error => {
                console.error('Search error:', error);
                searchResults.innerHTML = '<p>Error performing search</p>';
            });
    }

    function displaySearchResults(books) {
        if (books.length === 0) {
            searchResults.innerHTML = '<p>No books found</p>';
            return;
        }

        const html = books.map(book => `
            <div class="search-result-item">
                <img src="${escapeHtml(book.cover)}" alt="${escapeHtml(book.title)}">
                <div class="result-info">
                    <h3>${escapeHtml(book.title)}</h3>
                    <p>By ${escapeHtml(book.author)}</p>
                    <span class="genre">${escapeHtml(book.genre)}</span>
                </div>
            </div>
        `).join('');

        searchResults.innerHTML = html;
    }
});

// Modal functionality
function showBookModal(bookId = null) {
    const modal = document.getElementById('bookModal');
    const form = document.getElementById('bookForm');
    const modalTitle = document.getElementById('modalTitle');

    if (bookId) {
        modalTitle.textContent = 'Edit Book';
        // In a real implementation, you would fetch book data here
        // For now, we'll just show the modal
    } else {
        modalTitle.textContent = 'Add New Book';
        form.reset();
        document.getElementById('bookId').value = '';
    }

    modal.style.display = 'block';
}

function closeBookModal() {
    document.getElementById('bookModal').style.display = 'none';
}

function editBook(bookId) {
    // In a real implementation, you would fetch book data and populate the form
    // For now, we'll just show the modal
    showBookModal(bookId);
}

// Utility function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('bookModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}

const categories = [
    { name: "Mystery", icon: "fa-mask", count: 24 },
    { name: "Science Fiction", icon: "fa-rocket", count: 18 },
    { name: "Romance", icon: "fa-heart", count: 32 },
    { name: "Thriller", icon: "fa-fire", count: 27 },
    { name: "Biography", icon: "fa-user", count: 15 },
    { name: "History", icon: "fa-landmark", count: 21 },
    { name: "Fantasy", icon: "fa-dragon", count: 19 },
    { name: "Horror", icon: "fa-ghost", count: 14 }
];

// State Management
let isAdminLoggedIn = false;
let currentEditingBook = null;
let currentEditingMember = null;

// Initialize App
document.addEventListener('DOMContentLoaded', function() {
    initializeNavigation();
    loadSimilarBooks();
    loadCategories();
    initializeSearch();
    initializeAdminPanel();
    updateAnalytics();
    
    // Set today's date for issue date field
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('issueDate').value = today;
    
    // Set default due date (30 days from today)
    const dueDate = new Date();
    dueDate.setDate(dueDate.getDate() + 30);
    document.getElementById('dueDate').value = dueDate.toISOString().split('T')[0];
});

// Navigation
function initializeNavigation() {
    const navItems = document.querySelectorAll('.nav-item');
    const pages = document.querySelectorAll('.page');
    
    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const targetPage = item.getAttribute('data-page');
            
            // Update active nav item
            navItems.forEach(nav => nav.classList.remove('active'));
            item.classList.add('active');
            
            // Show target page
            pages.forEach(page => page.classList.remove('active'));
            document.getElementById(targetPage).classList.add('active');
        });
    });
}

// Load Similar Books
function loadSimilarBooks() {
    const container = document.getElementById('similarBooks');
    container.innerHTML = '';
    
    booksData.forEach(book => {
        const bookCard = document.createElement('div');
        bookCard.className = 'book-card';
        bookCard.innerHTML = `
            <img src="${book.cover}" alt="${book.title}">
            <div class="book-card-title">${book.title}</div>
            <div class="book-card-author">${book.author}</div>
        `;
        bookCard.addEventListener('click', () => showBookDetails(book));
        container.appendChild(bookCard);
    });
}

// Show Book Details
function showBookDetails(book) {
    const featuredBook = document.getElementById('featuredBook');
    featuredBook.innerHTML = `
        <div class="book-info">
            <h1 class="book-title">${book.title}</h1>
            <div class="book-meta">
                <span>By <strong>${book.author}</strong></span>
            </div>
            <div class="book-stats">
                <span><i class="fas fa-star"></i> ${book.rating}</span>
                <span><i class="fas fa-clock"></i> ${book.duration}</span>
            </div>
            <p class="book-description">${book.description}</p>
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
            <img src="${book.cover}" alt="${book.title}">
        </div>
    `;
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Load Categories
function loadCategories() {
    const container = document.getElementById('categoriesGrid');
    container.innerHTML = '';
    
    categories.forEach(category => {
        const categoryCard = document.createElement('div');
        categoryCard.className = 'category-card';
        categoryCard.innerHTML = `
            <i class="fas ${category.icon}"></i>
            <h3>${category.name}</h3>
            <p>${category.count} Books</p>
        `;
        categoryCard.addEventListener('click', () => filterByCategory(category.name));
        container.appendChild(categoryCard);
    });
}

// Search Functionality
function initializeSearch() {
    const homeSearch = document.getElementById('homeSearch');
    const mainSearch = document.getElementById('mainSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    homeSearch.addEventListener('input', (e) => performSearch(e.target.value));
    mainSearch.addEventListener('input', (e) => performSearch(e.target.value));
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            performSearch(mainSearch.value, btn.getAttribute('data-filter'));
        });
    });
}

function performSearch(query, filter = 'all') {
    const resultsContainer = document.getElementById('searchResults');
    
    if (!query) {
        resultsContainer.innerHTML = '<p style="color: var(--text-secondary);">Start typing to search for books...</p>';
        return;
    }
    
    const results = booksData.filter(book => {
        const searchText = query.toLowerCase();
        const matchesQuery = 
            book.title.toLowerCase().includes(searchText) ||
            book.author.toLowerCase().includes(searchText) ||
            book.genre.toLowerCase().includes(searchText);
        
        if (filter === 'all') return matchesQuery;
        if (filter === 'books') return matchesQuery && book.title.toLowerCase().includes(searchText);
        if (filter === 'authors') return matchesQuery && book.author.toLowerCase().includes(searchText);
        if (filter === 'genres') return matchesQuery && book.genre.toLowerCase().includes(searchText);
        
        return matchesQuery;
    });
    
    if (results.length === 0) {
        resultsContainer.innerHTML = '<p style="color: var(--text-secondary);">No results found.</p>';
        return;
    }
    
    resultsContainer.innerHTML = '';
    results.forEach(book => {
        const resultItem = document.createElement('div');
        resultItem.className = 'search-result-item';
        resultItem.innerHTML = `
            <h4>${book.title}</h4>
            <p style="color: var(--text-secondary); margin: 8px 0;">by ${book.author}</p>
            <p style="color: var(--text-tertiary); font-size: 14px;">${book.genre}</p>
            <div style="margin-top: 10px;">
                <span style="color: var(--accent-primary);"><i class="fas fa-star"></i> ${book.rating}</span>
                <span style="color: var(--text-secondary); margin-left: 15px;">${book.available} available</span>
            </div>
        `;
        resultItem.addEventListener('click', () => {
            showBookDetails(book);
            document.querySelector('[data-page="home"]').click();
        });
        resultsContainer.appendChild(resultItem);
    });
}

function filterByCategory(categoryName) {
    document.querySelector('[data-page="search"]').click();
    const mainSearch = document.getElementById('mainSearch');
    mainSearch.value = categoryName;
    performSearch(categoryName);
}

// Admin Panel
function initializeAdminPanel() {
    const loginForm = document.getElementById('loginForm');
    const logoutBtn = document.getElementById('logoutBtn');
    const tabBtns = document.querySelectorAll('.tab-btn');
    
    // Login
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        
        // Simple authentication (in production, use proper backend authentication)
        if (username === 'admin' && password === 'admin123') {
            isAdminLoggedIn = true;
            document.getElementById('adminLogin').style.display = 'none';
            document.getElementById('adminDashboard').style.display = 'block';
            loadBooksTable();
            loadMembersTable();
            loadIssuedBooksTable();
            updateAnalytics();
        } else {
            alert('Invalid credentials! Use username: admin, password: admin123');
        }
    });
    
    // Logout
    logoutBtn.addEventListener('click', () => {
        isAdminLoggedIn = false;
        document.getElementById('adminLogin').style.display = 'flex';
        document.getElementById('adminDashboard').style.display = 'none';
        loginForm.reset();
    });
    
    // Tab Navigation
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetTab = btn.getAttribute('data-tab');
            
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(targetTab + 'Tab').classList.add('active');
        });
    });
    
    // Modal handlers
    document.getElementById('addBookBtn').addEventListener('click', () => openBookModal());
    document.getElementById('addMemberBtn').addEventListener('click', () => openMemberModal());
    document.getElementById('issueBookBtn').addEventListener('click', () => openIssueModal());
    
    // Form submissions
    document.getElementById('bookForm').addEventListener('submit', handleBookSubmit);
    document.getElementById('memberForm').addEventListener('submit', handleMemberSubmit);
    document.getElementById('issueForm').addEventListener('submit', handleIssueSubmit);
    
    // Close modals
    document.querySelectorAll('.close').forEach(closeBtn => {
        closeBtn.addEventListener('click', (e) => {
            e.target.closest('.modal').classList.remove('active');
        });
    });
    
    // Close modal on outside click
    window.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('active');
        }
    });
}

// Books Table
function loadBooksTable() {
    const tbody = document.getElementById('booksTableBody');
    tbody.innerHTML = '';
    
    booksData.forEach(book => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${book.id}</td>
            <td>${book.title}</td>
            <td>${book.author}</td>
            <td>${book.genre}</td>
            <td>${book.available}</td>
            <td>${book.total}</td>
            <td>
                <button class="action-btn edit" onclick="editBook(${book.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="action-btn delete" onclick="deleteBook(${book.id})">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Members Table
function loadMembersTable() {
    const tbody = document.getElementById('membersTableBody');
    tbody.innerHTML = '';
    
    membersData.forEach(member => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${member.id}</td>
            <td>${member.name}</td>
            <td>${member.email}</td>
            <td>${member.phone}</td>
            <td>${member.booksIssued}</td>
            <td><span class="status-badge ${member.status}">${member.status}</span></td>
            <td>
                <button class="action-btn edit" onclick="editMember(${member.id})">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="action-btn delete" onclick="deleteMember(${member.id})">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Issued Books Table
function loadIssuedBooksTable() {
    const tbody = document.getElementById('issuedTableBody');
    tbody.innerHTML = '';
    
    issuedBooksData.forEach(issue => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${issue.id}</td>
            <td>${issue.bookTitle}</td>
            <td>${issue.memberName}</td>
            <td>${formatDate(issue.issueDate)}</td>
            <td>${formatDate(issue.dueDate)}</td>
            <td><span class="status-badge ${issue.status}">${issue.status}</span></td>
            <td>
                ${issue.status !== 'returned' ? 
                    `<button class="action-btn return" onclick="returnBook(${issue.id})">
                        <i class="fas fa-check"></i> Return
                    </button>` : 
                    '<span style="color: var(--success-color);">Returned</span>'
                }
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Book Modal
function openBookModal(bookId = null) {
    const modal = document.getElementById('bookModal');
    const form = document.getElementById('bookForm');
    const title = document.getElementById('modalTitle');
    
    form.reset();
    currentEditingBook = bookId;
    
    if (bookId) {
        title.textContent = 'Edit Book';
        const book = booksData.find(b => b.id === bookId);
        if (book) {
            document.getElementById('bookTitle').value = book.title;
            document.getElementById('bookAuthor').value = book.author;
            document.getElementById('bookGenre').value = book.genre;
            document.getElementById('bookISBN').value = book.isbn;
            document.getElementById('bookTotal').value = book.total;
            document.getElementById('bookAvailable').value = book.available;
            document.getElementById('bookDescription').value = book.description;
            document.getElementById('bookCover').value = book.cover;
        }
    } else {
        title.textContent = 'Add New Book';
    }
    
    modal.classList.add('active');
}

function handleBookSubmit(e) {
    e.preventDefault();
    
    const bookData = {
        title: document.getElementById('bookTitle').value,
        author: document.getElementById('bookAuthor').value,
        genre: document.getElementById('bookGenre').value,
        isbn: document.getElementById('bookISBN').value,
        total: parseInt(document.getElementById('bookTotal').value),
        available: parseInt(document.getElementById('bookAvailable').value),
        description: document.getElementById('bookDescription').value,
        cover: document.getElementById('bookCover').value || 'https://via.placeholder.com/200x300?text=No+Cover',
        rating: 4.0,
        duration: "12 hrs"
    };
    
    if (currentEditingBook) {
        // Update existing book
        const index = booksData.findIndex(b => b.id === currentEditingBook);
        booksData[index] = { ...booksData[index], ...bookData };
    } else {
        // Add new book
        bookData.id = booksData.length > 0 ? Math.max(...booksData.map(b => b.id)) + 1 : 1;
        booksData.push(bookData);
    }
    
    loadBooksTable();
    loadSimilarBooks();
    updateAnalytics();
    closeModal('bookModal');
}

// Member Modal
function openMemberModal(memberId = null) {
    const modal = document.getElementById('memberModal');
    const form = document.getElementById('memberForm');
    const title = document.getElementById('memberModalTitle');
    
    form.reset();
    currentEditingMember = memberId;
    
    if (memberId) {
        title.textContent = 'Edit Member';
        const member = membersData.find(m => m.id === memberId);
        if (member) {
            document.getElementById('memberName').value = member.name;
            document.getElementById('memberEmail').value = member.email;
            document.getElementById('memberPhone').value = member.phone;
            document.getElementById('memberAddress').value = member.address;
            document.getElementById('memberStatus').value = member.status;
        }
    } else {
        title.textContent = 'Add New Member';
    }
    
    modal.classList.add('active');
}

function handleMemberSubmit(e) {
    e.preventDefault();
    
    const memberData = {
        name: document.getElementById('memberName').value,
        email: document.getElementById('memberEmail').value,
        phone: document.getElementById('memberPhone').value,
        address: document.getElementById('memberAddress').value,
        status: document.getElementById('memberStatus').value
    };
    
    if (currentEditingMember) {
        // Update existing member
        const index = membersData.findIndex(m => m.id === currentEditingMember);
        membersData[index] = { ...membersData[index], ...memberData };
    } else {
        // Add new member
        memberData.id = membersData.length > 0 ? Math.max(...membersData.map(m => m.id)) + 1 : 1001;
        memberData.booksIssued = 0;
        membersData.push(memberData);
    }
    
    loadMembersTable();
    updateAnalytics();
    closeModal('memberModal');
}

// Issue Book Modal
function openIssueModal() {
    const modal = document.getElementById('issueModal');
    const bookSelect = document.getElementById('issueBook');
    const memberSelect = document.getElementById('issueMember');
    
    // Populate books
    bookSelect.innerHTML = '<option value="">Choose a book...</option>';
    booksData.filter(b => b.available > 0).forEach(book => {
        const option = document.createElement('option');
        option.value = book.id;
        option.textContent = `${book.title} - ${book.author} (${book.available} available)`;
        bookSelect.appendChild(option);
    });
    
    // Populate members
    memberSelect.innerHTML = '<option value="">Choose a member...</option>';
    membersData.filter(m => m.status === 'active').forEach(member => {
        const option = document.createElement('option');
        option.value = member.id;
        option.textContent = `${member.name} (ID: ${member.id})`;
        memberSelect.appendChild(option);
    });
    
    modal.classList.add('active');
}

function handleIssueSubmit(e) {
    e.preventDefault();
    
    const bookId = parseInt(document.getElementById('issueBook').value);
    const memberId = parseInt(document.getElementById('issueMember').value);
    const issueDate = document.getElementById('issueDate').value;
    const dueDate = document.getElementById('dueDate').value;
    
    const book = booksData.find(b => b.id === bookId);
    const member = membersData.find(m => m.id === memberId);
    
    if (book.available <= 0) {
        alert('This book is not available!');
        return;
    }
    
    // Create issue record
    const issueData = {
        id: issuedBooksData.length > 0 ? Math.max(...issuedBooksData.map(i => i.id)) + 1 : 2001,
        bookId: bookId,
        bookTitle: book.title,
        memberId: memberId,
        memberName: member.name,
        issueDate: issueDate,
        dueDate: dueDate,
        status: 'issued'
    };
    
    issuedBooksData.push(issueData);
    
    // Update book availability
    book.available--;
    
    // Update member books issued
    member.booksIssued++;
    
    loadBooksTable();
    loadMembersTable();
    loadIssuedBooksTable();
    updateAnalytics();
    closeModal('issueModal');
}

// Edit and Delete Functions
function editBook(bookId) {
    openBookModal(bookId);
}

function deleteBook(bookId) {
    if (confirm('Are you sure you want to delete this book?')) {
        booksData = booksData.filter(b => b.id !== bookId);
        loadBooksTable();
        loadSimilarBooks();
        updateAnalytics();
    }
}

function editMember(memberId) {
    openMemberModal(memberId);
}

function deleteMember(memberId) {
    if (confirm('Are you sure you want to delete this member?')) {
        membersData = membersData.filter(m => m.id !== memberId);
        loadMembersTable();
        updateAnalytics();
    }
}

function returnBook(issueId) {
    if (confirm('Mark this book as returned?')) {
        const issue = issuedBooksData.find(i => i.id === issueId);
        issue.status = 'returned';
        
        // Update book availability
        const book = booksData.find(b => b.id === issue.bookId);
        book.available++;
        
        // Update member books issued
        const member = membersData.find(m => m.id === issue.memberId);
        member.booksIssued--;
        
        loadBooksTable();
        loadMembersTable();
        loadIssuedBooksTable();
        updateAnalytics();
    }
}

// Analytics
function updateAnalytics() {
    document.getElementById('totalBooks').textContent = booksData.reduce((sum, book) => sum + book.total, 0);
    document.getElementById('totalMembers').textContent = membersData.length;
    document.getElementById('booksIssued').textContent = issuedBooksData.filter(i => i.status === 'issued' || i.status === 'overdue').length;
    
    const today = new Date();
    const overdueCount = issuedBooksData.filter(i => {
        const due = new Date(i.dueDate);
        return i.status === 'issued' && due < today;
    }).length;
    document.getElementById('overdueBooks').textContent = overdueCount;
    
    // Auto-update overdue status
    issuedBooksData.forEach(issue => {
        const due = new Date(issue.dueDate);
        if (issue.status === 'issued' && due < today) {
            issue.status = 'overdue';
        }
    });
}

// Utility Functions
function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
}

// Make functions globally accessible
window.editBook = editBook;
window.deleteBook = deleteBook;
window.editMember = editMember;
window.deleteMember = deleteMember;
window.returnBook = returnBook;
window.closeModal = closeModal;