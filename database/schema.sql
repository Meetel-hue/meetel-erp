-- Meetel ERP — Phase 1 (CRM + Sales)
-- MySQL 8.0+



-- ---------------------------------------------------------------
-- Roles & Users
-- ---------------------------------------------------------------

CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,      -- super_admin, admin, sales_manager, sales_executive, crm_manager, crm_executive
    description VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    module VARCHAR(50) NOT NULL,           -- customers, sales, crm, orders, reports, users
    can_view TINYINT(1) NOT NULL DEFAULT 0,
    can_create TINYINT(1) NOT NULL DEFAULT 0,
    can_edit TINYINT(1) NOT NULL DEFAULT 0,
    can_delete TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    UNIQUE KEY uniq_role_module (role_id, module)
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Customers
-- ---------------------------------------------------------------

CREATE TABLE customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_code VARCHAR(30) DEFAULT NULL UNIQUE,   -- external/import code, e.g. CUST-00001
    customer_type ENUM('corporate','retail') NOT NULL DEFAULT 'retail',
    company_name VARCHAR(150) DEFAULT NULL,
    outlet_name VARCHAR(150) DEFAULT NULL,
    customer_name VARCHAR(150) NOT NULL,
    owner_name VARCHAR(150) DEFAULT NULL,
    gst VARCHAR(20) DEFAULT NULL,
    pan VARCHAR(15) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    mobile VARCHAR(20) DEFAULT NULL,
    alternate_mobile VARCHAR(20) DEFAULT NULL,
    whatsapp VARCHAR(20) DEFAULT NULL,
    email VARCHAR(120) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    area VARCHAR(100) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    district VARCHAR(100) DEFAULT NULL,
    state VARCHAR(100) DEFAULT NULL,
    pincode VARCHAR(10) DEFAULT NULL,
    territory VARCHAR(100) DEFAULT NULL,    -- sales territory; default for new assignments
    latitude DECIMAL(10,7) DEFAULT NULL,
    longitude DECIMAL(10,7) DEFAULT NULL,
    business_category VARCHAR(100) DEFAULT NULL,
    source VARCHAR(100) DEFAULT NULL,       -- referral, website, cold call, exhibition, etc.
    status ENUM('assigned','unassigned','pending','visited','follow_up','ordered',
                'difficult_client','dormant','not_ordering','na')
           NOT NULL DEFAULT 'unassigned',
    flag ENUM('gold','green','blue','red') NOT NULL DEFAULT 'green',
    last_order_date DATE DEFAULT NULL,
    last_order_amount DECIMAL(12,2) DEFAULT NULL,
    avg_order_cycle_days INT UNSIGNED DEFAULT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_customers_status (status),
    INDEX idx_customers_flag (flag),
    INDEX idx_customers_city (city),
    INDEX idx_customers_code (customer_code)
) ENGINE=InnoDB;

-- Append-only assignment history. The latest row per customer (is_current = 1)
-- is the "current" assignment; every prior row is kept forever for audit/
-- performance-tracking purposes. Never UPDATE or DELETE a row here except to
-- flip is_current to 0 when superseded.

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

