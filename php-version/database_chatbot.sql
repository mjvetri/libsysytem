-- Chatbot Database Schema
-- Add this to your library database

CREATE TABLE IF NOT EXISTS `chatbot_conversations` (
    `id` INT PRIMARY KEY AUTO_INCREMENT,
    `session_id` VARCHAR(100) NOT NULL,
    `user_message` TEXT NOT NULL,
    `bot_response` TEXT NOT NULL,
    `intent` VARCHAR(50),
    `user_ip` VARCHAR(45),
    `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_session` (`session_id`),
    INDEX `idx_intent` (`intent`),
    INDEX `idx_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample chatbot training data (optional)
-- This helps the chatbot learn from common queries
