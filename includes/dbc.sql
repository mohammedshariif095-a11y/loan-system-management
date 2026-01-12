CREATE TABLE borrower (
    borrower_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    fname VARCHAR(100),
    lname VARCHAR(100),
    bith VARCHAR(100),
    phone INT, 
    email VARCHAR(100),
    address VARCHAR(100)
);

CREATE TABLE loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    borrower_id INT,
    loan_amount DECIMAL(10,2) NOT NULL,
    interest_rate DECIMAL(5,2) NOT NULL,
    loan_term_months INT NOT NULL,
    start_date DATE NOT NULL,
    status ENUM('active','paid','defaulted') DEFAULT 'active',
    node VARCHAR(255),
    FOREIGN KEY (borrower_id) REFERENCES borrower(borrower_id)
);

CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT NOT NULL,
    payment_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    FOREIGN KEY (loan_id) REFERENCES loans(loan_id)
);

CREATE TABLE reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    report_type VARCHAR(50),
    generated_by INT,
    description TEXT,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(100) NOT NULL,
    phone VARCHAR(255) NOT NULL,
    sex ENUM('male','female','other'),
    age INT NOT NULL,
    image VARCHAR(255), -- profile image path
    email VARCHAR(255),
    role ENUM('admin','staff','borrower') DEFAULT 'borrower',
    username VARCHAR(255),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SELECT 
    l.loan_id,
    CONCAT(b.fname, ' ', b.lname) AS borrower_name,
    l.loan_amount,
    l.interest_rate,
    l.loan_term_months,
    l.start_date,
    l.status
FROM loans l
JOIN borrower b ON l.borrower_id = b.borrower_id;

SELECT
    p.payment_id,
    CONCAT(b.fname, ' ', b.lname) AS borrower_name,
    p.amount,
    p.payment_date,
    p.payment_method
FROM payments p
JOIN loans l ON p.loan_id = l.loan_id
JOIN borrower b ON l.borrower_id = b.borrower_id;
