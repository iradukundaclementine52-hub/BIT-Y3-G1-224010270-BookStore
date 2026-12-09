-- Seed data. Run AFTER schema.sql
USE bookstore_db;

-- Passwords:  admin / Admin@12345     customer1 / Customer@12345
INSERT INTO users (username, email, password_hash, role) VALUES
('admin',     'admin@bookstore.test',     '$2y$10$K7gSKZd8yaDv57TBuWR7E.RSyCJ/UIAcHGfUP6geq.YTYDLuonj1y', 'admin'),
('customer1', 'customer1@bookstore.test', '$2y$10$pqjlm4S6oNQojQ9iYLjMj.7qwP3RzMCrNYzf6KYe3q.rIppJIE99C', 'customer'),
('customer2', 'customer2@bookstore.test', '$2y$10$pqjlm4S6oNQojQ9iYLjMj.7qwP3RzMCrNYzf6KYe3q.rIppJIE99C', 'customer');

INSERT INTO books (isbn, title, author, price, stock, category) VALUES
('9780743273565', 'The Great Gatsby',               'F. Scott Fitzgerald', 8500.00, 12, 'Fiction'),
('9780061120084', 'To Kill a Mockingbird',          'Harper Lee',          9500.00,  8, 'Fiction'),
('9780451524935', '1984',                           'George Orwell',       9000.00, 15, 'Fiction'),
('9780140449136', 'The Odyssey',                    'Homer',              11000.00,  5, 'Classics'),
('9780141439518', 'Pride and Prejudice',            'Jane Austen',         7500.00, 10, 'Classics'),
('9780132350884', 'Clean Code',                     'Robert C. Martin',   35000.00,  6, 'Technology'),
('9780596517748', 'JavaScript: The Good Parts',     'Douglas Crockford',  22000.00,  7, 'Technology'),
('9780321125217', 'Domain-Driven Design',           'Eric Evans',         42000.00,  3, 'Technology'),
('9780062316097', 'Sapiens',                        'Yuval Noah Harari',  18000.00,  9, 'History'),
('9780393355567', 'Guns, Germs, and Steel',         'Jared Diamond',      16500.00,  4, 'History'),
('9781501127625', 'Becoming',                       'Michelle Obama',     19500.00,  6, 'Biography'),
('9780062315007', 'The Alchemist',                  'Paulo Coelho',        8000.00, 20, 'Fiction'),
('9780439708180', 'Harry Potter and the Sorcerer''s Stone', 'J.K. Rowling', 12000.00, 14, 'Children'),
('9780399226908', 'The Very Hungry Caterpillar',    'Eric Carle',          6500.00, 18, 'Children'),
('9780735211292', 'Atomic Habits',                  'James Clear',        17000.00, 11, 'Self-Help');

-- Sample order for customer1: 2 x Gatsby (8500) + 1 x Clean Code (35000) = 52000
INSERT INTO orders (customer_id, order_date, total, status) VALUES
(2, NOW() - INTERVAL 2 DAY, 52000.00, 'delivered');
INSERT INTO order_items (order_id, book_id, quantity, unit_price) VALUES
(1, 1, 2,  8500.00),
(1, 6, 1, 35000.00);

-- Sample pending order for customer2: 1 x Atomic Habits = 17000
INSERT INTO orders (customer_id, order_date, total, status) VALUES
(3, NOW() - INTERVAL 1 HOUR, 17000.00, 'pending');
INSERT INTO order_items (order_id, book_id, quantity, unit_price) VALUES
(2, 15, 1, 17000.00);
