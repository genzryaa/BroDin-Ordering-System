CREATE DATABASE IF NOT EXISTS brodin_food_order CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE brodin_food_order;

-- 1. Customers Table
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Managers Table
CREATE TABLE managers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Restaurants Table
CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manager_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (manager_id) REFERENCES managers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Food Items Table
CREATE TABLE food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    category ENUM('Main Course', 'Snacks & Sides', 'Beverages', 'Desserts') DEFAULT 'Main Course',
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) DEFAULT 'assets/images/menu/default.jpg',
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Orders Master Table (Supports multi-item checkout & live status tracking)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(20) NOT NULL UNIQUE,
    customer_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('COD', 'Online Banking', 'Credit Card') NOT NULL,
    payment_status ENUM('Pending', 'Paid') DEFAULT 'Pending',
    order_status ENUM('Pending', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    delivery_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Order Line Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES food_items(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 7. Contact Messages Table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample Seed Data (Password for demo accounts: Password123!)
INSERT INTO managers (username, full_name, email, phone, password_hash) VALUES
('brodin_admin', 'BroDin Founder', 'admin@brodin.my', '012-3456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO restaurants (manager_id, name, email, phone, address) VALUES
(1, 'Bro Din Station', 'brodinstation@gmail.com', '019-911 8558', 'PT 1261, Jalan Melor - Ketereh, 16450 Ketereh, Kelantan');

INSERT INTO restaurants (manager_id, name, email, phone, address) VALUES
(1, 'BroDin Kitchen HQ', 'kitchen@brodin.my', '03-88889999', 'No. 12, Jalan Bukit Bintang, 55100 Kuala Lumpur');

INSERT INTO food_items (restaurant_id, name, category, price, description, image_path) VALUES
(1, 'Nasi Lemak Ayam Berempah', 'Main Course', 12.90, 'Fragrant coconut rice served with spiced fried chicken, sambal, egg, and anchovies.', 'assets/images/menu/foodimg1.jpeg'),
(1, 'Crispy French Fries', 'Snacks & Sides', 6.50, 'Golden shoestring fries seasoned with sea salt and herbs.', 'assets/images/menu/frenchfries.jpg'),
(1, 'Sirap Bandung Ais', 'Beverages', 4.50, 'Chilled rose syrup infused with evaporated milk.', 'assets/images/menu/bandung.jpg'),
(1, 'Iced Milo Kaw', 'Beverages', 5.00, 'Rich Malaysian chocolate malt beverage served ice-cold.', 'assets/images/menu/milo.jpg'),
(1, 'Teh Tarik Ais', 'Beverages', 4.00, 'Classic pulled milk tea with a frothy top.', 'assets/images/menu/teh.jpg'),
(1, 'Iced Green Tea', 'Beverages', 4.50, 'Refreshing brewed jasmine green tea.', 'assets/images/menu/greentea.jpg');