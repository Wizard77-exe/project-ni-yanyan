CREATE DATABASE IF NOT EXISTS sas_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sas_cms;

CREATE TABLE IF NOT EXISTS sas_units (
  unit_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  unit_name VARCHAR(120) NOT NULL UNIQUE,
  slug VARCHAR(140) NOT NULL UNIQUE,
  description TEXT NULL,
  contact_details VARCHAR(255) NULL,
  office_hours VARCHAR(180) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  unit_id INT UNSIGNED NULL,
  full_name VARCHAR(160) NOT NULL,
  username VARCHAR(80) NOT NULL UNIQUE,
  email VARCHAR(190) NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','manager','approver') NOT NULL DEFAULT 'manager',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_unit FOREIGN KEY (unit_id) REFERENCES sas_units(unit_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcement_categories (
  category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcements (
  announcement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  unit_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NULL,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(220) NOT NULL,
  content LONGTEXT NOT NULL,
  priority ENUM('normal','important','urgent') NOT NULL DEFAULT 'normal',
  status ENUM('draft','pending','returned','rejected','approved','scheduled','published','archived') NOT NULL DEFAULT 'draft',
  event_date DATETIME NULL,
  deadline DATETIME NULL,
  location VARCHAR(220) NULL,
  publish_date DATETIME NULL,
  expiry_date DATETIME NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ann_unit FOREIGN KEY (unit_id) REFERENCES sas_units(unit_id),
  CONSTRAINT fk_ann_cat FOREIGN KEY (category_id) REFERENCES announcement_categories(category_id) ON DELETE SET NULL,
  CONSTRAINT fk_ann_user FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcement_media (
  media_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  announcement_id INT UNSIGNED NOT NULL,
  media_kind ENUM('image','video','audio') NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (announcement_id) REFERENCES announcements(announcement_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcement_attachments (
  attachment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  announcement_id INT UNSIGNED NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (announcement_id) REFERENCES announcements(announcement_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS announcement_reviews (
  review_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  announcement_id INT UNSIGNED NOT NULL,
  reviewer_id INT UNSIGNED NOT NULL,
  decision ENUM('approved','returned','rejected') NOT NULL,
  comments TEXT NULL,
  review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (announcement_id) REFERENCES announcements(announcement_id) ON DELETE CASCADE,
  FOREIGN KEY (reviewer_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS events (
  event_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  announcement_id INT UNSIGNED NOT NULL UNIQUE,
  start_date DATETIME NOT NULL,
  end_date DATETIME NULL,
  location VARCHAR(220) NULL,
  FOREIGN KEY (announcement_id) REFERENCES announcements(announcement_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  notification_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  message VARCHAR(500) NOT NULL,
  link VARCHAR(255) NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_logs (
  log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO sas_units (unit_name,slug,description) VALUES
('Registrar','registrar','Enrollment, registration, academic records and document advisories.'),
('Admission','admission','Admission requirements, applications and entrance examinations.'),
('Guidance','guidance','Counseling schedules, student development and career guidance.'),
('Medical','medical','Clinic schedules, health advisories and wellness activities.'),
('Library','library','Library hours, borrowing policies, resources and activities.'),
('Student Affairs and Services','sas','Student welfare, policies, orientations and campus-wide programs.'),
('Student Organization','student-organization','Organization registration, accreditation and activities.'),
('Scholarship','scholarship','Scholarship applications, qualifications and grants.'),
('Student Publication','student-publication','Campus journalism, publications and writing opportunities.'),
('Sports','sports','Tryouts, training, tournaments and intramurals.'),
('Social Cultural','social-cultural','Cultural celebrations, arts and performances.');

INSERT IGNORE INTO announcement_categories (category_name,description) VALUES
('General Announcement','General campus information'),
('Deadline','Application or submission deadline'),
('Activity','Campus activity or event'),
('Advisory','Important service or operational advisory'),
('Opportunity','Scholarship, competition or participation opportunity'),
('Policy','Rules, guidelines and policy updates');

-- Demo accounts are created by setup.php using password_hash().
