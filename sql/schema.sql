-- Campus Marketplace schema
-- Import: mariadb -u campus_user -p campus_marketplace < sql/schema.sql
-- Re-running this file wipes the tables and starts fresh.

DROP TABLE IF EXISTS listings;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Students and admins. role is 'user' or 'admin'.
CREATE TABLE users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone         VARCHAR(20)  NOT NULL,
    role          ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    is_banned     TINYINT(1) NOT NULL DEFAULT 0,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE
);

-- New listings start as 'pending' until an admin approves them.
-- (item_condition, because CONDITION is a reserved word in SQL.)
CREATE TABLE listings (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    category_id    INT NOT NULL,
    title          VARCHAR(150) NOT NULL,
    description    TEXT NOT NULL,
    price          DECIMAL(10,2) NOT NULL,
    item_condition ENUM('new', 'like_new', 'good', 'fair', 'poor') NOT NULL DEFAULT 'good',
    image          VARCHAR(255) NULL,
    status         ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'approved',
    reject_reason  VARCHAR(255) NULL,
    is_sold        TINYINT(1) NOT NULL DEFAULT 0,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO categories (name) VALUES
    ('Books & Notes'),
    ('Electronics'),
    ('Furniture'),
    ('Clothing'),
    ('Stationery'),
    ('Sports & Fitness'),
    ('Kitchen & Hostel'),
    ('Other');