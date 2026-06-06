
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS food_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admin;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admin (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
fullname VARCHAR(100) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(50) NOT NULL UNIQUE,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE food_items (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
category_id INT NOT NULL,
price DECIMAL(10,2) NOT NULL,
description TEXT,
ingredients TEXT,
availability TINYINT(1) DEFAULT 1,
image VARCHAR(255) DEFAULT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE contact_messages (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
subject VARCHAR(150),
message TEXT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
id INT AUTO_INCREMENT PRIMARY KEY,
customer_name VARCHAR(100) NOT NULL,
email VARCHAR(100),
phone VARCHAR(20) NOT NULL,
address TEXT NOT NULL,
food_id INT NULL,
quantity INT NOT NULL,
total_price DECIMAL(10,2) NOT NULL,
order_status VARCHAR(50) DEFAULT 'Pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (food_id) REFERENCES food_items(id) ON DELETE SET NULL
);

INSERT INTO admin (username, password, fullname) VALUES
('admin', 'admin123', 'Palace Administrator');

INSERT INTO categories (id, name) VALUES
(1, 'Burgers'),
(2, 'Pizza'),
(3, 'Sides & Fries'),
(4, 'Drinks'),
(5, 'Desserts');

INSERT INTO food_items
(id, name, category_id, price, description, ingredients, availability, image)
VALUES
(1, 'Classic Beef Cheese Burger', 1, 480.00, 'Juicy grilled beef patty layered with melted cheddar cheese, fresh lettuce, tomatoes, and chef''s secret burger sauce in a soft brioche bun.', 'Beef Patty, Cheddar Cheese, Lettuce, Tomato, Secret Sauce, Brioche Bun', 1, 'beef_burger.jpg'),
(2, 'Crispy Zinger Delight', 1, 420.00, 'Golden deep-fried crispy chicken breast fillet with hot spices, premium garlic mayo, and fresh crunchy iceberg lettuce.', 'Crispy Chicken Fillet, Garlic Mayo, Iceberg Lettuce, Bun', 1, 'zinger_burger.jpg'),
(3, 'Fajita Sensation Pizza', 2, 890.00, 'Spicy chicken fajita chunks, sliced bell peppers, red onions, black olives, and premium mozzarella cheese on a hand-tossed fresh crust.', 'Spicy Chicken Fajita, Mozzarella Cheese, Bell Peppers, Olives, Pizza Crust', 1, 'fajita_pizza.jpg'),
(4, 'Fiery Buffalo Wings', 3, 350.00, 'Six pieces of crispy chicken wings tossed in a spicy, tangy homemade Buffalo sauce, served with cool ranch dressing.', 'Chicken Wings, Buffalo Sauce, Ranch Dip', 1, 'buffalo_wings.jpg'),
(5, 'Loaded Volcano Fries', 3, 290.00, 'Golden French fries loaded with warm liquid cheese sauce, signature spicy sauce, jalapenos, and grilled onions.', 'French Fries, Cheese Sauce, Jalapenos, Spicy Dressing', 1, 'loaded_fries.jpg'),
(6, 'Mint Margarita', 4, 180.00, 'A refreshing blend of fresh mint leaves, lemon juice, soda, and crushed ice. The perfect refreshing companion.', 'Mint Leaves, Lemon, Soda, Ice', 1, 'mint_margarita.jpg'),
(7, 'Molten Lava Cake', 5, 290.00, 'Rich chocolate cake with a warm, gooey liquid chocolate center, served with a dusting of powdered sugar.', 'Cocoa, Chocolate Ganache, Sugar, Egg', 1, 'lava_cake.jpg');
