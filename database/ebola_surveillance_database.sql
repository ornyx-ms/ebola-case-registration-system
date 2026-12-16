CREATE DATABASE IF NOT EXISTS ebola_surveillance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ebola_surveillance;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Health Officer','Contact Tracer','System Administrator') NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  case_code VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  age INT NULL,
  sex ENUM('Male','Female','Other','Unknown') DEFAULT 'Unknown',
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  date_reported DATE NOT NULL,
  status ENUM('Suspected','Probable','Confirmed','Discarded','Recovered','Deceased') NOT NULL DEFAULT 'Suspected',
  notes TEXT NULL,
  registered_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cases_user FOREIGN KEY (registered_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contact_code VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(150) NOT NULL,
  age INT NULL,
  sex ENUM('Male','Female','Other','Unknown') DEFAULT 'Unknown',
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  monitoring_status ENUM('Active','Completed','Lost to follow-up','Referred') NOT NULL DEFAULT 'Active',
  registered_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_contacts_user FOREIGN KEY (registered_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS exposures (
  id INT AUTO_INCREMENT PRIMARY KEY,
  case_id INT NOT NULL,
  contact_id INT NOT NULL,
  exposure_date DATE NULL,
  exposure_type VARCHAR(120) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_exposures_case FOREIGN KEY (case_id) REFERENCES cases(id) ON DELETE CASCADE,
  CONSTRAINT fk_exposures_contact FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS follow_ups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contact_id INT NOT NULL,
  follow_up_date DATE NOT NULL,
  recorded_status ENUM('Reached','Not reached','Referred','Monitoring completed') NOT NULL,
  temperature_recorded DECIMAL(4,1) NULL,
  symptoms_reported TEXT NULL,
  notes TEXT NULL,
  recorded_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_followups_contact FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
  CONSTRAINT fk_followups_user FOREIGN KEY (recorded_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS referrals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  contact_id INT NULL,
  case_id INT NULL,
  referral_date DATE NOT NULL,
  facility_name VARCHAR(150) NULL,
  referral_reason VARCHAR(255) NULL,
  referral_status ENUM('Pending','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  recorded_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_referrals_contact FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE SET NULL,
  CONSTRAINT fk_referrals_case FOREIGN KEY (case_id) REFERENCES cases(id) ON DELETE SET NULL,
  CONSTRAINT fk_referrals_user FOREIGN KEY (recorded_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(80) NULL,
  entity_id INT NULL,
  details TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_cases_status ON cases(status);
CREATE INDEX idx_contacts_status ON contacts(monitoring_status);
CREATE INDEX idx_followups_date ON follow_ups(follow_up_date);
CREATE INDEX idx_exposures_case ON exposures(case_id);
