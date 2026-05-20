# EventHub — Event Management & Booking Platform

A production-ready event management and booking platform built with **Laravel 12**, featuring JWT cookie-based authentication, role-based access control, and atomic seat reservation with pessimistic locking.

## Tech Stack

| Technology | Purpose |
|---|---|
| **Laravel 12** | Backend framework |
| **MySQL 8+** | Database (3 tables: users, events, bookings) |
| **JWT (php-open-source-saver/jwt-auth)** | Authentication via HttpOnly cookies |
| **Tailwind CSS v3** | Styling via Vite |
| **Alpine.js** | Client-side interactivity |
| **Intervention Image** | Banner image processing (1200×630) |

## Features

### Authentication
- Dual-cookie strategy: `auth_token` (HttpOnly) + `user_info` (JS-accessible)
- Custom `JwtMiddleware` reads token from cookie
- `RoleMiddleware` enforces organiser/attendee separation
- Silent token refresh on expiration

### Organiser Dashboard
- Revenue, booking, and capacity statistics
- Full CRUD for events with banner upload
- Attendee list per event with status tracking

### Attendee Experience
- Filterable event grid (category, type, price range, search)
- Event detail page with "X seats left" badge
- Atomic booking with `lockForUpdate()` to prevent overbooking
- Booking success page with confirmation details
- My Tickets view with cancellation support

### Concurrency Control
- `DB::transaction()` + `lockForUpdate()` in checkout
- `CHECK (available_seats >= 0)` constraint at database level
- Unique constraint on `[user_id, event_id]` to prevent duplicate bookings

---

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8+

### 1. Clone & Install Dependencies

```bash
cd event
composer install
npm install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Edit `.env` and set your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Create Database

Create a MySQL database named `event`:
```sql
CREATE DATABASE event CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run Migrations & Seed

```bash
php artisan migrate:fresh --seed
```

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Build Frontend Assets

```bash
npm run dev
```

### 7. Start the Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## Demo Accounts

| Role | Email | Password |
|---|---|---|
| **Organiser** | organiser@eventhub.com | password |
| **Organiser** | james@eventhub.com | password |
| **Attendee** | attendee@eventhub.com | password |
| **Attendee** | bob@eventhub.com | password |

---

## Database Schema

### Users
| Column | Type | Notes |
|---|---|---|
| id | bigint | Primary key |
| name | varchar(255) | |
| email | varchar(255) | Unique |
| password | varchar(255) | Bcrypt hashed |
| role | enum | 'organiser' or 'attendee' |

### Events
| Column | Type | Notes |
|---|---|---|
| id | bigint | Primary key |
| organiser_id | bigint | FK → users |
| title | varchar(255) | |
| description | text | |
| category | varchar(255) | |
| event_type | enum | 'online', 'in-person', 'hybrid' |
| venue | varchar(500) | Nullable for online events |
| event_date | datetime | Must be in the future |
| total_seats | int unsigned | |
| available_seats | int unsigned | CHECK >= 0 |
| price | decimal(10,2) | |
| banner_image | varchar(255) | Nullable |

### Bookings
| Column | Type | Notes |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | FK → users |
| event_id | bigint | FK → events |
| booking_status | enum | 'pending', 'confirmed', 'cancelled' |
| booked_at | timestamp | |
| | | Unique: [user_id, event_id] |

---

## Architecture Highlights

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php        # Login/Register/Logout
│   │   ├── OrganiserController.php   # Dashboard, CRUD, Attendees
│   │   └── AttendeeController.php    # Browse, Book, My Tickets
│   └── Middleware/
│       ├── JwtMiddleware.php         # Cookie-based JWT auth
│       ├── RoleMiddleware.php        # Role enforcement
│       └── GuestJwtMiddleware.php    # Redirect if authenticated
├── Models/
│   ├── User.php                      # JWTSubject implementation
│   ├── Event.php                     # Scopes, Accessors
│   └── Booking.php                   # Status helpers
resources/views/
├── layouts/app.blade.php             # Master layout
├── partials/navbar.blade.php         # Alpine.js navbar
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── organiser/
│   ├── dashboard.blade.php
│   ├── events.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── attendees.blade.php
└── attendee/
    ├── events.blade.php
    ├── show.blade.php
    ├── booking-success.blade.php
    └── my-bookings.blade.php
```
