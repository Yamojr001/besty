-- =====================================================================
-- FUD Fire Service — Online Disaster Report Management System (ODRMS)
-- MySQL Schema + Seed Data
-- Target: MySQL 5.7+ / MariaDB 10.2+ (XAMPP default)
-- =====================================================================

-- Create and select the database
CREATE DATABASE IF NOT EXISTS fud_odrms
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE fud_odrms;

-- Clean slate (order matters because of foreign keys)
DROP TABLE IF EXISTS response_logs;
DROP TABLE IF EXISTS report_images;
DROP TABLE IF EXISTS incident_reports;
DROP TABLE IF EXISTS reporters;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------------------
-- users : admin / fire officer / super admin accounts
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(120)  NOT NULL,
  email         VARCHAR(160)  NOT NULL,
  username      VARCHAR(60)   NOT NULL,
  password_hash VARCHAR(255)  NOT NULL,
  role          ENUM('officer','admin','super_admin') NOT NULL DEFAULT 'officer',
  is_active     TINYINT(1)    NOT NULL DEFAULT 1,
  created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- reporters : person who filed a report (no login required)
-- ---------------------------------------------------------------------
CREATE TABLE reporters (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name              VARCHAR(120) NOT NULL,
  matric_or_staff_no VARCHAR(60) DEFAULT NULL,
  phone             VARCHAR(30)  DEFAULT NULL,
  email             VARCHAR(160) DEFAULT NULL,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_reporters_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- incident_reports : the core table
-- ---------------------------------------------------------------------
CREATE TABLE incident_reports (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  reporter_id        INT UNSIGNED NOT NULL,
  reference_code     VARCHAR(20)  NOT NULL,
  incident_type      ENUM('fire','flood','gas_leak','building_collapse','accident','other') NOT NULL,
  location           VARCHAR(160) NOT NULL,
  description        TEXT         NOT NULL,
  incident_datetime  DATETIME     NOT NULL,
  status             ENUM('pending','in_progress','resolved') NOT NULL DEFAULT 'pending',
  assigned_officer_id INT UNSIGNED DEFAULT NULL,
  created_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reports_reference (reference_code),
  KEY idx_reports_status (status),
  KEY idx_reports_type (incident_type),
  KEY idx_reports_datetime (incident_datetime),
  KEY idx_reports_created (created_at),
  CONSTRAINT fk_reports_reporter
    FOREIGN KEY (reporter_id) REFERENCES reporters (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_reports_officer
    FOREIGN KEY (assigned_officer_id) REFERENCES users (id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- report_images : one report can have many photos
-- ---------------------------------------------------------------------
CREATE TABLE report_images (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  report_id   INT UNSIGNED NOT NULL,
  image_path  VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_images_report (report_id),
  CONSTRAINT fk_images_report
    FOREIGN KEY (report_id) REFERENCES incident_reports (id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- response_logs : audit trail of officer actions / notes / status changes
-- ---------------------------------------------------------------------
CREATE TABLE response_logs (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  report_id     INT UNSIGNED NOT NULL,
  officer_id    INT UNSIGNED DEFAULT NULL,
  note          TEXT         DEFAULT NULL,
  status_change VARCHAR(40)  DEFAULT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_logs_report (report_id),
  CONSTRAINT fk_logs_report
    FOREIGN KEY (report_id) REFERENCES incident_reports (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_logs_officer
    FOREIGN KEY (officer_id) REFERENCES users (id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SEED DATA
-- =====================================================================

-- Default accounts.
-- All seeded passwords are: Passw0rd!
-- The hash below is a real bcrypt hash accepted by PHP password_verify().
-- IMPORTANT: change these immediately after first login in production.
INSERT INTO users (name, email, username, password_hash, role) VALUES
('System Super Admin', 'superadmin@fud.edu.ng', 'superadmin', '$2b$10$Ha194Z2L7IIfkukc.Z4NbOROS86hItEkL7sei4zvjtD5a0VntfQ8K', 'super_admin'),
('Musa Ibrahim',       'musa.officer@fud.edu.ng', 'admin',      '$2b$10$Ha194Z2L7IIfkukc.Z4NbOROS86hItEkL7sei4zvjtD5a0VntfQ8K', 'admin'),
('Aisha Bello',        'aisha.officer@fud.edu.ng','aisha',      '$2b$10$Ha194Z2L7IIfkukc.Z4NbOROS86hItEkL7sei4zvjtD5a0VntfQ8K', 'officer');

-- Sample reporters
INSERT INTO reporters (name, matric_or_staff_no, phone, email) VALUES
('Ahmad Sani',   'FCP/CSC/20/1001', '08030000001', 'ahmad.sani@student.fud.edu.ng'),
('Grace Okon',   'STAFF/2019/0456', '08030000002', 'grace.okon@fud.edu.ng'),
('Ibrahim Yusuf','FCP/BIO/21/2203',  '08030000003', 'ibrahim.yusuf@student.fud.edu.ng');

-- Sample incident reports
INSERT INTO incident_reports
  (reporter_id, reference_code, incident_type, location, description, incident_datetime, status, assigned_officer_id)
VALUES
(1, 'ODR-2X4K7A', 'fire', 'Male Hostel Block C', 'Electrical fire from a faulty socket in room C14. Small flames on the wall extension.', '2026-06-02 21:15:00', 'resolved', 2),
(2, 'ODR-9P2M3B', 'gas_leak', 'Central Cafeteria Kitchen', 'Strong smell of cooking gas near the burners. Cylinder valve suspected leaking.', '2026-06-15 12:40:00', 'in_progress', 3),
(3, 'ODR-5T8Q1C', 'flood', 'Faculty of Science Car Park', 'Heavy rainfall flooded the car park and blocked the main drainage.', '2026-06-28 08:05:00', 'pending', NULL);

-- Sample response logs
INSERT INTO response_logs (report_id, officer_id, note, status_change) VALUES
(1, 2, 'Team dispatched, fire extinguished with CO2 extinguisher. Socket isolated.', 'resolved'),
(2, 3, 'Officer on site, cafeteria evacuated as precaution. Awaiting gas technician.', 'in_progress');
