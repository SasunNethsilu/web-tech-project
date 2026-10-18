-- Demo data for the Campus Marketplace
-- Import after schema.sql:
--   mariadb -u campus_user -p campus_marketplace < sql/seed.sql
--
-- Demo accounts:
--   admin@campus.lk    / admin123      (admin)
--   nimal@campus.lk    / password123   (student)
--   sanduni@campus.lk  / password123   (student)
--   kasun@campus.lk    / password123   (student)
--
-- Category ids (from schema.sql):
--   1 Books & Notes, 2 Electronics, 3 Furniture, 4 Clothing,
--   5 Stationery, 6 Sports & Fitness, 7 Kitchen & Hostel, 8 Other

INSERT INTO users (name, email, password_hash, phone, role) VALUES
    ('Admin',    'admin@campus.lk',   '$2y$10$xpE/Rt3kXYvdvda05OJW4uWIs0yLks/L0Gx6ql8GWNKphuRbkUd5G', '0770000000', 'admin'),
    ('Nimal Perera',   'nimal@campus.lk',   '$2y$10$fpdBTaBkynrjMoELJ7QXtuThicTFLY5F/HoZUpFKQRKE9E.4QncVK', '0771234567', 'user'),
    ('Sanduni Silva',  'sanduni@campus.lk', '$2y$10$fpdBTaBkynrjMoELJ7QXtuThicTFLY5F/HoZUpFKQRKE9E.4QncVK', '0712345678', 'user'),
    ('Kasun Fernando', 'kasun@campus.lk',   '$2y$10$fpdBTaBkynrjMoELJ7QXtuThicTFLY5F/HoZUpFKQRKE9E.4QncVK', '0761234567', 'user');

-- user ids: 1 admin, 2 Nimal, 3 Sanduni, 4 Kasun

-- Approved listings (these show on the public wall)
INSERT INTO listings (user_id, category_id, title, description, price, item_condition, status, is_sold) VALUES
    (2, 1, 'Database Systems textbook (6th ed.)', 'Used for one semester, no highlighting. Includes a free set of lecture notes.', 3500.00, 'good', 'approved', 0),
    (2, 2, 'Casio FX-991EX calculator', 'Works perfectly, comes with the cover. Selling because I bought a new one.', 6500.00, 'like_new', 'approved', 0),
    (3, 3, 'Study desk with drawer', 'Sturdy wooden desk, fits a hostel room. Buyer must collect from the campus hostel.', 8000.00, 'good', 'approved', 0),
    (3, 4, 'Faculty hoodie (size M)', 'Worn a few times. Navy blue, no stains or tears.', 2200.00, 'good', 'approved', 0),
    (4, 2, 'USB-C laptop charger 65W', 'Original charger, works with most modern laptops. Tested and working.', 4500.00, 'good', 'approved', 0),
    (4, 6, 'Badminton racket + 3 shuttlecocks', 'Yonex racket, new grip. Great for beginners.', 3000.00, 'fair', 'approved', 0),
    (2, 7, 'Rice cooker (1.8L)', 'Used for one year in the hostel. Cleaned and ready to go.', 4000.00, 'good', 'approved', 0),
    (3, 5, 'Drawing set and A3 drafting board', 'Perfect for engineering drawing. Barely used.', 5500.00, 'like_new', 'approved', 0),
    (4, 1, 'Discrete Mathematics notes (printed)', 'Full semester printed notes, neatly organized in a file.', 800.00, 'good', 'approved', 0),
    (2, 8, 'Bicycle (26 inch)', 'Ideal for getting around campus. New tyres, minor scratches on the frame.', 18000.00, 'fair', 'approved', 0);

-- Sold listing (shows a "Sold" badge, or hidden from the wall)
INSERT INTO listings (user_id, category_id, title, description, price, item_condition, status, is_sold) VALUES
    (3, 1, 'Calculus textbook', 'Already sold, kept here to show the sold status.', 2800.00, 'good', 'approved', 1);

-- Pending listings (these appear in the admin approval queue)
INSERT INTO listings (user_id, category_id, title, description, price, item_condition, status) VALUES
    (4, 2, 'Wireless mouse', 'Logitech wireless mouse with receiver. Works perfectly.', 1500.00, 'good', 'pending'),
    (3, 7, 'Electric kettle', 'Small 1L kettle, great for hostel rooms.', 1800.00, 'good', 'pending'),
    (2, 4, 'Black formal shoes (size 42)', 'Worn twice for presentations. Looks almost new.', 3500.00, 'like_new', 'pending');

-- Rejected listing (shows the "Rejected" badge and reason in My Listings)
INSERT INTO listings (user_id, category_id, title, description, price, item_condition, status, reject_reason) VALUES
    (4, 8, 'Misc stuff', 'Various things.', 100.00, 'poor', 'rejected', 'Description too vague. Please describe the item and add details.');