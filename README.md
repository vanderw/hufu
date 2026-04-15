# Hufu (虎符) - Centralized Authentication Service

Hufu is a highly customizable, multi-tenant capable authentication and authorization center. It is designed to relieve organizations and downstream microservices (Apps) from the repetitive coding surrounding user registration, JWT generation, and OAuth workflows. 

Built using the ultra-fast PHP 8.4 **Webman** framework, it natively guarantees extreme concurrency throughput utilizing in-memory architecture.

## 🚀 Key Features

- **Multi-Tenant SaaS Architecture**: Seamlessly scales from the `Global Engine -> Organizations -> SaaS Apps` ensuring perfect data isolation and cryptographic bounds.
- **Dynamic Application Setup**: Every Application independently configures active login strategies and cryptographic secrets natively via the integrated **Pines UI / Alpine.js** Administrative Dashboard.
- **Hosted Reactive Authentication Screen**: Don't build login pages anymore! Direct your users to `/app/{app_id}/login`. Hufu utilizes Alpine.js + Tailwind CSS communicating implicitly to the Webman REST APIs producing instantaneous un-refreshed user verification.
- **Drop-In OAuth Integrity**: Github Identity connections are pre-configured through the `GeneralLoginMethod` inheritance structures. You can natively hook up Google, X, Apple, and Discord exceptionally fast utilizing Guzzle HTTP token swaps!
- **Zero-Trust Backend Verification**: External remote servers securely validate JWT authenticity via the `/api/login/verify` REST hook utilizing HMCA strict boundaries segregating token environments natively stopping "Token Spraying" attacks!

## 🛠️ Architecture Base
- **Core HTTP**: PHP 8.4 + Webman Application Server
- **Database**: PostgreSQL 18
- **ORM Schema**: Eloquent ORM + Robmorgan/Phinx Migrations
- **Cache**: Redis / Persistent Streams
- **Web UI Engine**: Webman Blade Templates + Tailwind CSS + Alpine.js

## 🏁 Quick Start (Docker Orchestration)

1. **Spin up Network Dependencies**
   ```bash
   docker compose up -d
   ```
2. **Execute Database Boundaries**
   ```bash
   composer install
   vendor/bin/phinx migrate -e development
   vendor/bin/phinx seed:run
   ```
3. **Launch the Core Engine**
   ```bash
   docker compose exec -T webman php start.php start
   
   # To invoke developer hot-swapping reload mode:
   # docker compose exec -T webman php start.php start -d
   ```

## 🗺️ Core Routing Structures

- **Admin Web Dashboard**: `/admin/dashboard`
  *(Complete GUI mapped to Tailwind forms handling new Tenants and App ID allocation natively hitting Postgres)*
- **Public Authenticator Node**: `/app/{app_id}/login`
  *(The user-facing AJAX front-end interface yielding cryptographic User JSON Web Tokens)*
- **REST Verify Hook**: `/api/login/verify`
  *(Internal backend POST endpoint expecting `app_id`, `app_secret`, and End-User `token` yielding explicit verified generic User models)*

## 🧱 Extension Mechanics
Extending Authentication drivers is intentionally simplified inside the `app/service/Auth` directory. Simply create an explicit Class subclassing `app\service\Auth\GeneralLoginMethod`, map its API handshake routing, and hook it dynamically!

---

> **Hufu** was engineered natively prioritizing extreme execution velocity and highly aesthetic backend interactions.
