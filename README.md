# PrintPro

**PrintPro** is a full-stack B2B commercial print order management system built with PHP, MySQL, and JavaScript. Customers can calculate dynamic print quotes, place orders, upload and approve proofs, manage credits and subscriptions, and track order progress — while administrators manage users, specs, pricing, job tickets, and analytics from a dedicated dashboard.

![PrintPro Preview](preview.png)

---

## Features

- **Authentication & Account Management** — Registration, login, profile updates, password changes, and password reset flows.
- **Dynamic Quote & Pricing Calculator** — Tiered pricing based on product type, quantity, paper material, size, and finishing options.
- **Order & Proof Workflow** — Full order lifecycle from placement and proof upload/review to approval, rejection, cancellation, and production status updates.
- **Job Ticket Generation** — Printable job tickets (`job_ticket.php`) with database logging for production tracking.
- **Client Credits & Subscriptions** — Manage subscription plans and client credit balances.
- **Admin Dashboard & Analytics** — Manage users, orders, print specs, plans, and view real-time dashboard statistics and analytics.
- **RESTful PHP API** — Modular JSON endpoints under `api/` powered by PDO prepared statements.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap, Vanilla JavaScript |
| Backend | PHP 7.4+ (PDO) |
| Database | MySQL 5.7+ |
| Architecture | RESTful JSON API + Server-rendered Dashboards |

---

## Project Structure

```text
PrintPro/
├── admin/                  # Admin panel (orders, plans, specs, users)
├── api/                    # RESTful JSON API endpoints
├── assets/                 # Stylesheets, scripts, fonts, and images
├── client/                 # Client portal entry point
├── database/               # SQL schemas, migrations, and ERD (printpro_erd.html)
├── includes/               # Shared PHP modules (auth, db, config.example, header/footer)
├── pages/                  # User-facing pages (dashboard, orders, place-order, subscription)
├── admin_dashboard.html    # Admin dashboard interface
├── client_dashboard.html   # Client dashboard interface
├── job_ticket.php          # Printable job ticket view
├── index.html              # Landing page
└── register.html           # Registration page
```

---

## Getting Started

### Prerequisites
- PHP 7.4 or higher (with `pdo_mysql` extension enabled)
- MySQL 5.7 or higher
- A local server environment such as [XAMPP](https://www.apachefriends.org/), Laragon, or WAMP

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/ymii1/PrintPro.git
   ```

2. **Place the folder in your local web root** (for example `C:/xampp/htdocs/PrintPro` on XAMPP).

3. **Set up the database:**
   - Open phpMyAdmin (or MySQL CLI) and create a database named `printpro`.
   - Import `database/printpro.sql` (and any additional migration scripts in `database/` as needed).
   - Optionally run `api/migrate_pricing.php` once in your browser to seed default pricing tiers, materials, sizes, and finishes.

4. **Configure database credentials:**
   - By default, `includes/db.php` connects to `localhost` (`db: printpro`, `user: root`, empty password).
   - For custom or production credentials, copy `includes/config.example.php` to `includes/config.php` (gitignored) and update your values — or set the `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.

5. **Open in your browser:**
   ```text
   http://localhost/PrintPro/
   ```

---

## License

This project is licensed under the [MIT License](LICENSE).
