

-- ---------------------------------------------------------------
-- Roles
-- ---------------------------------------------------------------
INSERT INTO roles (id, name, description) VALUES
(1, 'super_admin',     'Full system access'),
(2, 'admin',           'Administrative access'),
(3, 'sales_manager',   'Manages sales executives and territories'),
(4, 'sales_executive', 'Field sales, visits, GPS check-in/out'),
(5, 'crm_manager',     'Manages CRM executives and follow-up strategy'),
(6, 'crm_executive',   'Calls, follow-ups, reminders');

-- ---------------------------------------------------------------
-- Permissions (module-level CRUD flags per role)
-- ---------------------------------------------------------------
INSERT INTO permissions (role_id, module, can_view, can_create, can_edit, can_delete) VALUES
(1, 'customers', 1, 1, 1, 1), (1, 'sales', 1, 1, 1, 1), (1, 'crm', 1, 1, 1, 1), (1, 'orders', 1, 1, 1, 1), (1, 'reports', 1, 1, 1, 1), (1, 'users', 1, 1, 1, 1),
(2, 'customers', 1, 1, 1, 1), (2, 'sales', 1, 1, 1, 1), (2, 'crm', 1, 1, 1, 1), (2, 'orders', 1, 1, 1, 1), (2, 'reports', 1, 1, 1, 1), (2, 'users', 1, 1, 1, 0),
(3, 'customers', 1, 1, 1, 0), (3, 'sales', 1, 1, 1, 0), (3, 'crm', 1, 0, 0, 0), (3, 'orders', 1, 0, 0, 0), (3, 'reports', 1, 0, 0, 0), (3, 'users', 0, 0, 0, 0),
(4, 'customers', 1, 0, 0, 0), (4, 'sales', 1, 1, 1, 0), (4, 'crm', 0, 0, 0, 0), (4, 'orders', 1, 1, 0, 0), (4, 'reports', 1, 0, 0, 0), (4, 'users', 0, 0, 0, 0),
(5, 'customers', 1, 1, 1, 0), (5, 'sales', 1, 0, 0, 0), (5, 'crm', 1, 1, 1, 0), (5, 'orders', 1, 0, 0, 0), (5, 'reports', 1, 0, 0, 0), (5, 'users', 0, 0, 0, 0),
(6, 'customers', 1, 0, 0, 0), (6, 'sales', 0, 0, 0, 0), (6, 'crm', 1, 1, 1, 0), (6, 'orders', 1, 1, 0, 0), (6, 'reports', 1, 0, 0, 0), (6, 'users', 0, 0, 0, 0);

