# Part 4 – Report text (Person 1): Database design and PHP explanation

## 1. Database design (`sanah_db`)

The database has five InnoDB tables. The first three match the JavaScript objects of Part 3;
the last two support the login/registration and contact forms.

| Table | Matches | Columns (type) | Keys / constraints |
|---|---|---|---|
| `sellers` | `Seller` object (js/sellers.js) | seller_id INT, name VARCHAR(100), city VARCHAR(50), category VARCHAR(50), rating TINYINT | PK seller_id (auto increment); all NOT NULL; CHECK rating BETWEEN 1 AND 5 |
| `products` | catalogue objects (js/cart.js) | product_id INT, name VARCHAR(100), category VARCHAR(50), price DECIMAL(7,3), image VARCHAR(100), seller_id INT | PK product_id; FK seller_id → sellers (ON DELETE CASCADE); CHECK price > 0 |
| `cart_items` | `CartItem` object (js/cart.js) | item_id INT, product_id INT, quantity TINYINT, added_at DATETIME | PK item_id; FK product_id → products (ON DELETE CASCADE); CHECK quantity BETWEEN 1 AND 10; added_at defaults to the current time |
| `users` | buyer / seller register and login forms | user_id INT, full_name, email, phone, password_hash VARCHAR(255), city, account_type ENUM('buyer','seller'), product_type, created_at | PK user_id; UNIQUE email; the password is stored only as a hash |
| `contact_messages` | Contact Us form | message_id INT, name, email, subject, message TEXT, sent_at DATETIME | PK message_id |

Relationships: one seller has many products (`products.seller_id`), and one product can appear in many
cart rows (`cart_items.product_id`).

Why the `CartItem` object is split in two tables: in JavaScript a CartItem stores name, price, image and
quantity together. In the database the product data (name, price, image) is stored once in `products`,
and `cart_items` only stores which product and how many. This avoids repeating the same data.

Every table has at least 5 sample records (see `database/sanah_db.sql`).

## 2. PHP code and its interaction with the database

* `includes/config.php` – database settings, `getConnection()` (opens a mysqli connection with UTF-8)
  and `e()` (escapes text with `htmlspecialchars` before printing, which prevents XSS).
* `includes/header.php` / `footer.php` – the Bootstrap navbar and footer shared by all PHP pages.
* `sellers_list.php` – defines the class `Seller` (private attributes, constructor, get and set methods,
  `getStars()`), loads all rows of `sellers` into an **array of Seller objects** (`loadSellers()`), and prints
  them with `displaySellersTable()`, which uses `foreach` to loop over the array and `if/elseif/else`
  to choose the badge colour from the rating.
* `search.php` – search form (GET, same page). It builds a `SELECT ... JOIN` query on `products` and `sellers`
  and adds a condition only for the boxes the user filled in (name with `LIKE`, category, minimum and
  maximum price). It uses prepared statements, so user input cannot change the SQL (SQL injection).
  The category list is read from the database with `SELECT DISTINCT`.
* `login_process.php` – receives the buyer and seller login forms (POST). It selects the user by email and
  account type, then `password_verify()` compares the typed password with the stored hash.
* `register_process.php` – receives both registration forms (POST). It validates every field on the server
  (name length, email, Omani mobile number pattern, password pattern, allowed city/product values, terms),
  checks that the email is not already used, and runs an `INSERT` with `password_hash()`.
* `contact_process.php` – validates the contact form and runs an `INSERT` into `contact_messages`.
  Each process page then displays the submitted data in a formatted Bootstrap table.

## 3. Screenshots to include (take them in phpMyAdmin → sanah_db → each table → Browse)
1. Structure tab of each table (columns, types, keys).
2. Browse tab of each table showing the 5+ records.
3. `sellers_list.php`, `search.php` (once with all products and once with a search), and a successful
   result page of login, register and contact.
