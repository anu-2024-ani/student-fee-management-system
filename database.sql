CREATE DATABASE IF NOT EXISTS student_fee_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_fee_management;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  roll_no VARCHAR(40) NOT NULL UNIQUE,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  course VARCHAR(100) NOT NULL,
  total_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
  balance DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  address TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_student_name(name),
  INDEX idx_student_course(course)
) ENGINE=InnoDB;

CREATE TABLE fee_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fee_name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  default_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE installments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  installment_name VARCHAR(120) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  paid_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  due_date DATE NOT NULL,
  status ENUM('Pending','Partially Paid','Paid','Overdue') NOT NULL DEFAULT 'Pending',
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_installment_student FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,
  INDEX idx_installment_due(due_date),
  INDEX idx_installment_student(student_id)
) ENGINE=InnoDB;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  installment_id INT NULL,
  receipt_no VARCHAR(60) NOT NULL UNIQUE,
  amount DECIMAL(12,2) NOT NULL,
  payment_date DATE NOT NULL,
  payment_mode ENUM('Cash','UPI','Bank Transfer','Card','Cheque','Razorpay') NOT NULL DEFAULT 'Cash',
  reference_no VARCHAR(120) NULL,
  gateway_payment_id VARCHAR(100) NULL UNIQUE,
  notes TEXT NULL,
  received_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payment_student FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE RESTRICT,
  CONSTRAINT fk_payment_installment FOREIGN KEY(installment_id) REFERENCES installments(id) ON DELETE SET NULL,
  CONSTRAINT fk_payment_admin FOREIGN KEY(received_by) REFERENCES admins(id) ON DELETE SET NULL,
  INDEX idx_payment_date(payment_date)
) ENGINE=InnoDB;


CREATE TABLE gateway_orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  installment_id INT NOT NULL,
  razorpay_order_id VARCHAR(100) NOT NULL UNIQUE,
  amount_paise INT NOT NULL,
  status ENUM('Created','Paid','Failed') NOT NULL DEFAULT 'Created',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_gateway_installment FOREIGN KEY(installment_id) REFERENCES installments(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO fee_types(fee_name,description,default_amount) VALUES
('Tuition Fee','Regular academic tuition fee',45000),
('Examination Fee','Semester examination charges',2500),
('Library Fee','Library and learning resources',1000),
('Laboratory Fee','Practical and laboratory usage',3000);