CREATE TABLE customer_status (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    old_status VARCHAR(30) DEFAULT NULL,
    new_status VARCHAR(30) NOT NULL,
    old_flag VARCHAR(10) DEFAULT NULL,
    new_flag VARCHAR(10) DEFAULT NULL,
    remarks VARCHAR(255) DEFAULT NULL,
    changed_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Doubles as the customer timeline: every module (assignment, call, visit,
-- follow-up, order, payment, complaint, status change) appends one row here.
-- Rows are never edited or deleted, so ORDER BY created_at DESC is the full
-- chronological history for a customer's profile page.
CREATE TABLE customer_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    event_type VARCHAR(40) NOT NULL,       -- created, assigned_sales, assigned_crm, visit, call, followup, order, payment, complaint, document, status_change
    description VARCHAR(500) NOT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_history_customer (customer_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Follow-ups (CRM)
-- ---------------------------------------------------------------

CREATE TABLE followups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    assigned_to INT UNSIGNED DEFAULT NULL,  -- crm executive
    followup_date DATE NOT NULL,
    status ENUM('pending','done','missed','rescheduled') NOT NULL DEFAULT 'pending',
    channel ENUM('call','whatsapp','email','visit') NOT NULL DEFAULT 'call',
    remarks VARCHAR(500) DEFAULT NULL,
    reminder_sent TINYINT(1) NOT NULL DEFAULT 0,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_followups_date (followup_date),
    INDEX idx_followups_status (status)
) ENGINE=InnoDB;

CREATE TABLE followup_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    followup_id INT UNSIGNED NOT NULL,
    customer_id INT UNSIGNED NOT NULL,
    action VARCHAR(30) NOT NULL,           -- created, completed, missed, rescheduled
    remarks VARCHAR(500) DEFAULT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (followup_id) REFERENCES followups(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- One row per phone call. Never overwritten — a re-call creates a new row.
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

-- ---------------------------------------------------------------
-- Sales visits & GPS
-- ---------------------------------------------------------------

CREATE TABLE sales_visits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    sales_executive_id INT UNSIGNED NOT NULL,
    visit_date DATE NOT NULL,
    checkin_time DATETIME DEFAULT NULL,
    checkin_lat DECIMAL(10,7) DEFAULT NULL,
    checkin_lng DECIMAL(10,7) DEFAULT NULL,
    checkout_time DATETIME DEFAULT NULL,
    checkout_lat DECIMAL(10,7) DEFAULT NULL,
    checkout_lng DECIMAL(10,7) DEFAULT NULL,
    distance_km DECIMAL(8,2) DEFAULT NULL,
    customer_photo VARCHAR(255) DEFAULT NULL,
    shop_photo VARCHAR(255) DEFAULT NULL,
    business_card VARCHAR(255) DEFAULT NULL,
    document_upload VARCHAR(255) DEFAULT NULL,
    voice_note VARCHAR(255) DEFAULT NULL,
    meeting_notes TEXT DEFAULT NULL,
    visit_status ENUM('pending','visited','follow_up','na','ordered','difficult_client','dormant')
                 NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (sales_executive_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_visits_date (visit_date),
    INDEX idx_visits_exec (sales_executive_id)
) ENGINE=InnoDB;

CREATE TABLE gps_tracking (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    visit_id INT UNSIGNED DEFAULT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (visit_id) REFERENCES sales_visits(id) ON DELETE SET NULL,
    INDEX idx_gps_user (user_id),
    INDEX idx_gps_time (recorded_at)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Orders
-- ---------------------------------------------------------------

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_no VARCHAR(30) NOT NULL UNIQUE,
    customer_id INT UNSIGNED NOT NULL,
    order_date DATE NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    status ENUM('new','confirmed','cancelled') NOT NULL DEFAULT 'new',
    remarks VARCHAR(255) DEFAULT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_orders_date (order_date),
    INDEX idx_orders_customer (customer_id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL DEFAULT 1,
    rate DECIMAL(12,2) NOT NULL DEFAULT 0,
    amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Payments, Complaints, Documents
-- ---------------------------------------------------------------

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

-- ---------------------------------------------------------------
-- Excel/CSV customer import
-- ---------------------------------------------------------------

CREATE TABLE import_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    total_rows INT UNSIGNED NOT NULL DEFAULT 0,
    imported_count INT UNSIGNED NOT NULL DEFAULT 0,
    updated_count INT UNSIGNED NOT NULL DEFAULT 0,
    skipped_count INT UNSIGNED NOT NULL DEFAULT 0,
    failed_count INT UNSIGNED NOT NULL DEFAULT 0,
    failed_rows JSON DEFAULT NULL,          -- [{row: 12, reason: "Invalid mobile"}, ...]
    imported_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (imported_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Notifications / Logs
-- ---------------------------------------------------------------

CREATE TABLE notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    message VARCHAR(500) DEFAULT NULL,
    type VARCHAR(30) NOT NULL DEFAULT 'info', -- followup, order, assignment, system
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_notifications_user (user_id, is_read)
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    module VARCHAR(50) DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    description VARCHAR(500) DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    table_name VARCHAR(60) NOT NULL,
    record_id INT UNSIGNED NOT NULL,
    action VARCHAR(20) NOT NULL,           -- insert, update, delete
    old_data JSON DEFAULT NULL,
    new_data JSON DEFAULT NULL,
    changed_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
