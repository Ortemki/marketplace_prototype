
## 🏗️ Core Architecture & Conventions

### 1. Frontend Approach (MPA with Vue)
- **Architecture:** Multi-Page Application (MPA). Laravel handles standard routing and renders Blade templates (`.blade.php`).
- **Vue Integration:** Vue 3 components will be mounted onto specific Blade views for interactive elements or full-page renders. 

### 2. API Response Structure
- **Flat Responses:** Disable the default Eloquent Resource `data` wrapper globally (`JsonResource::withoutWrapping()`). Single records should return flat objects.
- **Custom Pagination Format:** DO NOT use standard Laravel pagination wrapping (`data`, `links`, `meta`). Paginated responses MUST be formatted as a custom object containing the resource name as a key and a `pagination` object.
  - Example: `{ "users": [...], "pagination": { "current_page": 1, "last_page": 5, "total": 50 } }`.
  - **Implementation:** Create a custom `ResourceCollection` base class to override the `toArray()` method to enforce this structure.
- **HTTP Statuses:** Do not duplicate status codes in the response body. Rely strictly on HTTP headers.

### 3. Global Exception Handling & Database Errors
- **DO NOT** clutter controllers with `try-catch` blocks for DB queries.
- **Global Handler:** Utilize Laravel's built-in global exception handler in `bootstrap/app.php`.
- **Strict 503 Rule:** The user MUST NEVER see a 500 error. When `APP_DEBUG=false`, catch all unhandled database/server exceptions and forcefully return a **503 Service Unavailable** JSON response with a localized error message.
- **Development Mode:** When `APP_DEBUG=true`, append the actual exception message and stack trace to the 503 response for debugging.

### 4. Internationalization (i18n)
- **Languages:** English (default, `en`) and German (`de`).
- **Mechanism:** Create a `SetLocale` Middleware that reads the `Accept-Language` HTTP header from API requests and sets `App::setLocale()`.
- **Error Messages:** All validation and custom error messages must utilize Laravel's localization files (`lang/` directory).

### 5. Route Separation
- **Modularity:** Do not dump all routes into a single file.
- **Structure:** Split routes logically by role/domain in `bootstrap/app.php`. Create separate files (e.g., `routes/api/buyer.php`, `routes/api/seller.php`, `routes/api/manager.php`).



# N5Deal Marketplace Prototype — AI Developer Guidelines

## 📌 Context & Objectives
This is a small, working marketplace prototype for M&A opportunities and financial assets. 
**Goal:** Deliver a high-quality full-stack application demonstrating product thinking, clean database architecture, and custom authorization within a 24-hour limit.
**Tech Stack:** Laravel 11 (Backend/API), Vue 3 (Composition API), SQLite, Docker, Tailwind CSS.

## 🤖 General Rules for AI (Cursor)
1. **Write Clean, Production-Ready Code:** Avoid unnecessary comments. Use strict typing where applicable.
2. **Architecture:** Use Laravel as a robust backend and Vue 3 as the reactive frontend. 
3. **UI/UX:** Use Tailwind CSS. Visually align with the provided N5Deal screenshots (clean white/gray backgrounds, blue primary buttons, rounded cards).
4. **State Management:** Ensure application state persists after refresh.
5. **No Hallucinations:** Stick to the defined database schema. If a new column is needed, propose a migration first.

---

## 🔐 Custom Authorization System
**DO NOT USE third-party packages like `spatie/laravel-permission`.**
We will implement a simple, custom Role-Based Access Control (RBAC):
- **Rule:** 1 User = 1 Role.
- **Implementation:** Create a single `CheckPermission` middleware that accepts a permission slug.
- **Logic:** If `auth()->user()->role->permissions->contains('slug', $permission)` is false, abort with 403 or redirect.

---

## 🗄️ Database Schema & Architecture

### Architectural Rules
- **Strict Normalization:** No JSON arrays for relations. Use pivot tables.
- **Money:** Stored as integers (cents/minor units) to prevent float precision issues.

### 1. Core Users & Permissions
- **`roles`**: `id`, `name`, `slug`.
- **`permissions`**: `id`, `name`, `slug`.
- **`permission_role`** (Pivot): `role_id`, `permission_id`.
- **`users`**: `id`, `role_id` (FK), `name`, `email`, `password`, `status` (active/suspended), `timestamps`.

