# PharmaFEFO

**PharmaFEFO** is a simple stock management web application for pharmacies.
Its main goal is to apply the **FEFO rule** — *First Expired, First Out*: when a
product goes out of stock, the system automatically picks the batch (lot) whose
expiry date is the **nearest** (and not expired).

It is written in **pure PHP 8**, with **MySQL**, **PDO** and a clean, simple
**MVC** structure (no framework). The code is intentionally beginner-friendly
and heavily commented.

---

## Features

- **Authentication** with PHP sessions (every page is protected).
- **Roles**:
  - **Preparateur**: add products, create batches, record stock entries (IN) and exits (OUT).
  - **Pharmacien**: view expiry alerts, filter critical products, manage supplier returns.
  - **Admin**: manage users, manage products, generate loss reports, view dashboard.
- **FEFO logic**: stock exits automatically consume the batch with the nearest expiry date.
- **Expiry alerts** with color badges:
  - 🟢 **Green** — plenty of time left
  - 🟠 **Orange** — less than 90 days
  - 🔴 **Red** — less than 30 days
  - ⚫ **Expired** — date already passed
- **Dashboard** with statistics cards: total products, total batches, expired
  batches, critical batches and monthly losses.
- Modern, responsive UI (Bootstrap 5) with a sidebar, top bar, cards, tables,
  search bars and filters.

---

## Tech stack

- PHP 8+ (no framework)
- MySQL / MariaDB
- PDO with prepared statements
- Bootstrap 5 + Bootstrap Icons (from a CDN)

---

## Project structure

```
pharmafefo/
├── config/
│   └── database.php          # PDO connection (the only DB config place)
├── database/
│   ├── schema.sql            # MySQL schema (tables + relationships)
│   └── seed.sql              # Sample data (users, products, batches...)
├── public/
│   ├── index.php             # Front controller (router + helpers + autoloader)
│   ├── .htaccess             # Clean URLs for Apache
│   ├── css/style.css         # Custom styles
│   └── js/app.js             # Small JS helpers
├── src/
│   ├── Controller/           # Controllers (call repositories, load views)
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── StockController.php
│   │   ├── AlertController.php
│   │   └── UserController.php
│   ├── Entity/               # Entities (properties + getters/setters only)
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── StockBatch.php
│   │   ├── StockMovement.php
│   │   ├── Alert.php
│   │   ├── ReturnProduct.php
│   │   └── LossReport.php
│   ├── Repository/           # Repositories (ALL SQL lives here)
│   │   ├── UserRepository.php
│   │   ├── ProductRepository.php
│   │   ├── StockBatchRepository.php   # contains getFEFOBatch()
│   │   ├── StockMovementRepository.php
│   │   └── AlertRepository.php
│   └── Enum/
│       ├── Role.php
│       └── BatchStatus.php
└── templates/                # Views (HTML only, no SQL)
    ├── layout/ (header.php, footer.php)
    ├── auth/   (login.php)
    ├── dashboard/ (index.php, loss_reports.php)
    ├── products/  (index.php, create.php, edit.php)
    ├── stock/     (index.php, create_batch.php, entry.php, exit.php, movements.php)
    ├── alerts/    (index.php, returns.php)
    ├── users/     (index.php, create.php, edit.php)
    └── errors/    (not_found.php, forbidden.php)
```

### MVC rules respected

- **No SQL in views.** Views only print data.
- **No HTML in controllers.** Controllers call repositories and load a view.
- **Repositories contain all SQL** (PDO prepared statements).
- **Entities** contain only properties, getters and setters.

---

## Installation

### 1. Requirements

- PHP 8.0 or higher (`php -v`)
- MySQL or MariaDB

### 2. Create the database

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

This creates a database named `pharmafefo`, all the tables, and demo data.

### 3. Configure the connection

The app reads the database settings from environment variables, with sensible
local defaults (`127.0.0.1`, user `root`, empty password, database `pharmafefo`).

To override them, copy `.env.example` to `.env` and edit it:

```bash
cp .env.example .env
```

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=pharmafefo
DB_USER=root
DB_PASS=your_password
```

### 4. Run the app

Using the built-in PHP server (easiest for development):

```bash
php -S localhost:8000 -t public public/index.php
```

Then open <http://localhost:8000> in your browser.

> On Apache, point the document root to the `public/` folder; the included
> `.htaccess` enables the clean URLs.

---

## Demo accounts

All demo accounts use the password **`password123`**.

| Role        | Email                        |
|-------------|------------------------------|
| Admin       | `admin@pharmafefo.com`       |
| Pharmacien  | `pharmacien@pharmafefo.com`  |
| Preparateur | `preparateur@pharmafefo.com` |

---

## How the FEFO rule works

The core method is `getFEFOBatch()` in
`src/Repository/StockBatchRepository.php`:

```sql
SELECT * FROM stock_batches
WHERE product_id = :product_id
  AND quantity > 0
  AND expiry_date >= CURDATE()   -- not expired
  AND status = 'ACTIVE'
ORDER BY expiry_date ASC          -- nearest expiry first
LIMIT 1;
```

When a stock **exit (OUT)** is recorded (`StockController::storeExit`):

1. The FEFO batch is selected automatically.
2. Its quantity is reduced.
3. If one batch is not enough, the next FEFO batch is used, and so on.
4. A `stock_movements` row is recorded for each batch touched.

---

## Database tables

`users`, `products`, `stock_batches`, `stock_movements`, `alerts`, `returns`,
`loss_reports`.

Relationships:

- Product **1 — N** StockBatch
- StockBatch **1 — N** StockMovement
- User **1 — N** StockMovement
- StockBatch **1 — N** Alert
- StockBatch **1 — N** Return
- StockBatch **1 — N** LossReport

---

## License

Educational project — free to use and modify.
