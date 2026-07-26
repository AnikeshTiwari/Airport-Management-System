# ✈️ AIRPORT MANAGEMENT SYSTEM ON DIPLOMA PROJECT

A complete, modern, web-based **Airport Management System** developed in **PHP, MySQL, HTML5, CSS3, and JavaScript**. Built with a premium **Dark Glassmorphic UI Design**, micro-animations, dynamic forms, and comprehensive operational modules.

---

## 🌟 Key Features & Capabilities

### 🔐 1. Authentication & Security
- Session-based user authentication system with secure password hashing (`password_hash`).
- Protected page routing redirecting unauthenticated traffic to login.
- Clean administrative logout handling.

### 📊 2. Operations Dashboard
- Real-time key metrics widgets: **Total Registered Flights**, **Active Passengers**, **Scheduled Leg Count**.
- Direct shortcut access cards for Flight Schedule, Live Tracking, and Airport Office.
- **Live Flight Snapshot Table** displaying active status updates.

### 📅 3. Flight Schedule Module (`/schedule/`)
- **Create Schedule**: Register flights with operating days (Monday–Sunday checkboxes), route source/destination cities, departure/arrival times, and **dynamic intermediate station legs**.
- **Schedule Explorer**: Search flight schedules by **Flight ID** or filter routes between **Source & Destination** cities.
- **Update & Reschedule**: Modify flight timings, cities, and operating days.
- **Delete Schedule**: Safely remove flight records and associated leg schedules.

### 🛰️ 4. Live Status Tracker (`/live/`)
- **Live Flight Tracker**: Search real-time flight positions (`At Source`, `Departed from [City]`, `Arrived at [City]`, `Reached Destination`).
- **Live PNR Tracker**: Query PNR numbers to view boarding status, flight assignment, passenger info, or cargo details.

### 🏢 5. Airport Office Operations (`/airport/`)
- **New Booking & PNR Generator**: Create passenger or cargo/goods bookings for any flight with auto-generated PNRs (e.g. `PNR016`).
- **Passenger & Cargo Boarding**: Verify PNR, Flight ID, and Boarding Station to mark passengers or cargo as `On Board`. Includes a **1-click Auto-Fill table** for instant verification.
- **Flight Movement Updates**: Record station arrival and departure movements.
- **System Reset**: Reset all operational flight movements and passenger boarding statuses back to `At Source`.

---

## 🛠️ Technology Stack

| Layer | Technology Used |
|---|---|
| **Backend** | PHP 7.4 / 8.x (vanilla, Object-Oriented MySQLi) |
| **Database** | MySQL / MariaDB (XAMPP Server) |
| **Frontend** | HTML5, CSS3 (Custom Dark Glassmorphic Theme), JavaScript (ES6) |
| **Typography & Icons** | Google Fonts (Inter), Font Awesome 6 |

---

## 📂 Project Structure

```
airport-management-system/
├── index.php                 # Login Page
├── dashboard.php             # Operations Dashboard
├── logout.php                # Session Destruction Handler
├── README.md                 # Project Documentation
├── HOW_TO_RUN.md             # Quick Start Guide
├── includes/
│   ├── db.php                # MySQLi Database Connection
│   ├── auth.php              # Session Auth Guard
│   ├── header.php            # Navigation Sidebar & Topbar
│   └── footer.php            # Shared Footer
├── schedule/
│   ├── index.php             # Schedule Hub
│   ├── create.php            # Create Flight & Intermediate Stops
│   ├── view.php              # Search & View Schedules
│   ├── update.php            # Reschedule Flight
│   └── delete.php            # Remove Flight
├── live/
│   ├── index.php             # Live Status Hub
│   ├── flight.php            # Live Flight Position Tracker
│   └── pnr.php               # Live PNR & Cargo Tracker
├── airport/
│   ├── index.php             # Airport Office Hub
│   ├── create_pnr.php        # Create Booking & Generate PNR
│   ├── boarding.php          # Passenger Boarding & Auto-Fill
│   ├── flight_update.php     # Station Movement Update
│   └── reset.php             # Operational Reset
├── setup/
│   ├── database.sql          # MySQL Database Schema
│   └── seed.php              # PHP Database Seeder
├── css/
│   └── style.css             # Dark Glassmorphism CSS System
└── js/
    └── app.js                # Dynamic Forms & UI Scripts
```

---

## 🚀 Quick Setup Instructions

### 1. Requirements
- Install **XAMPP** (or WAMP / MAMP) with Apache and MySQL enabled.

### 2. Database Setup & Seeding
Run the seeder via command line or terminal:

```bash
C:\xampp\php\php.exe setup/seed.php
```

Or manually import `setup/database.sql` into phpMyAdmin (http://localhost/phpmyadmin) and run `setup/seed.php`.

### 3. Launching Application
1. Place project in your web server root (`htdocs`).
2. Open browser and visit: **`http://localhost/airport project diploma/`**
3. Login credentials:
   - **Username**: `admin`
   - **Password**: `admin123`

---

## 📝 License & Attribution
Developed as part of a diploma project for Airport Management Systems. Free to use and extend for academic and educational purposes.
