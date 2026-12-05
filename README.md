# TURATH SHOP

**تراث شوب** — an Arabic-first storefront for Saudi traditional clothing and handicrafts.

## Overview

TURATH SHOP is a small e-commerce site for Saudi traditional clothing and handicrafts, organized around the country's regions and product categories. It serves two audiences: buyers browsing heritage goods, and sellers who want to list their own products.

The project is a learning and demo application rather than a production store. It is plain procedural PHP with no framework and no Composer, backed by MySQL/MariaDB, and its checkout flow is a visual mock-up only.

## Features

- Browse products by region (13 Saudi regions), by category, or view all products.
- Home page with a hero section, an interactive Saudi map, and a latest-products Swiper slider.
- Product detail page with comments and related products.
- Session-based cart with a navbar counter.
- Sign up and log in as a buyer (`GroupID = 0`) or seller (`GroupID = 1`).
- Sellers can add products with an image upload and a live preview.
- Mock card checkout page for demonstration.
- RTL Arabic interface built on Bootstrap 5 RTL, Font Awesome, and jQuery.

## Tech Stack

- PHP 8, procedural, no framework or Composer
- MySQL/MariaDB through PDO
- HTML5 and CSS3 with Bootstrap 5 RTL
- Font Awesome, Swiper, jQuery 3.6.4
- Custom Saudi map scripts (`mapdata.js`, `countrymap.js`)
- XAMPP as the local environment

## Project Structure

```text
TURATH_SHOP/
├── index.php                  # Home: hero, Saudi map, latest products
├── items.php                  # Products by region (?page-id=), category (?category=&page-name=), or all
├── item_info.php              # Product details, comments, related products
├── newItem.php                # Seller form: image upload and live preview
├── login.php                  # Login and signup via ?page=
├── logout.php                 # Ends the session and clears the cart
├── userCart.php               # Session cart and client-side total
├── payment.php                # Mock card checkout form
├── init.php                   # Shared bootstrap: paths and template includes
├── includes/
│   ├── functions/function.php # Query helpers (get_from_table, getTitle, ...)
│   └── template/              # connect.php, header.php, headerbar.php, footer.php
├── data/
│   ├── database/turath_shop.sql  # Schema and seed data
│   └── uploads/               # itemsPhoto/ and avatars/ upload targets
└── layout/                    # CSS, JS, images, and webfonts
```

## Getting Started

### Prerequisites

- XAMPP with Apache and MySQL/MariaDB
- PHP 8.x
- A modern browser with JavaScript enabled

### Installation

1. Place the project in your XAMPP `htdocs` directory, for example `C:\xampp\htdocs\TURATH_SHOP`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Create the database in phpMyAdmin or the MySQL console:

```sql
CREATE DATABASE IF NOT EXISTS turath_shop CHARACTER SET utf8 COLLATE utf8_general_ci;
```

4. Select `turath_shop` and import `data/database/turath_shop.sql`. The dump has no `CREATE DATABASE` or `USE` statement, and its internal comment refers to a database named `shop`, so the application database must be created first.
5. Verify the settings in `includes/template/connect.php`: host `localhost`, database `turath_shop`, user `root`, empty password. These defaults are for local development only.
6. Make `data/uploads/itemsPhoto/` and `data/uploads/avatars/` writable by the web server.
7. Open `http://localhost/TURATH_SHOP/` in your browser.
8. Sign up first: the dump contains no seed users or items. Choose **Seller** at signup (`GroupID = 1`) to test product creation.

## Usage

- **Buyer:** browse through the home page or the region and category menus, open a product, and add it to the cart.
- **Seller (`GroupID = 1`):** the navbar shows the add-item link; `newItem.php` accepts name, description, price, region, category, and image, with a live preview.
- **Cart and checkout:** items are kept in `$_SESSION['userCart']`; `payment.php` is a UI-only card form with no gateway, orders, or processing.
- **Guests:** items can be added without an account because the cart is session-based, but the cart page is designed around a logged-in user session.

## Database

The `turath_shop` database uses `utf8` / `utf8_general_ci` with InnoDB tables. Primary keys and indexes exist, but there are no foreign key constraints; the relations below are logical only.

| Table | Purpose |
| --- | --- |
| `users` | Accounts: `UserID`, `Username`, password, email, full name, `GroupID` (0 buyer, 1 seller) |
| `items` | Products: name, description, price, region, image, rating, category, seller |
| `categories` | Product categories (`ID`, `Name`, `Description`) |
| `region` | 13 Saudi regions (`RE_ID`, `RE_NAME`, `RE_LOCATION`) |
| `comments` | Product comments linked to an item and a user |

Logical relations:

- `items.Region` → `region.RE_ID`
- `items.Cat_ID` → `categories.ID`
- `items.User_ID` → `users.UserID`
- `comments.item_id` → `items.Item_ID`
- `comments.user_id` → `users.UserID`

Seed data covers 4 categories, 13 regions, and 3 sample comments. The `users` and `items` tables are empty.

## Known Limitations

- Passwords are stored with unsalted `sha1()` instead of `password_hash()`.
- Some SQL is built by string interpolation rather than prepared statements.
- No CSRF protection on any form.
- Seller access is not enforced server-side; `newItem.php` only checks for a session.
- Uploads are validated by file extension only.
- `newItem.php` tests an undefined `$formError` instead of `$form_errors`, so validation errors may not block insertion.
- `error_reporting(0)` hides errors in `userCart.php` and `payment.php`.
- Deprecated `FILTER_SANITIZE_STRING` is still used.
- `includes/languages/` is referenced but missing, and some profile/avatar handlers in `item_info.php` are dead code.
- No automated tests and no license file are included.

## Roadmap

- Add `orders` and `order_items` tables and persist checkout.
- Integrate a real payment provider.
- Replace SHA-1 with `password_hash()`, add CSRF tokens, and enforce roles server-side.
- Persist cart quantities, merge duplicates, and store carts per user.
- Build an admin panel for users, products, categories, and comments.
- Add i18n through `includes/languages/` and seed data for users and products.

## License

No `LICENSE` file is included. This is an educational project; contact the author before reusing or republishing any part of it.

---

**Disclaimer:** Payment is simulated. No card data is processed or stored, and the project is not intended for production use as-is.