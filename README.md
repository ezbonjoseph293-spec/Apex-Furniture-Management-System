# Apex Furniture — Commercial Order & Production Management System

A web-based management system developed for **Apex Custom Furniture & Commercial Interiors Ltd** to centralize customer management, commercial orders, inventory, production scheduling, design approvals, invoicing, payments, and business reporting.

The system replaces fragmented manual processes with a centralized platform that improves coordination between departments, tracks orders throughout their lifecycle, monitors material availability, and provides better visibility into business operations.

## 1. Project Overview

The system manages the complete commercial furniture order process, from client registration and order creation through design approval, production, quality inspection, delivery, invoicing, and payment tracking.

It provides role-based access so employees and clients can access the functions relevant to their responsibilities.

## 2. Technology Stack

- **Backend:** PHP and Laravel 13
- **Frontend:** Blade Templates, HTML, CSS, and JavaScript
- **Database:** MySQL
- **Database Management:** Laravel Eloquent ORM and Migrations
- **Authentication:** Laravel Authentication
- **File Storage:** Laravel Filesystem
- **AJAX:** JavaScript Fetch API
- **Reporting:** CSV and Excel exports, browser printing, and PDF saving

## 3. User Roles

The system supports six user roles:

| Role | Responsibilities |
|---|---|
| Administrator | Manages employees, clients, product categories, product lines, materials, production schedules, and system operations. |
| Sales Manager | Creates and manages customer orders, records specifications, tracks order progress, and manages delivery stages. |
| Designer | Accesses assigned orders, uploads design documents, and submits revisions for client approval. |
| Craftsman | Views assigned production schedules, updates production progress, and records material consumption. |
| Accountant | Generates invoices, records payments, manages outstanding balances, and issues receipts. |
| Client | Registers an account, views personal orders, reviews designs, and accesses invoices, payments, and receipts. |

## 4. Main System Modules

### Authentication and Access Control
- Secure user authentication.
- Role-based access control.
- Client self-registration.
- Employee account management.
- Account activation and deactivation.
- One-time initial administrator setup.

### Client Management
- Client registration and profiles.
- Individual and corporate client records.
- Client search and management.
- Client order history.

### Product and Category Management
- Product category management.
- Product line management.
- Product line material requirements.

### Inventory Management
- Material registration and management.
- Opening stock records.
- Stock-in and stock-out transactions.
- Material availability tracking.
- Material allocation to confirmed orders.
- Low-stock monitoring.
- Material consumption records.

### Commercial Order Management
- Order creation and management.
- Unique order numbers.
- Custom order specifications and quantities.
- Pricing and delivery deadlines.
- Order status tracking.
- Order revision history.
- Material availability checks.

### Design Management
- Designer assignment to orders.
- Design document uploads.
- Revision tracking.
- Design submission for client review.
- Client approval and rejection.
- Approved design document access.

### Production Management
- Production schedule creation.
- Craftsman assignment.
- Craftsman workload and schedule availability checks.
- Production status updates.
- Material consumption during production.
- Quality inspection workflow.
- Delivery readiness tracking.

### Financial Management
- Invoice generation from orders.
- Partial and final payments.
- Payment method tracking.
- Outstanding balance calculations.
- Payment receipts.
- Invoice and payment history.

### Client Portal
- Personal order dashboard.
- Order status tracking.
- Design document review.
- Invoice access.
- Payment history.
- Receipt access.

### Management Reports

The system provides four main reports:

1. Daily Sales Report
2. Production Pipeline Report
3. Unpaid Invoices Report
4. Monthly Revenue Report

Reports support CSV and Excel exports. Printable report pages can also be printed or saved as PDF through the browser.

## 5. System Screenshots

The following screenshots demonstrate the application's dashboards and main functional modules.

All screenshots are stored in the `docs/screenshots/` directory.

### User Dashboards

**Administrator Dashboard**

![Administrator Dashboard](docs/screenshots/admin1.jpg)

![Administrator Dashboard - Additional View](docs/screenshots/admin1.1.jpg)

**Sales Manager Dashboard**

![Sales Manager Dashboard](docs/screenshots/sales-manager1.jpg)

![Sales Manager Dashboard - Additional View](docs/screenshots/sales-manager1.1.jpg)

**Designer Dashboard**

![Designer Dashboard](docs/screenshots/designer.jpg)

**Craftsman Dashboard**

