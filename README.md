# PrintPro

**PrintPro** is a full-stack B2B commercial print order management system built with PHP, MySQL, and Vanilla JavaScript. Clients can calculate dynamic print quotes, submit artwork and review proofs, manage credits and subscriptions, and track production status — while administrators manage users, print specifications, pricing tiers, job tickets, and revenue analytics from a dedicated dashboard.

![PrintPro Preview](preview.png)

---

## Live Demo

> **Live Site:** [printproshop.onlinewebshop.net](http://printproshop.onlinewebshop.net)

Use the seeded demo accounts below to explore both portals without registering:

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@printpro.com` | `admin123` |
| **Client** | `ocean@example.com` | `client123` |

---

## Key Features

- **Role-Based Authentication & Account Management** — Session-based login, registration, profile updates, password changes, and token-based password reset flows for clients and administrators.
- **Dynamic Quote & Pricing Engine** — Real-time tiered pricing calculator (`api/calculate_quote.php`) factoring in product type, quantity breaks, paper material, size multipliers, finishing setup/per-unit fees, turnaround, and shipping.
- **End-to-End Order & Proofing Workflow** — Order submission, artwork/proof upload and client review, approval/rejection with reasons, cancellation request/approval, and production stage tracking.
- **Printable Job Tickets** — Production job ticket generator (`api/generate_ticket.php` & `job_ticket.php`) with database audit logging (see [Job Ticket Implementation](docs/JOB_TICKET_IMPLEMENTATION.md)).
- **Client Credits & Subscriptions** — Manage subscription plans, credit balances, top-ups, and credit transaction history.
- **Admin Dashboard & Analytics** — Revenue and order analytics powered by Chart.js, user management (including bulk actions and status toggles), and full CRUD for print specifications and pricing tiers.
- **Modular RESTful JSON API** — 34 PHP endpoints under `api/` using PDO prepared statements and role-based access guards.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Chart.js, Vanilla JavaScript |
| Backend | PHP 7.4+ (PDO, Session Auth) |
| Database | MySQL 8.0+ (`utf8mb4`) |
| Architecture | Single-page Dashboards + RESTful JSON API |

---

## Project Structure

```text
PrintPro/
├── api/                        # RESTful JSON API endpoints (auth, orders, quotes, specs, credits, analytics)
├── assets/
│   ├── fonts/                  # Local Sora & DM Sans variable fonts
│   ├── img/                    # Brand logo assets
│   └── js/                     # Shared client-side helpers (printpro.js)
├── database/
│   ├── printpro.sql            # Core database schema
│   └── migrations/             # Incremental SQL migration scripts
├── docs/
│   ├── JOB_TICKET_IMPLEMENTATION.md
│   └── printpro_erd.html       # Interactive Entity-Relationship Diagram
├── includes/
│   ├── auth.php                # Session & role-based auth helpers
│   ├── config.example.php      # Template for local/production DB credentials
│   └── db.php                  # Centralized PDO connection handler
├── index.html                  # Public landing page & login modal
├── register.html               # Client registration page
├── client_dashboard.html       # Client portal (quotes, orders, proofs, files, credits)
├── admin_dashboard.html        # Admin portal (analytics, orders, users, specs, tickets)
└── job_ticket.php              # Printable production job ticket view
```

---

## Getting Started

### Prerequisites

- PHP 7.4 or higher with the `pdo_mysql` extension enabled
- MySQL 5.7 / 8.0+
- A local web server such as [XAMPP](https://www.apachefriends.org/), Laragon, or WAMP (or PHP's built-in server)

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/ymii1/PrintPro.git
   ```

2. **Place the project in your web root** (for example `C:/xampp/htdocs/PrintPro` on XAMPP).

3. **Set up the database:**
   - Create a MySQL database named `printpro`.
   - Import `database/printpro.sql`.
   - Apply any needed incremental scripts in `database/migrations/` (such as `client_credits.sql` and `add_job_tickets_log.sql`).
   - Seed the default pricing tables (products, base tiers, materials, sizes, finishes) via CLI or while signed in as an admin:
     ```bash
     php api/migrate_pricing.php
     ```

4. **Configure database credentials:**
   - By default, `includes/db.php` connects to `localhost` (`db: printpro`, `user: root`, empty password).
   - For custom or production credentials, copy `includes/config.example.php` to `includes/config.php` (gitignored) and update the values — or set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` environment variables.

5. **Open in your browser:**
   ```text
   http://localhost/PrintPro/
   ```

---

## Documentation

- **Database ERD:** Open [docs/printpro_erd.html](docs/printpro_erd.html) in a browser to inspect the interactive schema diagram.
- **Job Ticket System:** See [docs/JOB_TICKET_IMPLEMENTATION.md](docs/JOB_TICKET_IMPLEMENTATION.md) for ticket generation architecture and logging details.

---

## License

This project is licensed under the [MIT License](LICENSE).
