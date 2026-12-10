# Multi-Tenant SaaS Backend (Laravel)

The foundation of a multi-tenant SaaS backend built with **Laravel 12**. Each company (tenant) shares one database, while its data stays isolated through a `tenant_id` on every business table and a global query scope.

> **Status: in progress.** Tenant registration and the tenant-isolation layer are built. Customer, invoice and payment features are next (see the Planned section below).

---

## ✅ What's Built

- **Tenant registration**: `POST /api/tenant/register` creates a company and its first admin user in a single database transaction
- **Single-database multi-tenancy**:
  - `tenant_id` foreign key on users, customers, invoices and payments
  - `TenantScope` middleware resolves the signed-in user's tenant on each request
  - `BaseModel` adds a global scope so tenant models (Customer, Invoice, Payment) only ever query the active tenant's rows
- **Roles & permissions** via Spatie Laravel Permission: the seeder creates `super-admin`, `tenant-admin` and `staff`, and each company's first user becomes `tenant-admin`
- **API authentication** package installed (Laravel Sanctum)

---

## 🛠️ Tech Stack

| Layer          | Technology                  |
|----------------|-----------------------------|
| Framework      | Laravel 12                  |
| Language       | PHP 8.2+                    |
| Database       | MySQL                       |
| Authentication | Laravel Sanctum             |
| Authorization  | Spatie Laravel Permission   |

---

## 🏗️ Architecture

```
Request → auth:sanctum → TenantScope middleware (binds tenant_id)
        → Controller → Model extending BaseModel
        → global scope adds: WHERE tenant_id = <active tenant>
```

Each tenant's data is isolated automatically, so controllers don't need to filter by tenant themselves.

---

## ⚙️ Installation

```bash
git clone https://github.com/MwagaJr/saas-platform.git
cd saas-platform
composer install
cp .env.example .env
php artisan key:generate
```

Set the database credentials in `.env`, then:

```bash
php artisan migrate --seed    # --seed creates the roles: super-admin, tenant-admin, staff
php artisan serve
```

---

## 🔌 Endpoints

| Method | Endpoint               | Description |
|--------|------------------------|-------------|
| POST   | `/api/tenant/register` | Body: `company_name`, `name`, `email`, `password` → creates the tenant and its admin user |

---

## 🧭 Planned

- Login / logout endpoints that issue Sanctum tokens
- Customer CRUD (controller scaffolded) scoped to the active tenant
- Invoices and payments with amounts, statuses and due dates
- Subscription plans and Stripe billing
- Activity logging, API rate limiting and Swagger documentation
- Feature tests that prove tenants can't see each other's data

---

## 📌 Author

Alex Mwaga, Full-Stack Developer (Laravel, React, Angular, Spring Boot)
📧 alexmwaga17@gmail.com
