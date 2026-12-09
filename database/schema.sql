-- ============================================================
-- Online Bookstore System  |  IRADUKUNDA CLEMENTINE (224010270)
-- Schema in 3NF.  Engine: InnoDB, charset utf8mb4
-- Import this file first, then seed.sql
-- ============================================================
CREATE DATABASE IF NOT EXISTS bookstore_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1) users ---------------------------------------------------
CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- 2) books ---------------------------------------------------
CREATE TABLE books (
  book_id  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  isbn     VARCHAR(20)   NOT NULL,
  title    VARCHAR(200)  NOT NULL,
  author   VARCHAR(120)  NOT NULL,
  price    DECIMAL(10,2) NOT NULL,
  stock    INT UNSIGNED  NOT NULL DEFAULT 0,
  category VARCHAR(60)   NOT NULL,
  PRIMARY KEY (book_id),
  UNIQUE KEY uq_books_isbn (isbn),
  KEY idx_books_category (category),
  KEY idx_books_title (title),
  CONSTRAINT chk_books_price CHECK (price >= 0)
) ENGINE=InnoDB;

-- 3) orders --------------------------------------------------
CREATE TABLE orders (
  order_id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  customer_id INT UNSIGNED  NOT NULL,
  order_date  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total       DECIMAL(12,2) NOT NULL DEFAULT 0,
  status      ENUM('pending','processing','shipped','delivered','cancelled')
              NOT NULL DEFAULT 'pending',
  PRIMARY KEY (order_id),
  KEY idx_orders_customer (customer_id),
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
    REFERENCES users (user_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4) order_items ---------------------------------------------
-- unit_price is a deliberate price snapshot (the book price may change later).
CREATE TABLE order_items (
  item_id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  order_id   INT UNSIGNED  NOT NULL,
  book_id    INT UNSIGNED  NOT NULL,
  quantity   INT UNSIGNED  NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (item_id),
  UNIQUE KEY uq_order_book (order_id, book_id),
  KEY idx_items_book (book_id),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id)
    REFERENCES orders (order_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_items_book FOREIGN KEY (book_id)
    REFERENCES books (book_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_items_qty CHECK (quantity > 0)
) ENGINE=InnoDB;
