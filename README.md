# CargoTrace &middot; Global Shipment Visibility & Tracking Platform

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP 8.3 / 8.4](https://img.shields.io/badge/PHP-8.3%2B%20%7C%208.4-777BB4?style=flat&logo=php)](https://php.net)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS-v4.0-38B2AC?style=flat&logo=tailwind-css)](https://tailwindcss.com)
[![Tests Passing](https://img.shields.io/badge/Tests-136%20Passed-10B981?style=flat&logo=checkmarx)](https://phpunit.de)
[![API Sanctum](https://img.shields.io/badge/API-Laravel%20Sanctum-blue?style=flat)](https://laravel.com/docs/sanctum)
[![Leaflet.js](https://img.shields.io/badge/Map-Leaflet.js%20%2B%20Esri%2FOSM-199900?style=flat&logo=leaflet)](https://leafletjs.com)
[![Deployed on Vercel](https://img.shields.io/badge/Live-Vercel%20Production-000000?style=flat&logo=vercel)](https://cargo-trace-kappa.vercel.app)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

> **UAS Web Programming 2 &middot; Final Portfolio Project**  
> An enterprise-grade, full-stack logistics visibility platform built with **PHP 8.3/8.4**, **Laravel 12**, **MySQL 8 / SQLite**, **Tailwind CSS v4**, **Vanilla JavaScript (Fetch API)**, **Leaflet.js**, and **Chart.js**.

**Live Production URL:** [https://cargo-trace-kappa.vercel.app](https://cargo-trace-kappa.vercel.app) (pre-seeded demo accounts are listed in [Section 7](#7-demo-accounts--documented-credentials)).

---

## 1. Problem Statement & Solution

### The Logistics Visibility Problem
Global supply chains suffer from fragmented milestone updates, opaque delay classifications, and lack of real-time situational awareness. When maritime container ships transit complex intercontinental corridors (such as Southeast Asia to Northern Europe), consignees frequently experience unannounced port detentions, customs holds, and unpredictable arrival delays without actionable tracking data or meteorological context.

### The CargoTrace Solution
**CargoTrace** is a portfolio-grade container tracking and visibility platform engineered following modern clean architecture and service-layer separation. It delivers:
- **Strict Role-Based Multi-Tenancy**: Dedicated, server-enforced portals for Platform Administrators, Logistics Operators, and Consignee Customers.
- **Finite State Machine (FSM) Lifecycle**: Deterministic status transitions (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`), strictly preventing illegal jumps and locking terminal states.
- **Configurable ETA & Delay Rules**: Automated detection and classification of delays (`ON_TIME`, `LOW`, `MEDIUM`, `HIGH`) evaluated against a configurable threshold (default: 24 hours).
- **Interactive Maritime Telemetry**: Geospatial corridor visualization with Leaflet.js, Esri World Street Map + OpenStreetMap layer switcher (no API key required), chronological waypoint polylines, and real-time contextual weather telemetry via Open-Meteo.
- **Bilingual Localization (ID / EN)**: Instant localization switching between **Bahasa Indonesia (`id`)** and **English (`en`)** across all dashboards, tracking timelines, forms, and delay reason payloads.
- **Audit Trails & Security Compliance**: Immutable tracking of actor actions, IP addresses, and state changes with side-by-side JSON diffs.

---

## 2. Group Corridor & Academic Benchmark Parameters

- **Primary Route Corridor**: Southeast Asia &rarr; Europe (Port of Tanjung Priok / Singapore &rarr; Rotterdam / Hamburg / Antwerp).
- **Delay Threshold**: `24 hours` (Configurable at runtime by Administrator via UI or `config/cargotrace.php`).
- **Primary Operational Exception**: `CUSTOMS_HOLD` (Supported by `PORT_CONGESTION`, `WEATHER_DELAY`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`).
- **Core KPIs Tracked**:
  1. **On-Time Delivery Rate (%)**: Percentage of fulfilled shipments delivered on or before expected ETA.
  2. **Average Delay Duration (Hours)**: Mean delay duration across active delayed shipments.
  3. **Exception Resolution Time (Hours)**: Mean time taken from incident logging (`OPEN`) to resolution (`RESOLVED`).

---

## 3. Technology Stack & Architecture

- **Backend**: PHP 8.3 / 8.4, Laravel 12 (Service Layer Architecture, Form Requests, Policies, Observers, API Resources).
- **Database**: MySQL 8.0 (InnoDB, foreign key constraints, JSON fields, indexed relations) with SQLite zero-config support for serverless & in-memory test environments.
- **Frontend**: Blade Templating, Tailwind CSS v4 (Nex Berry Pink & Obsidian design system, mobile-responsive layout), Vanilla JavaScript (Modern Fetch API, zero heavy JS framework overhead).
- **API & Authentication**: Laravel Sanctum (Stateful session authentication + Bearer Tokens with rate limiting).
- **Maps & Geodata**: Leaflet.js 1.9.4, Esri World Street Map & OpenStreetMap Cartographic Tiles, OpenStreetMap Nominatim Geocoding API.
- **Meteorological Telemetry**: Open-Meteo API (WMO Code mapping, ambient conditions, non-causal weather disclaimer).
- **Data Visualizations**: Chart.js 4.x (Doughnut & Bar charts with Berry Pink & Rose palette).
- **Testing**: PHPUnit 12 with SQLite in-memory testing configuration (`136 tests, 617 assertions`).
- **Code Quality**: Laravel Pint (PSR-12 / Laravel opinionated formatting).

### Service-Layer Architecture Flow

```mermaid
flowchart LR
    Browser["Browser / API Client"] --> Routes["Routes & Middleware\n(auth, role, throttle)"]
    Routes --> Controllers["Thin Controllers\n+ FormRequests + Policies"]
    Controllers --> Services["Domain Service Layer\n(Shipment, Tracking, Eta,\nException, Dashboard,\nGeocoding, Weather)"]
    Services --> Models["Eloquent Models\n+ ShipmentObserver"]
    Models --> DB[("MySQL 8 / SQLite")]
    Services --> External["External HTTP APIs\n(Open-Meteo & Nominatim)"]
```

Full architectural layer details are documented in [`docs/architecture.md`](docs/architecture.md).

---

## 4. Entity-Relationship Diagram (ERD)

CargoTrace uses **9 normalized relational tables** enforcing foreign keys, unique constraints, indexes, and role isolation:

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "places / owns (customer_id)"
    USERS ||--o{ SHIPMENTS : "creates (created_by)"
    CARRIERS ||--o{ SHIPMENTS : "transports (carrier_id)"
    LOCATIONS ||--o{ SHIPMENTS : "originates (origin_location_id)"
    LOCATIONS ||--o{ SHIPMENTS : "destined_for (destination_location_id)"
    
    SHIPMENTS ||--|{ SHIPMENT_ITEMS : "contains (shipment_id)"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "chronicles (shipment_id)"
    LOCATIONS ||--o{ TRACKING_EVENTS : "milestone_at (location_id)"
    USERS ||--o{ TRACKING_EVENTS : "logged_by (created_by)"
    
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "encounters (shipment_id)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reported_by (created_by)"
    
    USERS ||--o{ NOTIFICATIONS : "receives (user_id)"
    SHIPMENTS ||--o{ NOTIFICATIONS : "relates_to (shipment_id)"
    
    USERS ||--o{ AUDIT_LOGS : "triggers (user_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, operator, customer"
        datetime email_verified_at
        datetime created_at
        datetime updated_at
    }

    CARRIERS {
        bigint id PK
        string name
        string code UK
        string contact_email
        string contact_phone
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    LOCATIONS {
        bigint id PK
        string name
        string type "port, airport, warehouse, city"
        string country
        string city
        decimal latitude "10,7"
        decimal longitude "10,7"
        datetime created_at
        datetime updated_at
    }

    SHIPMENTS {
        bigint id PK
        string shipment_number UK
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_location_id FK
        bigint destination_location_id FK
        string cargo_type
        decimal weight_kg "12,2"
        decimal volume_cbm "10,2"
        datetime expected_departure_at
        datetime expected_arrival_at
        datetime estimated_arrival_at
        string current_status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED"
        string delay_status "ON_TIME, LOW, MEDIUM, HIGH"
        int delay_hours
        string delay_reason
        bigint created_by FK
        datetime created_at
        datetime updated_at
    }

    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string description
        int quantity
        decimal weight_kg "10,2"
        datetime created_at
        datetime updated_at
    }

    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        bigint location_id FK
        string event_type
        boolean is_exception
        datetime occurred_at
        decimal latitude "10,7"
        decimal longitude "10,7"
        text description
        bigint created_by FK
        datetime created_at
        datetime updated_at
    }

    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        string type "CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, DAMAGED, MISROUTED, DOCUMENTATION_ISSUE"
        string severity "LOW, MEDIUM, HIGH, CRITICAL"
        string status "OPEN, INVESTIGATING, RESOLVED"
        datetime detected_at
        datetime resolved_at
        text description
        bigint created_by FK
        datetime created_at
        datetime updated_at
    }

    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        bigint shipment_id FK
        string type
        text message
        datetime read_at
        datetime created_at
        datetime updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity_type
        bigint entity_id
        json old_values
        json new_values
        string ip_address
        datetime created_at
        datetime updated_at
    }
```

See [`docs/erd.md`](docs/erd.md) and [`docs/data-dictionary.md`](docs/data-dictionary.md) for cardinality rules and column-level constraints.

---

## 5. Key Feature Matrix

| Feature Module | Description | Authorized Roles |
|---|---|---|
| **Role-Specific Dashboards** | Real-time aggregate metric cards, 3D cargo bay visualizer, Chart.js graphs, strategic corridor KPIs, and work queues. Avoids N+1 queries. | Admin, Operator, Customer (scoped) |
| **Shipments Directory** | Server-side search (number/cargo), multi-parameter filtering (status, delay, carrier, origin, destination, date range), and sorting with query string preservation. | All (Customer scoped) |
| **Status FSM Lifecycle** | Append-only event history, chronological timestamps, immutable `DELIVERED` terminal state. | Admin, Operator (Manage), All (View) |
| **Corridor Map & Live Weather** | Interactive Leaflet map with Esri World Street Map + OpenStreetMap switcher, origin/destination pins, numbered waypoint markers, route polylines, and non-causal weather telemetry card. | All Roles |
| **Exception Management** | Flag operational exceptions, transition status (`OPEN` &rarr; `INVESTIGATING` &rarr; `RESOLVED`), and broadcast notifications. | Admin, Operator |
| **In-App Notification Center** | Bell icon with unread counter badge, notification index, mark individual read, and mark all as read. | All Roles (Strictly isolated) |
| **System Audit Trails** | Filterable compliance log recording actors, actions, target entities, IP addresses, and interactive visual JSON diffs. | Admin Only |
| **Master Data CRUD** | Manage Carriers (with unique codes) and Locations (with interactive auto-geocoding GPS button). | Admin (Write), Operator (Read) |
| **Sanctum REST API** | 18 full-featured REST API endpoints with Form Requests, API Resources, and RFC-compliant error responses. | Authenticated via Sanctum Bearer Token |

---

## 6. UI Screenshots & Visual Walkthrough

### 1. Administrator Intelligence Console
![Admin Dashboard](docs/screenshots/admin-dashboard.png)
*Real-time platform metrics, Chart.js analytics graphs, strategic corridor KPIs, active exception queue, and recent shipments feed.*

### 2. Interactive Global Corridor Map & Weather Telemetry
![Leaflet Map & Weather](docs/screenshots/shipment-map-weather.png)
*Leaflet.js route corridor map connecting Southeast Asia to Europe with chronological waypoints, popup details, and ambient meteorological telemetry.*

### 3. Server-Side Shipments Directory & Multi-Parameter Filter
![Shipments Directory](docs/screenshots/shipments-directory.png)
*Multi-parameter filter bar (Search, Status, Delay, Carrier, Origin, Destination, Dates), sorting controls, active filter pills, and preserved paginator.*

### 4. System Audit Compliance & State Changes Diff Inspector
![Audit Logs Diff](docs/screenshots/audit-logs-diff.png)
*Admin-only audit trail with filter criteria and expandable JSON state change diffs comparing previous and new attributes.*

---

## 7. Demo Accounts & Documented Credentials

All accounts are pre-seeded with password **`Password123!`**:

| Role | Email | Password | Primary Responsibility |
|---|---|---|---|
| **Administrator** | `admin@cargotrace.test` | `Password123!` | Full platform administration, threshold settings, carrier/location management, audit compliance. |
| **Logistics Operator** | `operator@cargotrace.test` | `Password123!` | Create/update shipments, log tracking milestones, investigate and resolve exceptions. |
| **Customer 1** | `customer1@cargotrace.test` | `Password123!` | Consignee visibility: private cargo bookings, interactive map, in-app notifications. |
| **Customer 2** | `customer2@cargotrace.test` | `Password123!` | Corporate enterprise client with distinct assigned shipments. |

---

## 8. Local Installation & Setup Guide

### Prerequisites
- PHP &ge; 8.3 (8.3 or 8.4)
- Composer &ge; 2.6
- Node.js &ge; 20.x & npm
- MySQL Server &ge; 8.0 (or SQLite)

### Step-by-Step Installation
1. **Clone the repository**:
   ```bash
   git clone https://github.com/Nailasafarina/CargoTrace.git
   cd CargoTrace
   ```

2. **Install PHP and Node dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment File**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Set Database Credentials in `.env`**:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cargotrace
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Execute Migrations & Seed Demo Fleet**:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Compile Frontend Assets**:
   ```bash
   npm run build
   # Or run Vite development watcher:
   # npm run dev
   ```

7. **Launch the Local Development Server**:
   ```bash
   php artisan serve
   ```
   Open `http://localhost:8000` in your browser.

---

## 9. Running Automated Tests

CargoTrace features a comprehensive suite of **136 automated unit and feature tests** (`617 assertions`):

```bash
# Execute entire test suite (using in-memory SQLite database)
php artisan test

# Run specific domain test suites
php artisan test tests/Feature/DashboardTest.php
php artisan test tests/Feature/ShipmentFilterTest.php
php artisan test tests/Feature/SecurityAuditTest.php
php artisan test tests/Feature/ExternalServicesTest.php
php artisan test tests/Feature/ApiTest.php
```

All tests execute in-memory with zero side-effects to your local MySQL database.

---

## 10. REST API & Postman Collection

The application exposes 18 Sanctum-authenticated JSON API endpoints.

- **Postman Collection File**: [`docs/postman/CargoTrace.postman_collection.json`](docs/postman/CargoTrace.postman_collection.json)
- **API Documentation**: Detailed request schemas and error specifications are documented in [`docs/api.md`](docs/api.md).

### Quick Example: Authenticate and Fetch Shipments
```bash
# 1. Login and obtain Sanctum Bearer Token
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"operator@cargotrace.test","password":"Password123!"}'

# 2. Query shipments using token
curl -X GET "http://localhost:8000/api/shipments?status=IN_TRANSIT" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <YOUR_TOKEN>"
```

---

## 11. Production Deployment (Vercel Serverless, Docker & VPS)

### Live Vercel Serverless Deployment
CargoTrace is deployed live at **[https://cargo-trace-kappa.vercel.app](https://cargo-trace-kappa.vercel.app)** using the **Vercel PHP 8.4 Serverless Runtime** (`vercel-php@0.8.0`):
- **Serverless Entrypoint (`api/index.php` & `vercel.json`)**: Automatically provisions an ephemeral `/tmp/database.sqlite` database on cold starts, runs migrations, and seeds realistic Southeast Asia &rarr; Europe corridor shipments so reviewers can test all roles immediately.
- **Encrypted Secrets**: `APP_KEY` and production secrets are stored exclusively in Vercel Encrypted Environment Variables (never committed to Git).
- **HTTPS Enforcement**: `AppServiceProvider` enforces `URL::forceScheme('https')` in production to prevent mixed-content asset blocking.

### Docker & Ubuntu VPS Deployment
Detailed deployment guides for **Docker Compose** and **Ubuntu VPS (Nginx + PHP-FPM + MySQL 8)** are available in [`docs/deployment.md`](docs/deployment.md).

```bash
# Quick Production Deployment via Docker Compose
docker compose up -d --build
docker compose exec app php artisan migrate --force --seed
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

---

## 12. Known Limitations

1. **Third-Party Rate Limits**: Forward geocoding through OpenStreetMap Nominatim relies on public servers subject to a 1 request/second usage policy. In high-volume production, a self-hosted Nominatim instance or commercial provider (Mapbox / Google Geocoding) is recommended.
2. **Offline Marine Gaps**: Real maritime AIS transponders occasionally lose satellite connectivity in remote open oceans (e.g. middle of the Indian Ocean). Milestone telemetry represents port checks and reported coordinates.
3. **Ephemeral Demo Storage on Serverless**: On the free Vercel serverless demo tier, write operations persist within the active Lambda instance's `/tmp/database.sqlite` and reset to the clean seeded state upon serverless cold start. For permanent production storage, connect a managed MySQL 8 / TiDB / PlanetScale instance via `.env`.

---

## 13. Future Roadmap

- [ ] **AIS Satellite Live Tracking**: Direct webhook ingestion from Spire Maritime or VesselFinder AIS APIs.
- [ ] **Automated IoT Sensor Telemetry**: Ingestion of container reefer temperatures, humidity, and shock sensor events.
- [ ] **Multi-Leg Multimodal Tracking**: Explicit support for intermodal transfers (Ocean Vessel &rarr; Freight Train &rarr; Inland Trucking).
- [ ] **PDF Bill of Lading (BOL) Export**: Dynamic generation of international maritime consignment documentation.
- [ ] **Webhook Subscriptions**: Customer-configurable HTTP webhooks for automated ERP / TMS integration.

---

## 14. Project Documentation Links

- [System Architecture & Data Flow](docs/architecture.md)
- [Entity Relationship Diagram (ERD)](docs/erd.md)
- [Database Data Dictionary](docs/data-dictionary.md)
- [REST API Specifications](docs/api.md)
- [Security Checklist & Vulnerability Audit](docs/security-checklist.md)
- [Production Deployment Guide](docs/deployment.md)
- [Third-Party & Open Source Attributions](ATTRIBUTION.md)

---

## 15. License

This project is open-sourced software licensed under the [MIT License](LICENSE).