### 2. User Profiles
- **`buyer_profiles`**: `id`, `user_id` (FK), `bio`, `min_budget_cents` (integer), `max_budget_cents` (integer), `timestamps`.
- **`seller_profiles`**: `id`, `user_id` (FK), `company_name`, `description`, `timestamps`.

### 3. Dictionaries (Lookup Tables)
- **`currencies`**: `id`, `code` (e.g., EUR, USD), `symbol` (€, $).
- **`categories`**: `id`, `name` (e.g., Fintech, Bank).
- **`features`**: `id`, `name` (e.g., SWIFT, Crypto Assets).
- **`license_types`**: `id`, `name` (e.g., FSP, EMI).
- **`asset_statuses`**: `id`, `name` (e.g., Active, Not active).

### 4. Pivot Tables for Many-to-Many Relations
- **`buyer_category`**: `buyer_profile_id`, `category_id`.
- **`asset_feature`**: `asset_id`, `feature_id`.

### 5. Assets (Listings)
- **`assets`**: 
  - `id`, `seller_id` (FK -> users.id)
  - `title` (string)
  - `country_code` (string, 2 chars)
  - `category_id` (FK -> categories.id)
  - `license_type_id` (FK -> license_types.id)
  - `asset_status_id` (FK -> asset_statuses.id)
  - `asking_price_cents` (integer)
  - `currency_id` (FK -> currencies.id)
  - `employees_count` (string)
  - `year_of_issue` (integer)
  - `regulatory_body` (string)
  - `description` (text)
  - `is_validated` (boolean, default: false)
  - `is_visible` (boolean, default: true)
  - `views` (integer, default: 0)
  - `timestamps`

### 6. Messages (Internal Contact)
- **`messages`**: `id`, `sender_id`, `receiver_id`, `asset_id` (nullable), `content` (text), `timestamps`.

---

## 🚀 Implementation Roadmap (Step-by-Step)

### Phase 1: Foundation & Seeding (Demo Data)
- [ ] Create Migrations based on the schema above.
- [ ] Create Eloquent Models with proper relationships.
- [ ] Create Custom Middleware (`CheckPermission`).
- [ ] Create `DatabaseSeeder` to populate Roles, Permissions, Dictionaries, and Demo Users/Assets.

### Phase 2: Frontend Foundation
- [ ] Setup Vue Router and basic layout (Navbar, Footer).
- [ ] Implement a basic Auth / Role Switcher for demo purposes.

### Phase 3: Features
- [ ] **Assets Listing:** UI matching N5Deal, fetch data via API, implement filters.
- [ ] **Asset Creation (Seller):** Form to publish a new asset.
- [ ] **Buyers Directory:** Listing of buyer profiles with category filters.
- [ ] **Messaging:** Simple UI to send a message regarding an asset.
- [ ] **Manager Dashboard:** Table to view users and suspend them, or hide assets.




## 🚀 Implementation Roadmap (Step-by-Step)

### Phase 1: Database Architecture & Realistic Seeding
**Context:** The application must be populated with highly realistic, production-like M&A data from the very beginning. Avoid generic "Lorem Ipsum" for critical business fields.

**Tasks:**
- [ ] **Migrations & Models:** Implement the normalized schema exactly as defined in the "Database Schema" section.
- [ ] **Static Dictionaries Seeding:** Hardcode real, verified values for lookup tables:
  - *Categories:* Fintech, Bank, Payment, EMI, Crypto.
  - *Licenses:* FSP, EMI, Banking License, CASP.
  - *Currencies:* EUR, USD, GBP.
- [ ] **Factories (Boundary Testing):** Configure Laravel Factories to explicitly generate edge-case scenarios:
  - *Prices:* Include both minimum viable prices (e.g., small assets at 5,000 EUR) and massive enterprise values (e.g., 150,000,000 EUR) to test UI formatting.
  - *Content Length:* Include assets with extremely long titles/descriptions and ones with the bare minimum character counts.
  - *Statuses:* Ensure a varied mix of `active`/`suspended` users and `visible`/`hidden`, `validated` assets.
- [ ] **Realistic Data Generation:** Use predefined arrays within the Seeder or specific Faker configurations to generate realistic listing titles (e.g., "Operational EMI in Lithuania with SEPA", "South African FSP Category I") and realistic investment interests for Buyer Profiles.
- [ ] **Main Seeder Execution:** Create a `DatabaseSeeder` that gracefully orchestrates the creation of Roles, Dictionaries, 1 Platform Manager, 5 Sellers, 5 Buyers, and at least 20 highly realistic Assets.

