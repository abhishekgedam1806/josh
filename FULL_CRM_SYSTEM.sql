-- ============================================================
-- TIFFIN CRM - PRODUCTION MASTER DATABASE SCHEMA
-- ============================================================
-- Unified version including all patches and enhancements
-- Date: 2026-04-20

-- 1. USERS
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employee') DEFAULT 'employee',
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. DELIVERY BOYS
CREATE TABLE IF NOT EXISTS delivery_boys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    serial_code VARCHAR(20) UNIQUE,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT,
    vehicle_type VARCHAR(50) DEFAULT 'Motorcycle',
    vehicle_number VARCHAR(20),
    bike_average DECIMAL(5, 2) DEFAULT 45.00,
    zones TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. CUSTOMERS
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    serial_no VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    address TEXT NOT NULL,
    zone VARCHAR(50),
    pincode VARCHAR(10),
    meal_type ENUM('Veg', 'Non-Veg') DEFAULT 'Veg',
    meal_time ENUM('Morning', 'Evening', 'Two Time', 'Both') DEFAULT 'Morning',
    plan_name VARCHAR(100) DEFAULT 'Monthly',
    monthly_payment DECIMAL(10, 2) DEFAULT 0,
    join_date DATE NOT NULL,
    end_date DATE,
    delivery_boy_id INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    customer_state ENUM('active', 'closed', 'removed') DEFAULT 'active',
    total_tiffins_allowed INT DEFAULT 26,
    total_tiffins_delivered INT DEFAULT 0,
    total_tiffins_returned INT DEFAULT 0,
    system_mode ENUM('date_based', 'tiffin_based') DEFAULT 'tiffin_based',
    carry_forward_enabled BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. TRIAL CUSTOMERS
CREATE TABLE IF NOT EXISTS trial_customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    serial_no VARCHAR(50) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    residential_address TEXT NOT NULL,
    serving_frequency ENUM('Morning', 'Evening', 'Both') NOT NULL,
    meal_type ENUM('Veg','Non-Veg') DEFAULT 'Veg',
    trial_days INT DEFAULT 3,
    price_per_meal DECIMAL(8,2) DEFAULT 0.00,
    total_amount DECIMAL(8,2) DEFAULT 0.00,
    payment_status ENUM('Pending','Paid') DEFAULT 'Pending',
    trial_commencement DATE NOT NULL,
    trial_conclusion DATE NOT NULL,
    trial_status ENUM('active', 'converted', 'expired', 'cancelled') DEFAULT 'active',
    total_tiffins_allowed INT DEFAULT 3,
    total_tiffins_delivered INT DEFAULT 0,
    total_tiffins_returned INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. DAILY SCHEDULE
CREATE TABLE IF NOT EXISTS daily_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_date DATE NOT NULL,
    serving_period ENUM('Morning', 'Evening') NOT NULL,
    delivery_boy_id INT NOT NULL,
    customer_id INT,
    trial_customer_id INT,
    customer_type VARCHAR(10) DEFAULT 'regular',
    delivery_status ENUM('pending', 'delivered', 'skipped') DEFAULT 'pending',
    return_status ENUM('pending', 'returned', 'skipped') DEFAULT 'pending',
    delivered_at DATETIME,
    cancellation_reason VARCHAR(255),
    cancellation_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (delivery_boy_id) REFERENCES delivery_boys(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. MONTHLY BILLS
CREATE TABLE IF NOT EXISTS monthly_bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    customer_type ENUM('regular', 'trial') DEFAULT 'regular',
    billing_month VARCHAR(7) NOT NULL,
    total_amount DECIMAL(10, 2) DEFAULT 0,
    paid_amount DECIMAL(10, 2) DEFAULT 0,
    pending_amount DECIMAL(10, 2) DEFAULT 0,
    status ENUM('Unpaid', 'Partial', 'Paid') DEFAULT 'Unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. PAYMENTS
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    customer_type ENUM('regular', 'trial') DEFAULT 'regular',
    bill_id INT,
    amount DECIMAL(10, 2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_mode VARCHAR(50) DEFAULT 'Cash',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. SETTINGS
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- INSERT DEFAULT ADMIN (Password: admin123)
INSERT INTO users (username, email, password, role, full_name, is_active) 
VALUES ('admin', 'admin@tiffincrm.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator', 1);

-- INSERT INITIAL SETTINGS
INSERT INTO settings (setting_key, setting_value) VALUES 
('carry_forward_mode', 'tiffin_count'),
('carry_forward_enabled', '1'),
('skip_threshold_days', '5');
