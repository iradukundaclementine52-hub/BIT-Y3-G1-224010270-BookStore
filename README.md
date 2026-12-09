# PageTurner — Online Bookstore System

**Student:** IRADUKUNDA CLEMENTINE &nbsp;|&nbsp; **Reg. No.:** 224010270 &nbsp;|&nbsp; **Group:** BIT Year 3 – Group 1  
**Project #30:** Online Bookstore System — *Customers browse books, order; admin manages stock.*  
**Stack:** Vanilla PHP 8 (MVC) · MySQL/MariaDB (PDO) · HTML5/CSS3 · vanilla JavaScript. No frameworks, no Bootstrap.

---

## 1. Features

| Area | What it does |
|---|---|
| Auth | Register, login, logout. Passwords stored with `password_hash()` and checked with `password_verify()`. Session ID regenerated on login. Login lock-out after 5 failed attempts (60 s). |
| Roles | `customer` and `admin`. Admin pages are protected server-side (403 for customers, redirect to login for guests). |
| Books | Public catalogue with search, category filter and pagination. **Admin full CRUD.** |
| Live search | `fetch()` → JSON API (`index.php?r=api/books&q=...`) with debounce; results rendered with `textContent` (XSS-safe). |
| Cart | Session cart: add, change quantity, remove. Quantity capped by available stock. |
| Orders | Checkout creates an order + order_items inside a **DB transaction** (row-locked stock check, stock decremented). Customers view/cancel own pending orders. **Admin: view all, filter, change status, delete.** Cancelling restores stock. |
| Users | **Admin: list, edit (username/email/role/password), delete.** |
| Dashboard | Admin stats: books, users, orders, pending, revenue, low-stock list. |

### CRUD coverage (rubric: all 4 entities)

| Entity | Create | Read | Update | Delete |
|---|---|---|---|---|
| `users` | Register | Admin list | Admin edit | Admin delete |
| `books` | Admin add | Catalogue / detail / admin list | Admin edit | Admin delete (blocked if ordered) |
| `orders` | Checkout | Customer & admin lists/detail | Status change / cancel | Admin delete (delivered/cancelled only) |
| `order_items` | Created with the order | Order detail | (immutable snapshot) | Cascade with order |

## 2. Database (3NF)

Four tables, all with PK/FK as in the assignment:

```
users(user_id PK, username UQ, email UQ, password_hash, role, created_at)
books(book_id PK, isbn UQ, title, author, price, stock, category)
orders(order_id PK, customer_id FK→users, order_date, total, status)
order_items(item_id PK, order_id FK→orders, book_id FK→books, quantity, unit_price)
```

* Every non-key attribute depends on the key, the whole key, and nothing but the key.
* `order_items.unit_price` and `orders.total` are deliberate **historical snapshots** (the catalogue price may change after the sale) — standard practice in order systems.
* FKs: `orders.customer_id` and `order_items.book_id` are `ON DELETE RESTRICT` (history is protected); `order_items.order_id` is `ON DELETE CASCADE`.

## 3. Setup (XAMPP / WAMP / Laragon)

Requirements: PHP 8.0+ (with `pdo_mysql`), MySQL 8 or MariaDB 10.4+.

1. Copy the `bookstore` folder into `C:\xampp\htdocs\` (or your web root).
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Create the database — pick one:
   * **phpMyAdmin:** open `http://localhost/phpmyadmin` → *Import* → choose `database/schema.sql` → Go; then import `database/seed.sql`.
   * **Command line:**
     ```bash
     mysql -u root -p < database/schema.sql
     mysql -u root -p < database/seed.sql
     ```
4. Check `config/config.php` — default credentials are `root` / *(empty password)*, database `bookstore_db`, host `127.0.0.1`. Change them if your MySQL differs.
5. Open **http://localhost/bookstore/**

