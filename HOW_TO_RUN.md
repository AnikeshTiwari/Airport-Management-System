# ✈️ Airport Management System (PHP Version)

A complete, modern, dark-glassmorphism **Airport Management System** built with **PHP, MySQL, HTML5, CSS3, and JavaScript**. Designed for diploma and university projects.

---

## 🛠️ Tech Stack & Requirements

- **PHP**: 7.4 / 8.x (runs natively via XAMPP)
- **Database**: MySQL / MariaDB (XAMPP)
- **Server**: Apache (XAMPP)
- **UI Framework**: Custom Dark Glassmorphic Design System, Font Awesome 6, Inter Font

---

## 🚀 Step-by-Step Setup Guide

### 1. Place Project Folder in XAMPP `htdocs` or create a Virtual Alias

The project is located at:
`D:\airport project diploma`

To run it via XAMPP Apache:
- **Option A (Copying to htdocs):** Copy the `airport project diploma` folder inside `C:\xampp\htdocs\`.
- **Option B (Direct Access via Alias):** If Apache is configured or if copied to `htdocs`, access it via browser at:
  `http://localhost/airport project diploma/`

---

### 2. Start MySQL and Apache in XAMPP Control Panel

1. Open **XAMPP Control Panel**.
2. Click **Start** for **Apache** and **MySQL**.

---

### 3. Initialize Database & Seed Dummy Data

You can initialize the database automatically by running the seed script via terminal:

```bash
C:\xampp\php\php.exe "D:\airport project diploma\setup\seed.php"
```

Or manually in phpMyAdmin (http://localhost/phpmyadmin):
1. Import `D:\airport project diploma\setup\database.sql`.
2. Run `D:\airport project diploma\setup\seed.php` to populate sample data.

---

## 🔐 Login Credentials

| Role | Username | Password |
|---|---|---|
| **Administrator** | `admin` | `admin123` |

---

## 📌 Module & Page Overview

### 1. Authentication
- `index.php` — Login Page with Dark Glassmorphism UI
- `logout.php` — Session destruction

### 2. Dashboard
- `dashboard.php` — System overview, quick stats (flights, passengers, schedules), quick module links, and live activity snapshot.

### 3. Flight Schedule Module (`/schedule/`)
- `schedule/index.php` — Schedule Module Landing Page
- `schedule/create.php` — Create new flight with operating days, route cities, times, and dynamic intermediate station legs.
- `schedule/view.php` — Search flight schedule by Flight ID or Route Cities (Source/Destination).
- `schedule/update.php` — Reschedule existing flights.
- `schedule/delete.php` — Delete flight schedules.

### 4. Live Status Module (`/live/`)
- `live/index.php` — Live Status Landing Page
- `live/flight.php` — Live Flight tracker by Flight ID
- `live/pnr.php` — Live Passenger & Cargo boarding tracker by PNR

### 5. Airport Office Module (`/airport/`)
- `airport/index.php` — Airport Office Landing Page
- `airport/boarding.php` — Process passenger & cargo boarding
- `airport/flight_update.php` — Update station arrival and departure movements
- `airport/reset.php` — Reset all system operational statuses to 'At Source'

---

## 🧪 Sample Test Data

- **Flight IDs**: `AI101`, `AI202`, `AI303`, `AI404`, `AI505`, `AI606`, `AI707`, `AI808`, `AI909`, `AI010`
- **PNR Numbers**: `PNR001` to `PNR015`
- **City Codes**: `DEL`, `BOM`, `BLR`, `CCU`, `HYD`, `GOI`, `PNQ`, `LKO`, `NAG`

---

## 📂 Project Directory Structure

```
D:\airport project diploma\
├── index.php                 # Login Page
├── dashboard.php             # Main Dashboard
├── logout.php                # Logout Session Handler
├── includes/
│   ├── db.php                # Database Connection
│   ├── auth.php              # Session Auth Guard
│   ├── header.php            # Shared Sidebar & Header
│   └── footer.php            # Shared Footer
├── schedule/
│   ├── index.php             # Schedule Module Home
│   ├── create.php            # Create Flight
│   ├── view.php              # View/Search Schedule
│   ├── update.php            # Reschedule Flight
│   └── delete.php            # Delete Flight
├── live/
│   ├── index.php             # Live Module Home
│   ├── flight.php            # Live Flight Tracker
│   └── pnr.php               # Live PNR Tracker
├── airport/
│   ├── index.php             # Airport Office Home
│   ├── boarding.php          # Passenger Boarding
│   ├── flight_update.php     # Movement Update
│   └── reset.php             # System Reset
├── setup/
│   ├── database.sql          # Database Schema
│   └── seed.php              # Seeder Script
├── css/
│   └── style.css             # Dark Glassmorphism CSS
├── js/
│   └── app.js                # Dynamic Forms & UI JS
└── HOW_TO_RUN.md             # Documentation
```
