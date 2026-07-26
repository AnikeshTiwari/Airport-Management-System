-- Database setup for Airport Management System (PHP Version)
CREATE DATABASE IF NOT EXISTS airport_diploma;
USE airport_diploma;

-- 1. Users table (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Flights table
CREATE TABLE IF NOT EXISTS flights (
    flight_id VARCHAR(10) PRIMARY KEY,
    source VARCHAR(10) NOT NULL,
    destination VARCHAR(10) NOT NULL,
    monday TINYINT(1) DEFAULT 0,
    tuesday TINYINT(1) DEFAULT 0,
    wednesday TINYINT(1) DEFAULT 0,
    thursday TINYINT(1) DEFAULT 0,
    friday TINYINT(1) DEFAULT 0,
    saturday TINYINT(1) DEFAULT 0,
    sunday TINYINT(1) DEFAULT 0,
    passenger_cap INT NOT NULL DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Aeroplanes table
CREATE TABLE IF NOT EXISTS aeroplanes (
    aeroplane_id VARCHAR(20) PRIMARY KEY,
    manufacturer VARCHAR(50) NOT NULL,
    model_no VARCHAR(50) NOT NULL,
    passenger_cap INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Schedules table
CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_id VARCHAR(10) NOT NULL,
    source VARCHAR(10) NOT NULL,
    destination VARCHAR(10) NOT NULL,
    arrival TIME NOT NULL,
    departure TIME NOT NULL,
    UNIQUE KEY unique_flight_source (flight_id, source),
    FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Statuses table (PNR status)
CREATE TABLE IF NOT EXISTS statuses (
    pnr VARCHAR(20) PRIMARY KEY,
    board_status VARCHAR(50) NOT NULL,
    description VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Live Flights table
CREATE TABLE IF NOT EXISTS live_flights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_id VARCHAR(10) NOT NULL,
    status VARCHAR(100) NOT NULL,
    FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Passengers table
CREATE TABLE IF NOT EXISTS passengers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    pnr VARCHAR(20) NOT NULL,
    flight_id VARCHAR(10) NOT NULL,
    source VARCHAR(10) NOT NULL,
    destination VARCHAR(10) NOT NULL,
    FOREIGN KEY (pnr) REFERENCES statuses(pnr) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Goods table
CREATE TABLE IF NOT EXISTS goods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item VARCHAR(100) NOT NULL,
    pnr VARCHAR(20) NOT NULL,
    flight_id VARCHAR(10) NOT NULL,
    source VARCHAR(10) NOT NULL,
    destination VARCHAR(10) NOT NULL,
    FOREIGN KEY (pnr) REFERENCES statuses(pnr) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
