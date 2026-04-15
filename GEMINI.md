# Hufu (虎符) - Centralized Authentication Service

Hufu is a high-performance, multi-tenant authentication and authorization center built with **PHP 8.4** and the **Webman** framework. It provides a unified identity layer for organizations and microservices, handling everything from user registration and JWT generation to complex OAuth workflows.

## 🚀 Project Overview

- **Architecture**: Multi-tenant SaaS structure (`Global -> Organization -> App`) ensuring strict data isolation.
- **Core Framework**: [Webman](https://www.workerman.net/doc/webman) - a high-performance HTTP service framework based on Workerman (resident in memory).
- **Frontend Stack**: Webman Blade Templates + Tailwind CSS + Alpine.js + Pines UI (no-build reactive views).
- **Backend Stack**: PHP 8.4, PostgreSQL 18, Redis, Eloquent ORM.
- **Key Features**:
    - **Dynamic Auth Strategies**: Apps can independently enable/configure login methods (Email, GitHub, etc.) via the Admin Dashboard.
    - **Hosted Auth Pages**: Provides ready-to-use login/register pages at `/app/{app_id}/login`.
    - **Zero-Trust Verification**: Backend-to-backend JWT verification via `/api/login/verify`.
    - **Extensible Auth**: Abstract `GeneralLoginMethod` for adding new authentication providers.

## 📂 Directory Structure

- `app/controller/`: Route handlers.
    - `admin/`: Dashboard and management logic.
    - `api/`: RESTful authentication and verification endpoints.
- `app/model/`: Eloquent ORM models (AdminUser, App, Organization, User, etc.).
- `app/service/Auth/`: Core authentication strategy implementations.
- `app/view/`: Blade templates for Admin and Frontend views.
- `config/`: Application, database, route, and middleware configurations.
- `db/`: Phinx migrations (`migrations/`) and seeds (`seeds/`).
- `public/`: Static assets.

## 🛠️ Building and Running

### Prerequisites
- PHP 8.4+
- Composer
- PostgreSQL 18
- Redis
- Docker & Docker Compose (optional but recommended)

### Setup Commands
1. **Install Dependencies**:
   ```bash
   composer install
   ```
2. **Database Migrations**:
   ```bash
   # Initialize tables
   php vendor/bin/phinx migrate -e development
   # Seed initial data (e.g., admin user)
   php vendor/bin/phinx seed:run
   ```
3. **Start the Server**:
   ```bash
   # Production mode
   php start.php start
   # Development mode (with file-watch reload)
   php start.php start -d
   ```
4. **Docker Workflow**:
   ```bash
   docker compose up -d
   ```

## 📜 Development Conventions

### Routing Boundaries
- `/api/*`: Stateless RESTful APIs.
- `/admin/*`: Management console for system administrators.
- `/app/{app_id}/*`: Public-facing authentication pages.

### Extending Authentication
To add a new login method:
1. Create a new class in `app/service/Auth/` inheriting from `app\service\Auth\GeneralLoginMethod`.
2. Implement required methods: `code()`, `name()`, `sort()`, `register()`, and `login()`.
3. The system will automatically detect the new strategy via class scanning (based on `GeneralLoginMethod` inheritance).

### Database Management
- Always use **Phinx** for database schema changes. Do not modify the database manually.
- Migration files are located in `db/migrations/`.

### Coding Standards
- Follow PSR-12 coding standards.
- Use type hinting and return types (PHP 8.4 features like property hooks or asymmetric visibility are encouraged where applicable).
- Keep controllers thin; encapsulate complex auth logic within the `Auth` service layer.
