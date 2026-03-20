-- SPFMC Database Schema
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS spfmc_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spfmc_db;

CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  client_id     VARCHAR(10) UNIQUE,
  first_name    VARCHAR(100) NOT NULL,
  last_name     VARCHAR(100) NOT NULL,
  mobile        VARCHAR(15) NOT NULL UNIQUE,
  email         VARCHAR(150) NOT NULL UNIQUE,
  pan           VARCHAR(10) NOT NULL,
  city          VARCHAR(100),
  state         VARCHAR(100),
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('client','admin') DEFAULT 'client',
  kyc_status    ENUM('pending','verified','rejected') DEFAULT 'pending',
  status        ENUM('active','inactive','suspended') DEFAULT 'inactive',
  referral_code VARCHAR(10) UNIQUE,
  referred_by   INT,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE kyc_documents (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  doc_type      ENUM('aadhaar_front','aadhaar_back','pan','selfie','bank_proof'),
  file_path     VARCHAR(500),
  status        ENUM('pending','approved','rejected') DEFAULT 'pending',
  verified_by   INT,
  notes         TEXT,
  uploaded_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE investments (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  plan_type     ENUM('standard','premium') NOT NULL,
  amount        DECIMAL(15,2) NOT NULL,
  rate          DECIMAL(5,2) NOT NULL,
  tenure_months INT NOT NULL,
  monthly_return DECIMAL(15,2) NOT NULL,
  start_date    DATE,
  end_date      DATE,
  status        ENUM('pending','active','matured','closed') DEFAULT 'pending',
  agreement_path VARCHAR(500),
  payment_ref   VARCHAR(100),
  payment_proof VARCHAR(500),
  notes         TEXT,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE payouts (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  investment_id INT NOT NULL,
  user_id       INT NOT NULL,
  amount        DECIMAL(15,2) NOT NULL,
  due_date      DATE NOT NULL,
  paid_date     DATE,
  status        ENUM('upcoming','paid','overdue') DEFAULT 'upcoming',
  txn_reference VARCHAR(100),
  bank_account  VARCHAR(50),
  notes         TEXT,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (investment_id) REFERENCES investments(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE agreements (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  investment_id INT NOT NULL,
  user_id       INT NOT NULL,
  pdf_path      VARCHAR(500),
  signed_by     VARCHAR(200),
  signed_at     DATETIME,
  version       INT DEFAULT 1,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (investment_id) REFERENCES investments(id)
);

CREATE TABLE notifications (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  type          ENUM('sms','whatsapp','email'),
  message       TEXT,
  status        ENUM('sent','failed','pending') DEFAULT 'pending',
  sent_at       DATETIME,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE referrals (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  referrer_id   INT NOT NULL,
  referred_id   INT NOT NULL,
  status        ENUM('pending','rewarded') DEFAULT 'pending',
  reward_amount DECIMAL(10,2) DEFAULT 0,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enquiries (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(200),
  email         VARCHAR(200),
  mobile        VARCHAR(20),
  subject       VARCHAR(200),
  message       TEXT,
  status        ENUM('new','read','replied') DEFAULT 'new',
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE audit_log (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT,
  action        VARCHAR(200),
  description   TEXT,
  ip_address    VARCHAR(45),
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Default admin user (change password immediately after setup)
INSERT INTO users (client_id,first_name,last_name,mobile,email,pan,password_hash,role,kyc_status,status)
VALUES ('ADMIN001','Admin','SPFMC','9999999999','admin@spfmc.in','AAAAA0000A',
  '$2y$12$placeholder_change_this_immediately','admin','verified','active');
