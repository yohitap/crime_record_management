DROP DATABASE IF EXISTS crime_record_management;
CREATE DATABASE crime_record_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crime_record_management;

-- ============================================================
-- TABLE: civilian
-- ============================================================
CREATE TABLE civilian (
    civilian_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_civilian_email (email),
    INDEX idx_civilian_phone (phone),
    CONSTRAINT chk_civilian_phone CHECK (phone REGEXP '^[0-9+\\- ]{10,15}$')
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: police_station
-- ============================================================
CREATE TABLE police_station (
    station_id INT AUTO_INCREMENT PRIMARY KEY,
    station_name VARCHAR(150) NOT NULL UNIQUE,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    INDEX idx_station_city (city),
    CONSTRAINT chk_station_contact CHECK (contact_number REGEXP '^[0-9+\\- ]{10,15}$')
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: police_officer
-- ============================================================
CREATE TABLE police_officer (
    officer_id INT AUTO_INCREMENT PRIMARY KEY,
    officer_name VARCHAR(100) NOT NULL,
    badge_number VARCHAR(20) NOT NULL UNIQUE,
    station_id INT NOT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (station_id) REFERENCES police_station(station_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_officer_station (station_id),
    INDEX idx_officer_available (is_available),
    INDEX idx_officer_name (officer_name),
    CONSTRAINT chk_officer_available CHECK (is_available IN (0, 1))
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: fir
-- ============================================================
CREATE TABLE fir (
    fir_id INT AUTO_INCREMENT PRIMARY KEY,
    fir_number VARCHAR(30) NOT NULL UNIQUE,
    civilian_id INT NOT NULL,
    crime_type ENUM('Theft', 'Robbery', 'Fraud', 'Assault', 'Cyber Crime', 'Murder', 'Others') NOT NULL,
    description TEXT NOT NULL,
    incident_place VARCHAR(255) NOT NULL,
    incident_date DATE NOT NULL,
    status ENUM('Open', 'Under Investigation', 'Closed') NOT NULL DEFAULT 'Open',
    station_id INT NOT NULL,
    officer_id INT NOT NULL,
    filed_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (civilian_id) REFERENCES civilian(civilian_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (station_id) REFERENCES police_station(station_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (officer_id) REFERENCES police_officer(officer_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_fir_civilian (civilian_id),
    INDEX idx_fir_status (status),
    INDEX idx_fir_crime_type (crime_type),
    INDEX idx_fir_station (station_id),
    INDEX idx_fir_officer (officer_id),
    INDEX idx_fir_filed_date (filed_date)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: investigation
-- ============================================================
CREATE TABLE investigation (
    investigation_id INT AUTO_INCREMENT PRIMARY KEY,
    fir_id INT NOT NULL UNIQUE,
    stage ENUM('Initial Review', 'Evidence Collection', 'Witness Interview', 'Suspect Identification', 'Final Report') NOT NULL DEFAULT 'Initial Review',
    notes TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (fir_id) REFERENCES fir(fir_id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_investigation_stage (stage)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: evidence
-- ============================================================
CREATE TABLE evidence (
    evidence_id INT AUTO_INCREMENT PRIMARY KEY,
    fir_id INT NOT NULL,
    description TEXT NOT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fir_id) REFERENCES fir(fir_id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_evidence_fir (fir_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: files
-- ============================================================
CREATE TABLE files (
    file_id INT AUTO_INCREMENT PRIMARY KEY,
    fir_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fir_id) REFERENCES fir(fir_id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_files_fir (fir_id)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA: Police Stations
-- ============================================================
INSERT INTO police_station (station_name, address, city, contact_number) VALUES
('Central Police Station', 'MG Road, Connaught Place', 'New Delhi', '011-23456789'),
('South District Police Station', 'Saket Main Road, Sector 6', 'New Delhi', '011-24567890'),
('East Zone Police Station', 'Laxmi Nagar, Block C', 'New Delhi', '011-25678901'),
('North Police Station', 'Civil Lines, Near Court', 'New Delhi', '011-26789012'),
('Cyber Crime Cell', 'IT Park, Nehru Place', 'New Delhi', '011-27890123');

-- ============================================================
-- SEED DATA: Police Officers
-- ============================================================
INSERT INTO police_officer (officer_name, badge_number, station_id, is_available) VALUES
('Inspector Rajesh Kumar', 'DL-PS-1001', 1, 1),
('Sub-Inspector Priya Sharma', 'DL-PS-1002', 1, 1),
('Inspector Amit Singh', 'DL-PS-2001', 2, 1),
('Sub-Inspector Neha Gupta', 'DL-PS-2002', 2, 1),
('Inspector Vikram Mehta', 'DL-PS-3001', 3, 1),
('Sub-Inspector Anil Verma', 'DL-PS-4001', 4, 1),
('Inspector Deepak Joshi', 'DL-PS-5001', 5, 1);

-- ============================================================
-- SEED DATA: Sample Civilian (password: civilian123)
-- ============================================================
INSERT INTO civilian (name, email, password, address, phone) VALUES
('Rahul Verma', 'rahul.verma@email.com', '$2y$12$svvxrWAkUsVU2ZFcJEfvWufFHAjIZWoS7I9C/ciQAy8AUFFwOshba', '42, Green Park Extension, New Delhi', '9876543210');

-- ============================================================
-- SEED DATA: Sample FIRs for demonstration
-- ============================================================
INSERT INTO fir (fir_number, civilian_id, crime_type, description, incident_place, incident_date, status, station_id, officer_id, filed_date) VALUES
('FIR-20250701-0001', 1, 'Theft', 'Mobile phone stolen from pocket while travelling in metro.', 'Rajiv Chowk Metro Station', '2025-07-01', 'Under Investigation', 1, 1, '2025-07-01 10:30:00'),
('FIR-20250705-0002', 1, 'Fraud', 'Received fraudulent call asking for bank OTP. Amount of Rs. 25,000 debited.', 'Online - Phone Call', '2025-07-05', 'Open', 5, 7, '2025-07-05 14:15:00');

INSERT INTO investigation (fir_id, stage, notes) VALUES
(1, 'Evidence Collection', 'CCTV footage requested from metro authorities. Complainant statement recorded.'),
(2, 'Initial Review', 'Case assigned to Cyber Crime Cell. Awaiting bank transaction details.');

INSERT INTO evidence (fir_id, description, file_path) VALUES
(1, 'Complainant provided IMEI number of stolen device: 356789012345678', NULL),
(2, 'Screenshot of fraudulent SMS and bank debit notification provided by complainant.', 'screenshot_fraud_sms.png');

INSERT INTO files (fir_id, file_name, file_path) VALUES
(2, 'screenshot_fraud_sms.png', 'uploads/screenshot_fraud_sms.png');
