# N5Deal Marketplace Prototype

A marketplace prototype for M&A opportunities and financial assets.

**Stack:** Laravel 13, Vue 3, SQLite, Tailwind CSS, Docker.

---

## Getting Started

**Requirements:** [Docker](https://docs.docker.com/get-docker/) and [Docker Compose](https://docs.docker.com/compose/install/).

### 1. Clone the repository

Clone the project from GitHub:

```bash
git clone https://github.com/Ortemki/marketplace_prototype.git
```

Enter the project directory:

```bash
cd marketplace_prototype
```

### 2. Environment setup

Create a local `.env` file from the example (preconfigured for Docker + SQLite):

```bash
cp .env.example .env
```

Create the SQLite database file (if it does not exist yet):

```bash
touch database/database.sqlite
```

### 3. Build the Docker image

Build the application image (PHP, Composer, Node.js — **without starting the server**):

```bash
docker compose build
```

### 4. Install dependencies and initialize the app

Run each command in a **one-off container**. These commands install dependencies and prepare the app, then exit — the web server is **not** started yet.

Install PHP dependencies:

```bash
docker compose run --rm app composer install
```

Install JS dependencies:

```bash
docker compose run --rm app npm install
```

Generate `APP_KEY`:

```bash
docker compose run --rm app php artisan key:generate
```

Create database tables and seed demo data:

```bash
docker compose run --rm app php artisan migrate --seed
```

Build frontend assets:

```bash
docker compose run --rm app npm run build
```

### 5. Start the application

Now start the container with the Laravel server:

```bash
docker compose up -d
```

The app will be available at **http://localhost:8085**.

If an old container with the same name already exists, remove it first:

```bash
docker rm -f n5deal-app
```

### 6. Verify

Open in your browser: **http://localhost:8085**

Demo accounts (password for all: `1111`):

| Role | Email |
|------|-------|
| Platform Manager | `manager@mail.com` |
| Seller | `seller@mail.com` |
| Buyer | `buyer@mail.com` |

---

## Core Functionality

The project implements three roles, each with its own UI and access permissions.

### Buyer

- **Profile** — edit bio, investment interests (categories), and budgets in multiple currencies.
- **Asset catalog** — browse available listings with pagination.
- **Search and filters** — by title, country, category, status, currency, and price range.
- **Asset page** — detailed listing information.
- **Recommendations** — asset suggestions based on the buyer profile categories.
- **Contact seller** — send a message about a specific asset.
- **Purchase asset** — simulated transaction with buyer balance validation.
- **Messages** — inbox with conversations grouped by asset and participant.

**Routes:** `/buyer`, `/buyer/profile`, `/buyer/assets/{slug}`, `/buyer/recommendations`, `/buyer/messages`

### Seller

- **Profile** — edit company name and description.
- **Publish asset** — create a new listing via a form.
- **Own assets** — view published listings.
- **Buyer directory** — browse buyer profiles.
- **Search and filter buyers** — by name and interest categories.
- **Contact buyer** — send a message to a buyer.
- **Messages** — inbox with conversations about assets.

**Routes:** `/seller`, `/seller/buyers`, `/seller/messages`

### Platform Manager

- **Platform overview** — manager home page.
- **Users** — view buyers and sellers in a list and on detail pages.
- **Search and filter users** — by name, role, and status.
- **User moderation** — suspend and activate participants.
- **Assets** — view all listings, including hidden ones.
- **Search and filter assets** — by title, seller, category, visibility status, and more.
- **Asset moderation** — hide listings or restore them to the catalog.

**Routes:** `/manager`, `/manager/users`, `/manager/users/{id}`, `/manager/assets`

### General

- **Registration and login** — buyers and sellers register themselves; the manager account is created via seeder.
- **Role-based authorization** — custom RBAC (1 user = 1 role, permission checks).
- **State persistence** — data stored in SQLite; session survives page refresh.
- **Localization** — UI available in English and German (EN / DE).

---

## About the Implementation

Building this prototype took **approximately 9 hours**:

- **~2 hours** — architecture planning, database design, and core user flows.
- **~7 hours** — backend/API, UI components, seeders, and feature tests.

Within the time constraints of the assignment, I tried to apply approaches I typically use in production projects, while keeping the prototype appropriately simple.

### Architectural decisions included

- **RBAC via permissions** — feature access is checked by permission slugs, not directly by role.
- **Route separation** — dedicated files for auth, buyer, seller, and manager (`routes/api/v1/roles/...`) to make the API easier to extend.
- **Dependency Injection** — controllers receive services and query classes via the constructor, without direct queries in the controller layer.
- **Partial DDD approach** — Form Request → DTO → Eloquent Service → API Resource; business logic is not concentrated in controllers.
- **Normalized data model** — separate lookup tables, pivot tables, money stored in minor units (cents).
- **Thin controllers + typed code** — `declare(strict_types=1)`, dedicated request/resource classes.
- **MPA + Vue islands** — Laravel serves pages; Vue handles interactive parts without full SPA overhead.
- **Feature tests** — core auth, permission, and role-based CRUD scenarios are covered.
- **Localization and edge cases** — EN/DE, suspended users, hidden/unvalidated assets, balance checks on purchase.

### Prototype vs production context

This repository is a **focused test assignment**: the goal was to deliver a working product, thoughtful technical decisions, and the ability to ship functionality quickly.

In commercial projects, I typically work **more deeply and thoroughly**, with emphasis on:

- **Maintainable architecture** — clear layers, consistent patterns, predictable code structure;
- **Detailed implementation** — full coverage of business rules, edge cases, and error scenarios;
- **Quality testing** — unit/feature/integration tests, CI, regression checks before release;
- **Production-ready delivery** — code review, monitoring, deploy pipeline, team documentation.

Here, I deliberately **focused on the product essentials** — three roles, key user flows, and a technical foundation that can be extended further. This is a condensed version of my approach, not the upper limit of how I build systems in real-world projects.

---

## Useful commands

Stop the container:

```bash
docker compose down
```

Restart the container:

```bash
docker compose restart
```

View logs:

```bash
docker compose logs -f
```

Run tests:

```bash
docker exec n5deal-app php artisan test
```

Recreate the database and demo data from scratch:

```bash
docker exec n5deal-app php artisan migrate:fresh --seed
```

---

## Frontend development (optional)

If you need hot reload while working on Vue components, run the Vite dev server in a second terminal (port 5173):

```bash
docker exec -it n5deal-app npm run dev
```
