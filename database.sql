CREATE DATABASE IF NOT EXISTS expense_tracker;
USE expense_tracker;

-- Table for tracking income and expenses
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('Income', 'Expense') NOT NULL,
    date DATE NOT NULL,
    description VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL
);

-- Table for storing budget and email settings
CREATE TABLE settings (
    id INT PRIMARY KEY,
    monthly_budget DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    email VARCHAR(100) NOT NULL DEFAULT ''
);

-- Insert default settings
INSERT INTO settings (id, monthly_budget, email) VALUES (1, 1000.00, 'your_email@example.com');