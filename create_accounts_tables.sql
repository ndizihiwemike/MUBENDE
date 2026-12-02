-- Create accountants table
CREATE TABLE tbl_accountants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    designation VARCHAR(100),
    department VARCHAR(100) DEFAULT 'Accounts',
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Create transactions table (for all financial transactions)
CREATE TABLE tbl_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaction_type ENUM('income', 'expense') NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    amount DECIMAL(10, 2) NOT NULL,
    reference_number VARCHAR(100) UNIQUE,
    transaction_date DATE NOT NULL,
    payment_method VARCHAR(50),
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
    created_by INT,
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INT,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create income categories table
CREATE TABLE tbl_income_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Create expense categories table
CREATE TABLE tbl_expense_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    budget_limit DECIMAL(10, 2),
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Create budget table
CREATE TABLE tbl_budgets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    fiscal_year INT NOT NULL,
    budgeted_amount DECIMAL(10, 2) NOT NULL,
    spent_amount DECIMAL(10, 2) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_by INT,
    created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_budget (category_id, fiscal_year)
);

-- Create financial reports table
CREATE TABLE tbl_financial_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_name VARCHAR(100) NOT NULL,
    report_type ENUM('income_statement', 'expense_report', 'cash_flow', 'budget_analysis') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_income DECIMAL(10, 2),
    total_expenses DECIMAL(10, 2),
    net_balance DECIMAL(10, 2),
    generated_by INT,
    generated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default income categories
INSERT INTO tbl_income_categories (category_name, description) VALUES
('Tuition Fees', 'Student tuition payments'),
('Donations', 'Donations from donors'),
('Grants', 'Government grants and educational grants'),
('Other Income', 'Other sources of income');

-- Insert default expense categories
INSERT INTO tbl_expense_categories (category_name, description, budget_limit) VALUES
('Salaries', 'Staff salaries and wages', NULL),
('Utilities', 'Electricity, water, and other utilities', 50000),
('Maintenance', 'Building and equipment maintenance', 30000),
('Supplies', 'Office and teaching supplies', 25000),
('Transportation', 'Vehicle and transport costs', 20000),
('Professional Development', 'Staff training and development', 15000),
('Other Expenses', 'Miscellaneous expenses', NULL);
