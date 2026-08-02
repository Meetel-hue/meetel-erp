-- Migration 002 — CRM Existing Customer Management
-- Safe to run against a database created from the original (Phase 1) schema.sql.
-- Run this BEFORE re-running any updated seed.sql.
--
-- What this does:
--   1. Adds new columns to `customers` (customer_code, outlet_name, owner_name,
--      alternate_mobile, area, district, territory, last_order_amount).
--   2. Creates sales_assignment / crm_assignment (append-only history) and
--      migrates every row currently in `customer_assignment` into them.
--   3. Creates call_history, payments, complaints, documents, import_logs.
--   4. Leaves the old `customer_assignment` table in place (renamed) rather
--      than dropping it, so nothing is destroyed — drop it yourself once
--      you've verified the migrated data with the SELECT checks below.

USE meetel_erp;

-- 1. New columns on customers -------------------------------------------------

ALTER TABLE customers
    ADD COLUMN customer_code VARCHAR(30) DEFAULT NULL UNIQUE AFTER id,
    ADD COLUMN outlet_name VARCHAR(150) DEFAULT NULL AFTER company_name,
    ADD COLUMN owner_name VARCHAR(150) DEFAULT NULL AFTER customer_name,
    ADD COLUMN alternate_mobile VARCHAR(20) DEFAULT NULL AFTER mobile,
    ADD COLUMN area VARCHAR(100) DEFAULT NULL AFTER address,
    ADD COLUMN district VARCHAR(100) DEFAULT NULL AFTER city,
    ADD COLUMN territory VARCHAR(100) DEFAULT NULL AFTER pincode,
    ADD COLUMN last_order_amount DECIMAL(12,2) DEFAULT NULL AFTER last_order_date,
    ADD INDEX idx_customers_code (customer_code);

-- 2. Assignment history tables -------------------------------------------------

CREATE TABLE sales_assignment (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    primary_executive_id INT UNSIGNED DEFAULT NULL,
    secondary_executive_id INT UNSIGNED DEFAULT NULL,
    support_executive_id INT UNSIGNED DEFAULT NULL,
    assigned_by INT UNSIGNED DEFAULT NULL,
    reason VARCHAR(255) DEFAULT NULL,
    is_current TINYINT(1) NOT NULL DEFAULT 1,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (primary_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (secondary_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (support_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_sales_assignment_customer (customer_id),
    INDEX idx_sales_assignment_current (customer_id, is_current)
) ENGINE=InnoDB;

CREATE TABLE crm_assignment (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    primary_executive_id INT UNSIGNED DEFAULT NULL,
    secondary_executive_id INT UNSIGNED DEFAULT NULL,
    backup_executive_id INT UNSIGNED DEFAULT NULL,
    assigned_by INT UNSIGNED DEFAULT NULL,
    reason VARCHAR(255) DEFAULT NULL,
    is_current TINYINT(1) NOT NULL DEFAULT 1,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (primary_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (secondary_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (backup_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_crm_assignment_customer (customer_id),
    INDEX idx_crm_assignment_current (customer_id, is_current)
) ENGINE=InnoDB;

-- Migrate every existing active/inactive customer_assignment row into the two
-- new history tables. Each old row becomes one sales_assignment row (using its
-- sales_executive_id as primary) and one crm_assignment row (crm_executive_id
-- as primary); is_current mirrors the old is_active flag.
INSERT INTO sales_assignment (customer_id, primary_executive_id, assigned_by, is_current, assigned_at)
SELECT customer_id, sales_executive_id, assigned_by, is_active, assigned_at
FROM customer_assignment
WHERE sales_executive_id IS NOT NULL;

INSERT INTO crm_assignment (customer_id, primary_executive_id, assigned_by, is_current, assigned_at)
SELECT customer_id, crm_executive_id, assigned_by, is_active, assigned_at
FROM customer_assignment
WHERE crm_executive_id IS NOT NULL;

RENAME TABLE customer_assignment TO customer_assignment_deprecated;
-- Verify migrated counts match, then run:  DROP TABLE customer_assignment_deprecated;
--   SELECT (SELECT COUNT(*) FROM customer_assignment_deprecated) AS old_rows,
--          (SELECT COUNT(*) FROM sales_assignment) AS sales_rows,
--          (SELECT COUNT(*) FROM crm_assignment) AS crm_rows;

-- 3. Call history, payments, complaints, documents, import log ----------------

CREATE TABLE call_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    crm_executive_id INT UNSIGNED DEFAULT NULL,
    call_date DATE NOT NULL,
    call_time TIME DEFAULT NULL,
    duration_seconds INT UNSIGNED DEFAULT NULL,
    call_status ENUM('answered','busy','no_answer','switched_off','wrong_number',
                      'interested','will_order','need_followup','not_interested','competitor')
                NOT NULL DEFAULT 'answered',
    remarks VARCHAR(500) DEFAULT NULL,
    next_action VARCHAR(255) DEFAULT NULL,
    next_followup_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (crm_executive_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_call_history_customer (customer_id),
    INDEX idx_call_history_date (call_date)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED DEFAULT NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_date DATE NOT NULL,
    method ENUM('cash','cheque','upi','bank_transfer','card','other') NOT NULL DEFAULT 'cash',
    reference_no VARCHAR(60) DEFAULT NULL,
    remarks VARCHAR(255) DEFAULT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_payments_customer (customer_id)
) ENGINE=InnoDB;

CREATE TABLE complaints (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    subject VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    priority ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
    status ENUM('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
    raised_by INT UNSIGNED DEFAULT NULL,
    assigned_to INT UNSIGNED DEFAULT NULL,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (raised_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_complaints_customer (customer_id),
    INDEX idx_complaints_status (status)
) ENGINE=InnoDB;

CREATE TABLE documents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(30) DEFAULT NULL,
    uploaded_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_documents_customer (customer_id)
) ENGINE=InnoDB;

CREATE TABLE import_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    total_rows INT UNSIGNED NOT NULL DEFAULT 0,
    imported_count INT UNSIGNED NOT NULL DEFAULT 0,
    updated_count INT UNSIGNED NOT NULL DEFAULT 0,
    skipped_count INT UNSIGNED NOT NULL DEFAULT 0,
    failed_count INT UNSIGNED NOT NULL DEFAULT 0,
    failed_rows JSON DEFAULT NULL,
    imported_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (imported_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