![Craftsman Dashboard](docs/screenshots/craftsman1.jpg)

![Craftsman Dashboard - Additional View](docs/screenshots/craftsman1.1.jpg)

**Accountant Dashboard**

![Accountant Dashboard](docs/screenshots/accountant1.jpg)

![Accountant Dashboard - Additional View](docs/screenshots/accountant1.1.jpg)

**Client Dashboard**

![Client Dashboard](docs/screenshots/client1.jpg)

![Client Dashboard - Additional View](docs/screenshots/client1.1.jpg)

### Main System Modules

**Inventory Management**

![Inventory Management](docs/screenshots/inventoryManagement.jpg)

**Order Management**

![Order Management](docs/screenshots/order-management.jpg)

**Management Reports**

![Management Reports](docs/screenshots/reports.jpg)

## 6. Installation and Setup

### Prerequisites

Ensure the following are installed:

- PHP 8.3 or later, compatible with the installed Laravel version.
- Composer.
- MySQL.
- A local development environment such as XAMPP.
- Node.js and npm, if frontend dependencies need to be installed.

### Step 1: Clone the Repository

```bash
git clone https://github.com/ezbonjoseph293-spec/Apex-Furniture-Management-System.git
cd Apex-Furniture-Management-System
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Configure Environment Variables

Copy the example environment file.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux/macOS:**

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Update the database configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apex_furniture
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the database credentials to match your local MySQL configuration.

### Step 4: Configure Administrator Setup

Add a private administrator setup key to `.env`:

```env
APEX_ADMIN_SETUP_KEY=your-long-random-secret
```

Ensure `config/services.php` reads this value through environment configuration.

Never commit the actual `.env` file or administrator setup key to version control.

### Step 5: Create the Database

Create a MySQL database named:

```text
apex_furniture
```

### Step 6: Run Database Migrations

Run the migrations to create the required database tables:

```bash
php artisan migrate
```

### Step 7: Seed the Database (Optional)

The project includes a default database seeder that creates one basic test user account.

Run:

```bash
php artisan db:seed
```

The default test account is:

| Field | Value |
|---|---|
| Name | Test User |
| Email | test@example.com |
| Password | password |
| Role | client |

**Important:**
- The password is securely hashed before being stored.
- The account uses the default client role.
- The seeder does not create a corresponding client profile or sample business records.
- This account is intended for basic development and testing, not production use.
- The initial administrator account must be created separately through the initial administrator setup page.

### Step 8: Create the Storage Link

```bash
php artisan storage:link
```

This allows uploaded design documents to be accessed through Laravel's public storage disk.

### Step 9: Start the Development Server

```bash
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

## 7. Initial Administrator Account

On a fresh installation, open:

```text
http://127.0.0.1:8000/initial-admin-setup
```

Enter the administrator details and the setup key configured in `.env`.

The initial administrator setup becomes unavailable once an administrator account exists.

## 8. Testing

Run the automated test suite using:

```bash
php artisan test
```

The project also includes manually tested workflows covering:

- Authentication and role-based access.
- Client and employee management.
- Inventory transactions and material allocation.
- Commercial order creation and status transitions.
- Designer assignments and design approval.
- Craftsman production updates and material consumption.
- Invoice generation and partial/final payments.
- Client access restrictions.
- Report generation and exports.

## 9. Important Security Notes

- Keep `.env` private and never commit it to GitHub.
- Use a strong, private administrator setup key.
- Do not expose database credentials or application secrets.
- Use appropriate file permissions for uploaded documents.
- Set `APP_DEBUG=false` in production.
- Configure production database credentials separately from local development settings.

## 10. Useful Laravel Commands

| Command | Purpose |
|---|---|
| `php artisan serve` | Starts the local development server. |
| `php artisan migrate` | Runs outstanding database migrations. |
| `php artisan migrate:status` | Displays migration status. |
| `php artisan db:seed` | Runs the database seeder. |
| `php artisan storage:link` | Creates the public storage link. |
| `php artisan route:list` | Lists registered application routes. |
| `php artisan test` | Runs automated tests. |
| `php artisan config:clear` | Clears cached configuration. |
| `php artisan cache:clear` | Clears application cache. |

## 11. Repository

**GitHub:** https://github.com/ezbonjoseph293-spec/Apex-Furniture-Management-System

**Branch:** `main`

---

**Apex Custom Furniture & Commercial Interiors Ltd**

*Commercial Order & Production Management System*