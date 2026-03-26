-- ================================================================
-- HopeForward NGO — Full Database Setup
-- Database: ngo_db
-- Run this entire file in phpMyAdmin > SQL tab
-- ================================================================

CREATE DATABASE IF NOT EXISTS ngo_db
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ngo_db;

-- ----------------------------------------------------------------
-- Table: donations
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS donations (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100)    NOT NULL,
    email     VARCHAR(150)    NOT NULL,
    amount    DECIMAL(10,2)   NOT NULL,
    message   TEXT,
    date      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------
-- Table: volunteers
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS volunteers (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  NOT NULL,
    phone        VARCHAR(20)   NOT NULL,
    skills       TEXT          NOT NULL,
    availability VARCHAR(100)  NOT NULL,
    created_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------
-- Table: contacts
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL,
    subject    VARCHAR(200),
    message    TEXT          NOT NULL,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------
-- Table: admin_users
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(80)   NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------
-- Default admin credentials
--   Username : admin
--   Password : Admin@1234
-- ----------------------------------------------------------------
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE id=id;

-- ----------------------------------------------------------------
-- Sample donation data
-- ----------------------------------------------------------------
INSERT INTO donations (name, email, amount, message) VALUES
('Rajesh Kumar',  'rajesh@example.com',  5000.00, 'Keep up the great work!'),
('Priya Sharma',  'priya@example.com',   2500.00, 'Happy to contribute'),
('Anita Patel',   'anita@example.com',  10000.00, 'God bless you all'),
('Suresh Nair',   'suresh@example.com',  1500.00, 'Small step, big heart'),
('Meena Iyer',    'meena@example.com',   7500.00, 'For the children'),
('Vijay Reddy',   'vijay@example.com',   3000.00, 'Keep going'),
('Lakshmi Devi',  'lakshmi@example.com', 4500.00, 'Changed my life'),
('Arjun Mehta',   'arjun@example.com',   2000.00, 'Always with you'),
('Divya Nair',    'divya@example.com',   8000.00, 'Great initiative'),
('Kiran Joshi',   'kiran@example.com',   6000.00, 'Proud to donate');

-- ----------------------------------------------------------------
-- Sample volunteer data
-- ----------------------------------------------------------------
INSERT INTO volunteers (name, email, phone, skills, availability) VALUES
('Arjun Mehta',  'arjunv@example.com', '9876543210', 'Teaching, Counseling', 'Weekends'),
('Divya Reddy',  'divyav@example.com', '9123456789', 'Medical, First Aid',   'Weekdays'),
('Kiran Joshi',  'kiranj@example.com', '9988776655', 'Photography, IT',      'Flexible');
