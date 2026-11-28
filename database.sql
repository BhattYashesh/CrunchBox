-- CrunchBox Customer Loyalty Rewards System
-- Create the database and import this file using phpMyAdmin.
CREATE DATABASE IF NOT EXISTS student CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS code_attempts;
DROP TABLE IF EXISTS redemptions;
DROP TABLE IF EXISTS point_transactions;
DROP TABLE IF EXISTS claims;
DROP TABLE IF EXISTS product_codes;
DROP TABLE IF EXISTS rewards;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
 status ENUM('active','blocked') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(160) NOT NULL,
 category VARCHAR(100) DEFAULT 'Snacks',
 points_per_code INT UNSIGNED NOT NULL DEFAULT 10,
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE product_codes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 product_id INT UNSIGNED NOT NULL,
 code VARCHAR(32) NOT NULL UNIQUE,
 status ENUM('available','reserved','redeemed') NOT NULL DEFAULT 'available',
 claim_id BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(status),
 CONSTRAINT fk_codes_product FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE claims (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 product_id INT UNSIGNED NOT NULL,
 code_id BIGINT UNSIGNED NOT NULL,
 invoice_number VARCHAR(120) NOT NULL UNIQUE,
 bill_path VARCHAR(255) NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 points_awarded INT UNSIGNED NOT NULL DEFAULT 0,
 admin_note TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 reviewed_at DATETIME NULL,
 INDEX(user_id,status),
 CONSTRAINT fk_claim_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_claim_product FOREIGN KEY(product_id) REFERENCES products(id),
 CONSTRAINT fk_claim_code FOREIGN KEY(code_id) REFERENCES product_codes(id)
) ENGINE=InnoDB;

ALTER TABLE product_codes ADD CONSTRAINT fk_code_claim FOREIGN KEY(claim_id) REFERENCES claims(id) ON DELETE SET NULL;

CREATE TABLE point_transactions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 points INT NOT NULL,
 description VARCHAR(255) NOT NULL,
 reference_type ENUM('claim','redemption','adjustment') NOT NULL,
 reference_id BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id,created_at),
 CONSTRAINT fk_points_user FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE rewards (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(160) NOT NULL,
 description TEXT NULL,
 category VARCHAR(80) NOT NULL DEFAULT 'Coupon',
 points_required INT UNSIGNED NOT NULL,
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE redemptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 reward_id INT UNSIGNED NOT NULL,
 points_used INT UNSIGNED NOT NULL,
 redemption_code VARCHAR(32) NOT NULL UNIQUE,
 status ENUM('active','used','cancelled') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_redemption_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_redemption_reward FOREIGN KEY(reward_id) REFERENCES rewards(id)
) ENGINE=InnoDB;

CREATE TABLE code_attempts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 code VARCHAR(32) NOT NULL,
 success TINYINT(1) NOT NULL DEFAULT 0,
 attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id,attempted_at),
 CONSTRAINT fk_attempt_user FOREIGN KEY(user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT INTO products(name,category,points_per_code) VALUES
('CrunchBox Classic Butter Biscuits','Biscuits',10),
('CrunchBox Choco Chip Cookies','Biscuits',15),
('CrunchBox Masala Munch','Snacks',10),
('CrunchBox Salted Crisps','Snacks',10);

INSERT INTO rewards(title,description,category,points_required) VALUES
('₹20 Off Next Purchase','Get ₹20 off your next CrunchBox purchase.','Coupon',100),
('Free CrunchBox Snack Pack','Redeem points for one selected snack pack.','Free Product',250),
('₹50 Off Shopping','Enjoy ₹50 off an eligible purchase.','Coupon',400),
('CrunchBox Treat Box','A curated box of CrunchBox favourites.','Gift Box',800);
