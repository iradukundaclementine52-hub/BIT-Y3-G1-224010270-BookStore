# Test Plan — Online Bookstore System (224010270)

Environment: XAMPP (Apache + MySQL), fresh import of `schema.sql` + `seed.sql`.  
Fill in **Actual result** and **Pass/Fail** while you test, and save a screenshot for each case in `screenshots/TC-xx.png`.

| ID | Type | Feature | Steps | Expected result | Actual result | Pass/Fail |
|---|---|---|---|---|---|---|
| TC-01 | Happy | Registration | Open Register; enter username `testuser`, valid email, password `Test1234`, same confirmation; submit | Account created, redirected to Login with success message; row in `users` with a hashed password (`$2y$…`) | | |
| TC-02 | Failure | Registration validation | Register with password `abc` (too short / no number) | Client-side and server-side error "At least 8 characters with a letter and a number"; no account created | | |
| TC-03 | Failure | Duplicate user | Register again with username `customer1` | Error "That username is already taken."; no new row | | |
| TC-04 | Happy | Login | Login as `customer1` / `Customer@12345` | Redirected to catalogue, nav shows "Hi, customer1" and "My orders" | | |
| TC-05 | Failure | Login wrong password | Login as `customer1` with a wrong password | "Invalid credentials."; not logged in. After 5 failures: "Too many failed attempts" for 60 s | | |
| TC-06 | Happy | Live search (JSON API) | On the catalogue type `clean` in the search box | Grid updates without page reload to show "Clean Code"; the Network tab shows `r=api/books` returning JSON | | |
| TC-07 | Happy | Category filter + pagination | Choose category "Technology"; clear filter and click page 2 | Only technology books shown; page 2 shows remaining books | | |
| TC-08 | Happy | Cart + checkout | As `customer1` add "1984" ×2, open cart, change qty to 3, press *Place order* | Order created with status *pending*, total = 3 × 9,000; stock of "1984" drops by 3; order visible in *My orders* | | |
| TC-09 | Failure | Stock limit | Add a book with stock 3 and set cart quantity to 50 | Quantity limited to 3 with an info message; checkout never makes stock negative | | |
| TC-10 | Failure | Empty cart checkout | Empty the cart then try to place an order (or POST to `cart/checkout`) | "Your cart is empty."; no order created | | |
| TC-11 | Happy | Customer cancels order | Open a *pending* order → *Cancel order* → confirm | Status becomes *cancelled*; book stock restored | | |
| TC-12 | Failure | Order ownership | Logged in as `customer1`, open `index.php?r=order/show&id=2` (belongs to customer2) | 404 page; order details not shown | | |
| TC-13 | Failure | Admin access control | Logged in as `customer1`, open `index.php?r=book/manage`; then as a guest | Customer gets 403 Forbidden; guest is redirected to Login | | |
| TC-14 | Happy | Admin adds a book | Login as `admin` → Manage books → Add: ISBN `9781234567897`, title, author, category, price 15000, stock 10 | Book saved and visible in catalogue | | |
| TC-15 | Failure | Book validation | Add a book with ISBN `123`, negative price, and again with an existing ISBN | Errors: "ISBN must be 10 or 13 digits", "Price must be…", "A book with this ISBN already exists."; nothing saved | | |
| TC-16 | Happy | Admin edits & deletes book | Edit a book's price/stock → save; then delete the book you added in TC-14 | Changes saved; book removed from list | | |
| TC-17 | Failure | Delete ordered book | Try deleting "The Great Gatsby" (appears in order #1) | Message "…appears in existing orders and cannot be deleted"; book still exists | | |
| TC-18 | Happy | Admin order workflow | Open order #2 → set status *processing* → *shipped*; filter order list by *shipped* | Status updates; filter lists only shipped orders | | |
| TC-19 | Failure | Order rules | On order #1 (delivered) try *cancelled*; on a *pending* order click *Delete order* | "A delivered order cannot be cancelled."; "Only delivered or cancelled orders can be deleted." | | |
| TC-20 | Failure | CSRF protection | In DevTools remove/alter the hidden `csrf_token` in any form (e.g. Delete book) and submit | "Security check failed (invalid CSRF token)"; action NOT performed | | |
| TC-21 | Failure | XSS output escaping | As admin add a book titled `<script>alert(1)</script>`; view catalogue and live search | Title is displayed as plain text; no alert appears | | |
| TC-22 | Happy | User management | Admin → Users → edit `customer2`'s role to admin, then back; try deleting your own account | Role changes saved; own account cannot be deleted/demoted | | |

**Result summary:** ___ / 22 passed.
