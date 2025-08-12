-- init.sql
CREATE DATABASE IF NOT EXISTS my_wallet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE my_wallet;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(255) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,     -- numeric-only username
  password VARCHAR(255) NOT NULL,            -- plaintext per spec (insecure)
  balance DECIMAL(12,2) NOT NULL DEFAULT 0,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample admin account (username numeric). Change password if you want.
INSERT INTO users (fullname, username, password, balance, role)
VALUES ('Site Admin', '0001', 'AdminPass123', 0.00, 'admin')
ON DUPLICATE KEY UPDATE fullname = VALUES(fullname);
