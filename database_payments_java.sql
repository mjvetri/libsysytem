-- Add payments table to existing library database (Java version)
USE library_db;

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaction_id VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('credit_card', 'debit_card', 'paypal', 'bank_transfer', 'cash') NOT NULL,
    description TEXT,
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_status (status)
);

-- Insert sample payment data
INSERT INTO payments (transaction_id, user_id, amount, payment_method, description, status, created_at) VALUES
('TXN_1642000000_1234', 1001, 5.00, 'credit_card', 'Overdue book fine payment', 'completed', '2026-01-15 10:30:00'),
('TXN_1642100000_5678', 1002, 2.50, 'paypal', 'Library membership renewal', 'completed', '2026-01-20 14:15:00'),
('TXN_1642200000_9012', 1001, 15.00, 'debit_card', 'Multiple book fines', 'completed', '2026-02-01 09:45:00');