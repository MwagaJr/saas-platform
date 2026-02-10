# 🚀 Laravel 11 Multi-Tenant SaaS Backend

A scalable **Multi-Tenant SaaS Platform Backend** built with **Laravel 11**, designed for modern subscription-based applications. This project demonstrates enterprise-grade architecture including tenant isolation, role-based access control, API authentication, and billing readiness.

---

## 📌 Features

✅ Multi-Tenant Architecture (Single Database, Tenant Isolation)  
✅ Laravel 11 REST API  
✅ Authentication with Sanctum  
✅ Role & Permission Management  
✅ Subscription & Plan Management  
✅ Secure API Endpoints  
✅ Activity Logging  
✅ API Rate Limiting  
✅ Swagger API Documentation  
✅ Scalable Clean Architecture  
✅ Stripe Billing Ready  

---

## 🏗️ Architecture

This system uses **Single Database Multi-Tenancy**:

- Each tenant (company/organization) has isolated data
- All core tables include `tenant_id`
- Global query scopes ensure automatic data separation
- Middleware resolves active tenant per request

This approach provides high performance and easier maintenance.

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|------------|
| Framework | Laravel 11 |
| Language | PHP 8.2+ |
| Database | MySQL |
| Authentication | Laravel Sanctum |
| Authorization | Spatie Permissions |
| API Docs | Swagger (L5-Swagger) |
| Cache / Queue | Redis |
| Billing | Stripe (Optional) |

---

## 📁 Project Structure

saas-backend/
├── app/
│ ├── Http/
│ ├── Models/
│ ├── Services/
│ ├── Traits/
│ └── Repositories/
├── routes/
│ └── api.php
├── database/
│ └── migrations/
├── docs/
└── README.md

---

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/saas-backend.git
cd saas-backend

2. Install Dependencies
composer install

3. Configure Environment
cp .env.example .env
php artisan key:generate


Edit .env file:

DB_DATABASE=saas_db
DB_USERNAME=root
DB_PASSWORD=

4. Run Migrations
php artisan migrate

5. Install Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

6. Start Server
php artisan serve


Server will run at:

http://127.0.0.1:8000

🔐 Authentication

This system uses Laravel Sanctum for API authentication.

Login Flow

User registers under a tenant

User logs in

API token is generated

Token is used in headers:

Authorization: Bearer YOUR_TOKEN

🏢 Multi-Tenancy Implementation

Tenant model represents organizations

tenant_id is attached to user and business data

TenantMiddleware identifies active tenant

TenantScope filters all tenant data automatically


