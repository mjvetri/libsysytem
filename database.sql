-- Library Management System Database Schema

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Books table
CREATE TABLE IF NOT EXISTS books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    genre VARCHAR(100),
    isbn VARCHAR(20) UNIQUE,
    total INT NOT NULL DEFAULT 1,
    available INT NOT NULL DEFAULT 1,
    description TEXT,
    cover VARCHAR(500),
    rating DECIMAL(3,1) DEFAULT 0.0,
    duration VARCHAR(50),
    narrator VARCHAR(255)
);

-- Members table
CREATE TABLE IF NOT EXISTS members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    books_issued INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Issued books table
CREATE TABLE IF NOT EXISTS issued_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    book_id INT,
    book_title VARCHAR(255),
    member_id INT,
    member_name VARCHAR(255),
    issue_date DATE,
    due_date DATE,
    status ENUM('issued', 'returned', 'overdue') DEFAULT 'issued',
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (member_id) REFERENCES members(id)
);

-- Insert sample data
INSERT INTO books (title, author, genre, isbn, total, available, description, cover, rating, duration, narrator) VALUES
('Origin', 'Dan Brown', 'Mystery Thriller', '9780385514231', 5, 3, 'Origin is a 2017 mystery thriller novel by American author Dan Brown and the fifth installment in his Robert Langdon series, following Angels & Demons, The Da Vinci Code, The Lost Symbol, and Inferno. The book was released on October 3, 2017 by Doubleday.', 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1494442469i/32283133.jpg', 4.5, '18 hrs 10 mins', 'Paul Michael'),
('The Other Woman', 'Daniel Silva', 'Spy Thriller', '9780062834836', 4, 2, 'A spy thriller featuring Gabriel Allon...', 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1509220952i/35297458.jpg', 4.3, '14 hrs 30 mins', 'George Guidall'),
('The Outsider', 'Stephen King', 'Horror Fiction', '9781501180989', 6, 4, 'A horrifying story about a supernatural entity...', 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1516127283i/36124936.jpg', 4.2, '21 hrs 45 mins', 'Will Patton'),
('Betrayal', 'Tim Tigner', 'Action Thriller', '9781503951907', 3, 1, 'An action-packed thriller with unexpected twists...', 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1423704713i/24611796.jpg', 4.1, '12 hrs 20 mins', 'Jay Snyder'),
('Demon Crown', 'James Rollins', 'Adventure Fiction', '9780062381347', 4, 3, 'A thrilling adventure from bestselling author...', 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1501077746i/34017309.jpg', 4.4, '16 hrs 15 mins', 'Christian Baskous'),
('Museum of Mysteries', 'Steve Berry', 'Historical Thriller', '9781250140265', 5, 5, 'A historical thriller with archaeological mysteries...', 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1519239102i/37534149.jpg', 4.0, '15 hrs 40 mins', 'Scott Brick');

INSERT INTO members (name, email, phone, address, books_issued, status) VALUES
('John Anderson', 'john.anderson@email.com', '+1-555-0101', '123 Main St, City', 2, 'active'),
('Sarah Williams', 'sarah.williams@email.com', '+1-555-0102', '456 Oak Ave, City', 1, 'active'),
('Michael Brown', 'michael.brown@email.com', '+1-555-0103', '789 Pine Rd, City', 0, 'inactive');

INSERT INTO issued_books (book_id, book_title, member_id, member_name, issue_date, due_date, status) VALUES
(1, 'Origin', 1001, 'John Anderson', '2026-01-15', '2026-02-14', 'issued'),
(2, 'The Other Woman', 1001, 'John Anderson', '2026-01-20', '2026-02-19', 'issued'),
(4, 'Betrayal', 1002, 'Sarah Williams', '2026-01-10', '2026-01-25', 'overdue');