### 6. API & Controller Standards (Strict Pattern)
**Context:** All API endpoints must follow a strict, unified flow using Dependency Injection (DI). Controllers must remain "thin" and only orchestrate the flow.

**Rules for AI:**
- **Strict Typing:** You MUST use strict type hinting for all method parameters, properties, and return types across the entire application.
- **Custom Form Requests:** Inject custom `FormRequest` classes into Controller methods for validation. 
  - *Never* use `request()->all()` or `request()->validated()` in the controller.
  - The FormRequest class MUST contain explicit `get*()` methods to return validated data.
  - For complex data payloads, the FormRequest should map the validated data into a Data Transfer Object (DTO) and return the DTO.
- **Data Access Layer:** DO NOT write direct Eloquent queries (e.g., `User::where(...)`) inside Controllers. 
  - Inject dedicated Eloquent Service/Query classes (or Repositories) into the Controller via DI. 
  - All database interactions must be encapsulated within these classes.
- **Custom API Resources:** Controllers MUST always return a dedicated, custom Eloquent `JsonResource` class (e.g., `AssetDetailResource`) to strictly format the output structure.
- **404 Error Handling (Not Found):** 
  - Data access classes should use `findOrFail()` or explicitly throw exceptions when a requested ID does not exist.
  - Configure the global exception handler (`bootstrap/app.php`) to catch `ModelNotFoundException` and automatically return a properly formatted `404 Not Found` JSON response, bypassing the generic 503 error rule.


  ### Phase 4: Buyer Functionality
**Context:** The Buyer is looking for assets to acquire. They need to set up their investment profile and search for relevant listings.

**Tasks:**
- [ ] **Buyer Profile Management:**
  - Create `UpdateBuyerProfileRequest` (with strict validation) and `BuyerProfileDTO`.
  - Create `BuyerProfileResource`.
  - API: `PUT /api/buyer/profile` (handled by a dedicated Eloquent Service).
  - UI: Vue component for the Buyer to describe their `investment_interests`, select `preferred_categories`, and set budget ranges.
- [ ] **Browse & Filter Assets:**
  - Create `GetAssetsRequest` (validates filter parameters: country, price min/max, categories, status).
  - API: `GET /api/buyer/assets` returning a paginated custom resource collection of `AssetResource`.
  - UI: Vue listing grid replicating the N5Deal visual reference. Implement dynamic filtering via Axios.
- [ ] **Contact Seller:**
  - API: `POST /api/buyer/messages` to send an inquiry about a specific asset.
  - UI: "Contact Seller" modal on the asset card.

### Phase 5: Seller Functionality
**Context:** The Seller wants to list their business/license and actively find potential buyers based on their profiles.

**Tasks:**
- [ ] **Publish Asset:**
  - Create `StoreAssetRequest` (validates title, price, category, license type, etc.) and `AssetDTO`.
  - API: `POST /api/seller/assets`.
  - UI: Vue form for creating an asset listing. Include dropdowns populated from the static dictionary endpoints.
- [ ] **Browse & Filter Buyers:**
  - Create `GetBuyersRequest` (validates filters like category, min budget).
  - API: `GET /api/seller/buyers` returning a custom paginated collection of `BuyerProfileResource`.
  - UI: Vue directory listing all active buyers and their stated acquisition interests.
- [ ] **Contact Buyer:**
  - API: `POST /api/seller/messages`.
  - UI: "Message Buyer" modal on the buyer profile card.

### Phase 6: Platform Manager Functionality
**Context:** The Platform Manager oversees the marketplace, ensuring quality and compliance. They need global visibility and moderation tools.

**Tasks:**
- [ ] **Global Dashboard (Read-Only Views):**
  - API: `GET /api/manager/assets` and `GET /api/manager/users` (with full visibility, ignoring standard scoping like `is_visible`).
  - UI: Vue data tables/lists to quickly scan all platform activity.
- [ ] **User Moderation:**
  - API: `PATCH /api/manager/users/{id}/status` (toggles `active` / `suspended`). Throw a 404 if the user ID does not exist.
  - UI: "Suspend/Activate" action buttons in the users table.
- [ ] **Asset Moderation:**
  - API: `PATCH /api/manager/assets/{id}/visibility` (hides/shows asset) and `PATCH /api/manager/assets/{id}/validate` (adds the green "Validated" checkmark).
  - UI: Action toggles on the asset cards/table for the manager.