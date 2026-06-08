-- =====================================================================
-- PharmaFEFO - Seed data (sample data for testing)
-- Run this AFTER schema.sql
--
-- All demo users have the same password: password123
-- (the hash below was generated with PHP password_hash())
-- =====================================================================
USE pharmafefo;

-- ---------------------------------------------------------------------
-- USERS (one of each role)
-- password for everyone = password123
-- ---------------------------------------------------------------------
INSERT INTO users (full_name, email, password, role) VALUES
('Admin Pharma',     'admin@pharmafefo.com',      '$2y$10$gE7BJxK9paE/GoYkKMr./Oul7bhSmgQKKvc82wHUdk6EpKDnnAyk6', 'ADMIN'),
('Sara Pharmacien',  'pharmacien@pharmafefo.com', '$2y$10$gE7BJxK9paE/GoYkKMr./Oul7bhSmgQKKvc82wHUdk6EpKDnnAyk6', 'PHARMACIEN'),
('Karim Preparateur','preparateur@pharmafefo.com','$2y$10$gE7BJxK9paE/GoYkKMr./Oul7bhSmgQKKvc82wHUdk6EpKDnnAyk6', 'PREPARATEUR');

-- ---------------------------------------------------------------------
-- PRODUCTS
-- ---------------------------------------------------------------------
INSERT INTO products (name, reference, category, description) VALUES
('Paracetamol 500mg', 'MED-001', 'Antalgique',     'Boite de 16 comprimes'),
('Amoxicilline 1g',   'MED-002', 'Antibiotique',   'Boite de 14 comprimes'),
('Ibuprofene 400mg',  'MED-003', 'Anti-inflammatoire', 'Boite de 20 comprimes'),
('Doliprane Sirop',   'MED-004', 'Antalgique',     'Flacon 100ml'),
('Vitamine C 1000mg', 'MED-005', 'Complement',     'Tube de 20 comprimes effervescents');

-- ---------------------------------------------------------------------
-- STOCK BATCHES
-- Expiry dates are chosen relative to "today" so alert colors are visible:
--   GREEN   = more than 6 months left
--   ORANGE  = less than 90 days left
--   RED     = less than 30 days left
--   EXPIRED = date already passed
-- We use DATE_ADD(CURDATE(), ...) so the demo always works whatever the date.
-- ---------------------------------------------------------------------

-- Paracetamol (product 1): 2 batches, one nearly expired (RED), one fresh (GREEN)
INSERT INTO stock_batches (product_id, batch_number, quantity, expiry_date, status) VALUES
(1, 'PAR-A', 40, DATE_ADD(CURDATE(), INTERVAL 15 DAY),  'ACTIVE'),  -- RED   (FEFO picks this first)
(1, 'PAR-B', 120, DATE_ADD(CURDATE(), INTERVAL 300 DAY), 'ACTIVE'); -- GREEN

-- Amoxicilline (product 2): ORANGE batch
INSERT INTO stock_batches (product_id, batch_number, quantity, expiry_date, status) VALUES
(2, 'AMO-A', 30, DATE_ADD(CURDATE(), INTERVAL 60 DAY), 'ACTIVE');   -- ORANGE

-- Ibuprofene (product 3): one EXPIRED batch and one GREEN batch
INSERT INTO stock_batches (product_id, batch_number, quantity, expiry_date, status) VALUES
(3, 'IBU-A', 25, DATE_SUB(CURDATE(), INTERVAL 20 DAY), 'EXPIRED'),  -- EXPIRED
(3, 'IBU-B', 80, DATE_ADD(CURDATE(), INTERVAL 400 DAY), 'ACTIVE');  -- GREEN

-- Doliprane Sirop (product 4): RED batch
INSERT INTO stock_batches (product_id, batch_number, quantity, expiry_date, status) VALUES
(4, 'DOL-A', 18, DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'ACTIVE');   -- RED

-- Vitamine C (product 5): GREEN batch
INSERT INTO stock_batches (product_id, batch_number, quantity, expiry_date, status) VALUES
(5, 'VIT-A', 200, DATE_ADD(CURDATE(), INTERVAL 500 DAY), 'ACTIVE'); -- GREEN

-- ---------------------------------------------------------------------
-- STOCK MOVEMENTS (a few IN movements recorded by the preparateur, user id 3)
-- ---------------------------------------------------------------------
INSERT INTO stock_movements (batch_id, user_id, type, quantity, note) VALUES
(1, 3, 'IN', 40,  'Reception initiale lot PAR-A'),
(2, 3, 'IN', 120, 'Reception initiale lot PAR-B'),
(3, 3, 'IN', 30,  'Reception initiale lot AMO-A');

-- ---------------------------------------------------------------------
-- ALERTS (sample alert rows linked to batches)
-- ---------------------------------------------------------------------
INSERT INTO alerts (batch_id, level, message) VALUES
(1, 'RED',     'Lot PAR-A expire dans moins de 30 jours'),
(3, 'ORANGE',  'Lot AMO-A expire dans moins de 90 jours'),
(4, 'EXPIRED', 'Lot IBU-A est expire');

-- ---------------------------------------------------------------------
-- RETURNS (one supplier return example)
-- ---------------------------------------------------------------------
INSERT INTO returns (batch_id, quantity, reason) VALUES
(4, 25, 'Produit expire - retour fournisseur');

-- ---------------------------------------------------------------------
-- LOSS REPORTS (one loss example for monthly statistics)
-- ---------------------------------------------------------------------
INSERT INTO loss_reports (batch_id, quantity, reason) VALUES
(4, 25, 'Destruction lot expire IBU-A');
