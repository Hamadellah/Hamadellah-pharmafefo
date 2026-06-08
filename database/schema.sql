-- =====================================================================
-- PharmaFEFO - Database schema
-- Pharmacy stock management applying the FEFO rule (First Expired First Out)
-- MySQL 8 / MariaDB - InnoDB - utf8mb4
-- =====================================================================

-- Create the database (drop first so the script can be re-run safely)
DROP DATABASE IF EXISTS pharmafefo;
CREATE DATABASE pharmafefo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmafefo;

-- ---------------------------------------------------------------------
-- USERS
-- Each user has one role: PREPARATEUR, PHARMACIEN or ADMIN
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,            -- stored with password_hash()
    role          ENUM('PREPARATEUR', 'PHARMACIEN', 'ADMIN') NOT NULL DEFAULT 'PREPARATEUR',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- PRODUCTS
-- A product is a reference (a medicine). It can have many stock batches.
-- ---------------------------------------------------------------------
CREATE TABLE products (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150) NOT NULL,
    reference     VARCHAR(80)  NOT NULL UNIQUE,     -- internal code / barcode
    category      VARCHAR(100) NULL,
    description   TEXT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- STOCK BATCHES (lots)
-- A batch belongs to one product and has its own expiry date and quantity.
-- The FEFO rule chooses the batch with the nearest expiry date.
-- ---------------------------------------------------------------------
CREATE TABLE stock_batches (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    product_id    INT NOT NULL,
    batch_number  VARCHAR(80) NOT NULL,
    quantity      INT NOT NULL DEFAULT 0,
    expiry_date   DATE NOT NULL,
    status        ENUM('ACTIVE', 'EXPIRED', 'RETURNED', 'EMPTY') NOT NULL DEFAULT 'ACTIVE',
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_batch_product
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_batch_expiry (expiry_date),
    INDEX idx_batch_product (product_id)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- STOCK MOVEMENTS
-- Every IN (entry) and OUT (exit) is recorded here, linked to a batch and a user.
-- ---------------------------------------------------------------------
CREATE TABLE stock_movements (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    batch_id      INT NOT NULL,
    user_id       INT NOT NULL,
    type          ENUM('IN', 'OUT') NOT NULL,
    quantity      INT NOT NULL,
    note          VARCHAR(255) NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movement_batch
        FOREIGN KEY (batch_id) REFERENCES stock_batches(id) ON DELETE CASCADE,
    CONSTRAINT fk_movement_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_movement_batch (batch_id),
    INDEX idx_movement_user (user_id)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- ALERTS
-- An alert is linked to a batch (expiry warning). Level: GREEN/ORANGE/RED/EXPIRED.
-- ---------------------------------------------------------------------
CREATE TABLE alerts (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    batch_id      INT NOT NULL,
    level         ENUM('GREEN', 'ORANGE', 'RED', 'EXPIRED') NOT NULL,
    message       VARCHAR(255) NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_alert_batch
        FOREIGN KEY (batch_id) REFERENCES stock_batches(id) ON DELETE CASCADE,
    INDEX idx_alert_batch (batch_id)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- RETURNS (supplier returns)
-- A batch can be returned to the supplier (for example when expired).
-- ---------------------------------------------------------------------
CREATE TABLE returns (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    batch_id      INT NOT NULL,
    quantity      INT NOT NULL,
    reason        VARCHAR(255) NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_return_batch
        FOREIGN KEY (batch_id) REFERENCES stock_batches(id) ON DELETE CASCADE,
    INDEX idx_return_batch (batch_id)
) ENGINE = InnoDB;

-- ---------------------------------------------------------------------
-- LOSS REPORTS
-- A loss report records destroyed / lost stock (for monthly loss statistics).
-- ---------------------------------------------------------------------
CREATE TABLE loss_reports (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    batch_id      INT NOT NULL,
    quantity      INT NOT NULL,
    reason        VARCHAR(255) NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_loss_batch
        FOREIGN KEY (batch_id) REFERENCES stock_batches(id) ON DELETE CASCADE,
    INDEX idx_loss_batch (batch_id)
) ENGINE = InnoDB;