-- ---------------------------------------------------------------
-- Users
-- Default password for every seeded user: "password"
-- Hash below is PHP's own manual example for password_hash('password', PASSWORD_DEFAULT)
-- CHANGE THESE PASSWORDS IMMEDIATELY AFTER FIRST LOGIN.
-- ---------------------------------------------------------------
INSERT INTO users (id, role_id, name, username, email, phone, password_hash, status) VALUES
(1, 1, 'Super Admin',     'superadmin', 'superadmin@meetel.in', '9000000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
(2, 2, 'Admin User',      'admin',      'admin@meetel.in',      '9000000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
(3, 3, 'Ravi Sales Mgr',  'ravi.sm',    'ravi.sm@meetel.in',    '9000000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
(4, 4, 'Aman Executive',  'aman.se',    'aman.se@meetel.in',    '9000000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
(5, 5, 'Priya CRM Mgr',   'priya.cm',   'priya.cm@meetel.in',   '9000000005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active'),
(6, 6, 'Neha CRM Exec',   'neha.ce',    'neha.ce@meetel.in',    '9000000006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active');

-- ---------------------------------------------------------------
-- Sample customers
-- ---------------------------------------------------------------
INSERT INTO customers (id, customer_code, customer_type, company_name, outlet_name, customer_name, owner_name, gst, pan, phone, mobile, alternate_mobile, whatsapp, email, address, area, city, district, state, pincode, territory, latitude, longitude, business_category, source, status, flag, last_order_date, last_order_amount, avg_order_cycle_days, created_by) VALUES
(1, 'CUST-00001', 'corporate', 'Sunrise Traders Pvt Ltd', 'Sunrise Traders - MG Road', 'Sunrise Traders', 'Rakesh Mehta', '27AAAAA0000A1Z5', 'AAAAA0000A', '02212345678', '9812300001', NULL, '9812300001', 'contact@sunrisetraders.in', '12 MG Road', 'MG Road', 'Mumbai', 'Mumbai City', 'Maharashtra', '400001', 'West Zone', 19.0760, 72.8777, 'Wholesale', 'Referral', 'ordered', 'gold', '2026-07-20', 45000.00, 30, 2),
(2, 'CUST-00002', 'retail', NULL, NULL, 'Deepak Kumar', NULL, NULL, NULL, NULL, '9812300002', NULL, '9812300002', 'deepak@example.com', '45 Nehru Nagar', 'Nehru Nagar', 'Pune', 'Pune', 'Maharashtra', '411001', 'West Zone', 18.5204, 73.8567, 'Retail Shop', 'Cold Call', 'follow_up', 'green', '2026-06-15', 8000.00, 30, 2),
(3, 'CUST-00003', 'corporate', 'Bluewave Enterprises', 'Bluewave Enterprises - Industrial Estate', 'Bluewave Enterprises', 'Sanjay Rao', '27BBBBB1111B1Z5', 'BBBBB1111B', '02298765432', '9812300003', NULL, NULL, 'info@bluewave.in', '9 Industrial Estate', 'Industrial Estate', 'Nashik', 'Nashik', 'Maharashtra', '422001', 'West Zone', 19.9975, 73.7898, 'Manufacturing', 'Exhibition', 'pending', 'blue', '2026-04-01', 62000.00, 45, 2),
(4, 'CUST-00004', 'retail', NULL, NULL, 'Sunita Sharma', NULL, NULL, NULL, NULL, '9812300004', NULL, NULL, NULL, '78 Station Road', 'Station Road', 'Nagpur', 'Nagpur', 'Maharashtra', '440001', 'West Zone', 21.1458, 79.0882, 'Retail Shop', 'Website', 'not_ordering', 'red', '2026-02-10', 5000.00, 30, 2),
(5, 'CUST-00005', 'corporate', 'Greenfield Foods', NULL, 'Greenfield Foods', 'Anita Deshmukh', '27CCCCC2222C1Z5', 'CCCCC2222C', NULL, '9812300005', NULL, '9812300005', 'orders@greenfieldfoods.in', '3 Food Park', 'Food Park', 'Aurangabad', 'Aurangabad', 'Maharashtra', '431001', 'West Zone', 19.8762, 75.3433, 'FMCG', 'Referral', 'unassigned', 'green', NULL, NULL, NULL, 2);

-- ---------------------------------------------------------------
-- Sales / CRM assignment (append-only history — see sales_assignment,
-- crm_assignment). Each customer gets one initial assignment row.
-- ---------------------------------------------------------------
INSERT INTO sales_assignment (customer_id, primary_executive_id, assigned_by, reason, is_current) VALUES
(1, 4, 2, 'Initial assignment', 1),
(2, 4, 2, 'Initial assignment', 1),
(3, 4, 2, 'Initial assignment', 1),
(4, 4, 2, 'Initial assignment', 1);

INSERT INTO crm_assignment (customer_id, primary_executive_id, assigned_by, reason, is_current) VALUES
(1, 6, 2, 'Initial assignment', 1),
(2, 6, 2, 'Initial assignment', 1),
(3, 6, 2, 'Initial assignment', 1),
(4, 6, 2, 'Initial assignment', 1);

UPDATE customers SET status = 'assigned' WHERE id IN (1, 2, 3, 4) AND status = 'unassigned';

-- ---------------------------------------------------------------
-- Follow-ups
-- ---------------------------------------------------------------
INSERT INTO followups (customer_id, assigned_to, followup_date, status, channel, remarks, created_by) VALUES
(1, 6, CURDATE(), 'pending', 'call', 'Confirm next reorder quantity', 2),
(2, 6, CURDATE(), 'pending', 'whatsapp', 'Check on pending follow-up from last visit', 2),
(3, 6, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'pending', 'call', 'Cycle overdue, needs retention call', 2);

-- ---------------------------------------------------------------
-- Sales visits
-- ---------------------------------------------------------------
INSERT INTO sales_visits (customer_id, sales_executive_id, visit_date, checkin_time, checkin_lat, checkin_lng, checkout_time, checkout_lat, checkout_lng, distance_km, meeting_notes, visit_status) VALUES
(2, 4, CURDATE(), NOW(), 18.5204, 73.8567, NOW(), 18.5210, 73.8570, 0.08, 'Discussed reorder timeline, customer wants follow-up call next week.', 'follow_up'),
(4, 4, DATE_SUB(CURDATE(), INTERVAL 3 DAY), NOW(), 21.1458, 79.0882, NOW(), 21.1465, 79.0890, 0.11, 'Customer unresponsive, shop was closed on first visit.', 'na');

-- ---------------------------------------------------------------
-- Orders
-- ---------------------------------------------------------------
INSERT INTO orders (order_no, customer_id, order_date, total_amount, status, created_by) VALUES
('ORD-2026-0001', 1, '2026-07-20', 45000.00, 'confirmed', 6);

INSERT INTO order_items (order_id, item_name, quantity, rate, amount) VALUES
(1, 'Product A - Carton', 20, 1500.00, 30000.00),
(1, 'Product B - Carton', 10, 1500.00, 15000.00);

-- ---------------------------------------------------------------
-- Call history
-- ---------------------------------------------------------------
INSERT INTO call_history (customer_id, crm_executive_id, call_date, call_time, duration_seconds, call_status, remarks, next_action, next_followup_date) VALUES
(1, 6, '2026-07-25', '11:15:00', 180, 'will_order', 'Confirmed reorder quantity for next month', 'Send quotation', '2026-08-10'),
(2, 6, '2026-07-28', '15:40:00', 95, 'need_followup', 'Customer asked to call back next week', 'Call again', '2026-08-04'),
(3, 6, '2026-07-30', '10:05:00', 40, 'no_answer', 'No response, will retry tomorrow', 'Retry call', '2026-07-31');

-- ---------------------------------------------------------------
-- Payments
-- ---------------------------------------------------------------
INSERT INTO payments (customer_id, order_id, amount, payment_date, method, reference_no, remarks, created_by) VALUES
(1, 1, 45000.00, '2026-07-22', 'bank_transfer', 'TXN20260722001', 'Full payment for ORD-2026-0001', 2);

-- ---------------------------------------------------------------
-- Complaints
-- ---------------------------------------------------------------
INSERT INTO complaints (customer_id, subject, description, priority, status, raised_by, assigned_to) VALUES
(4, 'Delayed delivery', 'Customer reported last order arrived 5 days late', 'medium', 'open', 6, 4);

-- ---------------------------------------------------------------
-- Customer history / timeline (sample audit trail)
-- ---------------------------------------------------------------
INSERT INTO customer_history (customer_id, event_type, description, created_by) VALUES
(1, 'created', 'Customer record created', 2),
(1, 'assigned_sales', 'Assigned to Aman Executive as primary Sales Executive', 2),
(1, 'assigned_crm', 'Assigned to Neha CRM Exec as primary CRM Executive', 2),
(1, 'order', 'Order ORD-2026-0001 placed for 45,000.00', 6),
(1, 'payment', 'Payment of 45,000.00 received via bank transfer', 2),
(1, 'call', 'Confirmed reorder quantity for next month', 6),
(4, 'created', 'Customer record created', 2),
(4, 'status_change', 'Status changed from pending to not_ordering (120+ days without order)', NULL),
(4, 'complaint', 'Complaint raised: Delayed delivery', 6);
