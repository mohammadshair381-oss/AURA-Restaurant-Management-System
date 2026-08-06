CREATE DATABASE IF NOT EXISTS aura_restaurant
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE aura_restaurant;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ===========================
-- USERS
-- ===========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- CATEGORIES
-- ===========================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- MENU ITEMS
-- ===========================
CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    status ENUM('Available','Unavailable') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_menu_items_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- RESERVATIONS
-- ===========================
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    guests INT NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    special_request TEXT,
    status ENUM('Pending','Confirmed','Cancelled')
        DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reservations_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- CONTACT MESSAGES
-- ===========================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================
-- SEED: USERS
-- Default admin password: admin123
-- ===========================
INSERT INTO users (id, name, email, phone, password, role, created_at, updated_at) VALUES
(1, 'AURA Admin', 'admin@aura.com', '+91 98765 43210', '$2y$10$JkOF0lNrncfIaygGJr49nOyEIUWlAiVKwTcpndA9lVITE2/92BgfG', 'admin', NOW(), NOW()),
(2, 'Riya Kapoor', 'riya.kapoor@example.com', '+91 91234 56780', '$2y$10$JkOF0lNrncfIaygGJr49nOyEIUWlAiVKwTcpndA9lVITE2/92BgfG', 'user', NOW(), NOW()),
(3, 'Arjun Mehta', 'arjun.mehta@example.com', '+91 92345 67891', '$2y$10$JkOF0lNrncfIaygGJr49nOyEIUWlAiVKwTcpndA9lVITE2/92BgfG', 'user', NOW(), NOW());

-- ===========================
-- SEED: CATEGORIES
-- ===========================
INSERT INTO categories (id, name, created_at) VALUES
(1, 'Starters', NOW()),
(2, 'Main Course', NOW()),
(3, 'Seafood', NOW()),
(4, 'Desserts', NOW()),
(5, 'Beverages', NOW());

-- ===========================
-- SEED: MENU ITEMS
-- ===========================
INSERT INTO menu_items
(id, category_id, name, description, price, image, status, created_at, updated_at) VALUES
(1, 1, 'Crispy Garlic Bruschetta', 'Toasted artisan bread topped with garlic, tomatoes, basil, and olive oil.', 399.00, 'starter1.png', 'Available', NOW(), NOW()),
(2, 1, 'Stuffed Mushroom Bites', 'Button mushrooms filled with herbs, cream cheese, and golden breadcrumbs.', 449.00, 'starter2.png', 'Available', NOW(), NOW()),
(3, 1, 'Herb Cheese Croquettes', 'Crispy croquettes filled with melted cheese and fresh garden herbs.', 499.00, 'starter3.png', 'Available', NOW(), NOW()),

(4, 2, 'Signature Grilled Steak', 'Premium steak grilled to perfection with herb butter and seasonal vegetables.', 1499.00, 'main1.png', 'Available', NOW(), NOW()),
(5, 2, 'Creamy Truffle Pasta', 'Handmade pasta tossed in a rich truffle cream sauce with parmesan.', 999.00, 'main2.png', 'Available', NOW(), NOW()),
(6, 2, 'Herb Roasted Chicken', 'Tender roasted chicken served with garlic jus and buttered vegetables.', 1199.00, 'main3.png', 'Available', NOW(), NOW()),

(7, 3, 'Grilled Salmon Fillet', 'Fresh salmon grilled with lemon butter sauce and asparagus.', 1699.00, 'seafood1.png', 'Available', NOW(), NOW()),
(8, 3, 'Garlic Butter Prawns', 'Juicy prawns sauteed in garlic butter with chili and parsley.', 1499.00, 'seafood2.png', 'Available', NOW(), NOW()),
(9, 3, 'Seafood Deluxe Platter', 'A curated platter of prawns, fish, and seasonal seafood specialties.', 1999.00, 'seafood3.png', 'Available', NOW(), NOW()),

(10, 4, 'Chocolate Lava Cake', 'Warm chocolate cake with a molten center served with vanilla cream.', 599.00, 'dessert1.png', 'Available', NOW(), NOW()),
(11, 4, 'Blueberry Cheesecake', 'Classic baked cheesecake topped with blueberry compote.', 649.00, 'dessert2.png', 'Available', NOW(), NOW()),
(12, 4, 'Tiramisu Delight', 'Italian-style tiramisu layered with espresso, mascarpone, and cocoa.', 699.00, 'dessert3.png', 'Available', NOW(), NOW()),

(13, 5, 'Signature Cold Coffee', 'Chilled coffee blended with cream and finished with chocolate notes.', 299.00, 'drink1.png', 'Available', NOW(), NOW()),
(14, 5, 'Tropical Mocktail', 'Refreshing blend of pineapple, citrus, mint, and crushed ice.', 349.00, 'drink2.png', 'Available', NOW(), NOW()),
(15, 5, 'Fresh Fruit Cooler', 'Seasonal fruit cooler prepared with fresh juice and sparkling water.', 279.00, 'drink3.png', 'Available', NOW(), NOW());

-- ===========================
-- SEED: RESERVATIONS
-- ===========================
INSERT INTO reservations
(id, user_id, customer_name, email, phone, guests, reservation_date, reservation_time, special_request, status, created_at) VALUES
(1, 2, 'Riya Kapoor', 'riya.kapoor@example.com', '+91 91234 56780', 2, '2026-08-10', '19:30:00', 'Window-side table preferred.', 'Confirmed', NOW()),
(2, 3, 'Arjun Mehta', 'arjun.mehta@example.com', '+91 92345 67891', 4, '2026-08-12', '20:00:00', 'Birthday dinner arrangement.', 'Pending', NOW()),
(3, NULL, 'Neha Sharma', 'neha.sharma@example.com', '+91 93456 78912', 3, '2026-08-15', '18:45:00', 'Vegetarian options required.', 'Pending', NOW());

-- ===========================
-- SEED: CONTACT MESSAGES
-- ===========================
INSERT INTO contact_messages
(id, name, email, subject, message, created_at) VALUES
(1, 'Ananya Rao', 'ananya.rao@example.com', 'Private Dining Inquiry', 'I would like to know more about private dining availability for a family event.', NOW()),
(2, 'Karan Malhotra', 'karan.malhotra@example.com', 'Corporate Event', 'Please share menu options and seating capacity for a corporate dinner.', NOW()),
(3, 'Priya Nair', 'priya.nair@example.com', 'Reservation Confirmation', 'I submitted a reservation request and would like to confirm the booking status.', NOW());