*(No Apache? From the project folder run `php -S localhost:8000` and open http://localhost:8000/ — the app works from any folder because all URLs are computed relative to the script.)*

### Demo accounts (from `seed.sql`)

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@12345` |
| Customer | `customer1` | `Customer@12345` |
| Customer | `customer2` | `Customer@12345` |

## 4. Routes

All pages go through the front controller: `index.php?r=<controller>/<action>`.

| Route | Method | Access | Purpose |
|---|---|---|---|
| `home/index` | GET | public | Catalogue, search, filter, pagination |
| `book/show&id=` | GET | public | Book detail |
| `api/books&q=&category=&page=` | GET | public | **JSON API** (live search) |
| `auth/register`, `auth/login` | GET/POST | guest | Account creation / login |
| `auth/logout` | POST | user | Logout |
| `cart/index` | GET | public | View cart |
| `cart/add`, `cart/update`, `cart/remove` | POST | public | Cart operations |
| `cart/checkout` | POST | customer/admin | Place order (transaction) |
| `order/index`, `order/show&id=` | GET | logged in | Own orders (admin: all) |
| `order/cancel` | POST | owner / admin | Cancel pending order |
| `order/status`, `order/delete` | POST | admin | Update status / delete order |
| `book/manage`, `book/create`, `book/edit&id=` | GET/POST | admin | Book CRUD |
| `book/delete` | POST | admin | Delete book |
| `user/index`, `user/edit&id=` | GET/POST | admin | User management |
| `user/delete` | POST | admin | Delete user |
| `dashboard/index` | GET | admin | Statistics |

## 5. Security measures

* **SQL injection:** PDO with real prepared statements (`ATTR_EMULATE_PREPARES = false`) everywhere; `LIKE` wildcards in user input are escaped.
* **XSS:** every output goes through `e()` (`htmlspecialchars` with `ENT_QUOTES`); the JS live search uses `textContent`, never `innerHTML`.
* **CSRF:** a random per-session token (`random_bytes`) in every POST form, verified with `hash_equals`. All state-changing actions (including logout and delete) are POST-only.
* **Passwords:** `password_hash()` / `password_verify()`; rules enforced server-side (≥ 8 chars, letter + number).
* **Sessions:** `HttpOnly` + `SameSite=Lax` cookie, `session_regenerate_id(true)` on login, full destroy on logout.
* **Authorisation:** role checks on the server for every admin action; customers can only open their own orders (others return 404).
* **Server-side validation** for every form (client-side JS validation is only a convenience).
* **Concurrency:** checkout locks book rows (`SELECT … FOR UPDATE`) so stock can never go negative.
* `.htaccess` blocks direct access to `app/`, `config/`, `database/`; production errors are logged, not displayed (`APP_DEBUG=false`).

## 6. Project structure

```
bookstore/
├── index.php              # front controller / router
├── .htaccess
├── config/config.php      # DB credentials & settings
├── database/schema.sql, seed.sql
├── app/
│   ├── bootstrap.php, helpers.php
│   ├── Core/              # Database (PDO), Controller (base)
│   ├── Models/            # User, Book, Order
│   ├── Controllers/       # Home, Auth, Book, Cart, Order, User, Dashboard, Api
│   └── Views/             # layout/, home/, book/, auth/, cart/, order/, user/, dashboard/, errors/
├── assets/css/style.css   # responsive CSS (mobile nav, grid, tables)
├── assets/js/app.js       # validation, live search, confirm dialogs
├── README.md
└── TEST_PLAN.md
```

## 7. Testing

See **[TEST_PLAN.md](TEST_PLAN.md)** — 22 test cases (happy + failure paths). Fill the *Actual / Pass* column and add screenshots to a `screenshots/` folder as test evidence before you submit.

## 8. Demo script (2–3 minutes)

1. Register a new customer (show a validation error first, e.g. weak password) → log in.
2. Type in the search box → results update live; filter by category.
3. Add two books to the cart, change a quantity, checkout → show order detail.
4. Log out, log in as `admin` → dashboard → add a book, edit it, show stock dropped after the order.
5. Open Orders → change status to *shipped*; cancel another order and show stock restored.
6. Users page → edit a role. Mention CSRF, prepared statements and `password_hash`.

## 9. GitHub submission

```bash
git init
git add .
git commit -m "Online Bookstore System - 224010270"
git branch -M main
git remote add origin https://github.com/<your-username>/BIT-Y3-G1-224010270-Bookstore.git
git push -u origin main
```
Then add **bemmy2005** as a collaborator (Settings → Collaborators) and submit the repo URL + summary on the LMS.
