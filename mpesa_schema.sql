-- M-Pesa Integration Database Schema
-- Run this SQL to add payment tables to your mku_system database

-- Payments table to store M-Pesa transactions
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    transaction_id VARCHAR(50) UNIQUE,
    merchant_request_id VARCHAR(50),
    checkout_request_id VARCHAR(50),
    result_code INT,
    result_desc TEXT,
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Add payment columns to students table if not exists
ALTER TABLE students
ADD COLUMN IF NOT EXISTS phone_number VARCHAR(15),
ADD COLUMN IF NOT EXISTS fee_amount DECIMAL(10,2) DEFAULT 50000.00;

-- Update existing students with default fee amount
UPDATE students SET fee_amount = 50000.00 WHERE fee_amount IS NULL;