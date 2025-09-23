USE halcon_app;

-- Insert roles
INSERT INTO roles (name) VALUES
('Admin'),
('Sales'),
('Purchasing'),
('Warehouse'),
('Route');

-- Insert default admin user (replace password_hash with a real bcrypt hash)
INSERT INTO users (name, email, password_hash, role_id)
VALUES ('Default Admin', 'admin@halcon.local', '$2y$10$replace_with_bcrypt_hash', 1);

-- Insert sample users
INSERT INTO users (name, email, password_hash, role_id) VALUES
('Alice Sales', 'alice.sales@halcon.local', 'hash_sales', 2),
('Bob Purchasing', 'bob.purchasing@halcon.local', 'hash_purchasing', 3),
('Carlos Warehouse', 'carlos.warehouse@halcon.local', 'hash_warehouse', 4),
('Diana Route', 'diana.route@halcon.local', 'hash_route', 5);

-- Insert sample orders
INSERT INTO orders (invoice_number, customer_number, customer_name, fiscal_data, delivery_address, notes, created_by)
VALUES
('INV-1001', 'CUST-001', 'Constructora Maya', '{"rfc":"MAYA123456"}', 'Av. Kukulkan 123, Cancún', 'Urgent delivery', 2),
('INV-1002', 'CUST-002', 'Obras del Caribe', '{"rfc":"OBCA789012"}', 'Blvd. Colosio 456, Cancún', NULL, 2);

-- Insert sample status history
INSERT INTO order_status_history (order_id, status, changed_by)
VALUES
(1, 'Ordered', 2),
(2, 'Ordered', 2);

-- Insert sample photos (simulate delivery evidence)
INSERT INTO photos (order_id, type, url, uploaded_by)
VALUES
(1, 'load', '/uploads/orders/1/load.jpg', 5),
(1, 'delivery', '/uploads/orders/1/delivery.jpg', 5);
