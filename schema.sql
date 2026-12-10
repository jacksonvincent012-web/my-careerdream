-- After importing this file, run career_guide.sql to load the career guide content.
CREATE DATABASE IF NOT EXISTS mycareerdream CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mycareerdream;

CREATE TABLE schools (
  school_id INT AUTO_INCREMENT PRIMARY KEY,
  school_name VARCHAR(150) NOT NULL,
  county VARCHAR(60), subcounty VARCHAR(60),
  school_type VARCHAR(40),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE learners (
  learner_id INT AUTO_INCREMENT PRIMARY KEY,
  learner_code VARCHAR(20) UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NULL,
  preferred_name VARCHAR(60),
  gender ENUM('Male','Female','Prefer not to say'),
  age TINYINT UNSIGNED,
  grade VARCHAR(20),
  school_id INT NULL,
  school_other VARCHAR(150) NULL,
  county VARCHAR(60), subcounty VARCHAR(60),
  photo_file VARCHAR(100),
  status ENUM('pending','approved','hidden') DEFAULT 'approved',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (school_id) REFERENCES schools(school_id) ON DELETE SET NULL
);

CREATE TABLE career_profiles (
  profile_id INT AUTO_INCREMENT PRIMARY KEY,
  learner_id INT NOT NULL,
  career_name VARCHAR(100) NOT NULL,
  career_reason TEXT NOT NULL,
  pathway ENUM('STEM','SOCIAL SCIENCES','ARTS & SPORTS','UNDECIDED') NOT NULL,
  future_vision TEXT,
  inspiration VARCHAR(100),
  profile_slug VARCHAR(80) UNIQUE NOT NULL,
  public_consent TINYINT(1) DEFAULT 0,
  guardian_consent TINYINT(1) DEFAULT 0,
  wants_guidance TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (learner_id) REFERENCES learners(learner_id) ON DELETE CASCADE
);

CREATE TABLE learner_subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  learner_id INT NOT NULL, subject VARCHAR(60) NOT NULL,
  FOREIGN KEY (learner_id) REFERENCES learners(learner_id) ON DELETE CASCADE
);

CREATE TABLE learner_skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  learner_id INT NOT NULL, skill VARCHAR(60) NOT NULL,
  FOREIGN KEY (learner_id) REFERENCES learners(learner_id) ON DELETE CASCADE
);

CREATE TABLE learner_combinations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  learner_id INT NOT NULL,
  combo_code VARCHAR(10) NOT NULL,
  pathway VARCHAR(60) NULL,
  track VARCHAR(60) NULL,
  subjects TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (learner_id) REFERENCES learners(learner_id) ON DELETE CASCADE
);

CREATE TABLE careers (
  career_id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NULL,
  career_name VARCHAR(100) NOT NULL,
  pathway VARCHAR(30),
  description TEXT,
  required_subjects VARCHAR(255),
  summary VARCHAR(255),
  duties TEXT,
  skills TEXT,
  training TEXT,
  institutions TEXT,
  salary_range VARCHAR(120),
  demand VARCHAR(120),
  guide_updated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_careers_slug (slug)
);

CREATE TABLE admin_users (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100), email VARCHAR(120) UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','school') DEFAULT 'school',
  school_id INT NULL
);

-- One-time password-reset tokens for admin/school accounts. Only the SHA-256
-- hash of each token is stored; links expire after 60 minutes and single use.
CREATE TABLE password_resets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  ip_hash CHAR(64) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pwreset_token (token_hash),
  INDEX idx_pwreset_admin (admin_id, created_at),
  CONSTRAINT fk_pwreset_user FOREIGN KEY (admin_id) REFERENCES admin_users(admin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE school_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  school_name VARCHAR(150) NOT NULL,
  county VARCHAR(60), subcounty VARCHAR(60),
  school_type VARCHAR(40),
  contact_name VARCHAR(100),
  contact_email VARCHAR(120),
  contact_phone VARCHAR(40),
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  actor VARCHAR(100),
  role VARCHAR(20),
  action VARCHAR(60),
  entity VARCHAR(60),
  entity_id INT NULL,
  details TEXT,
  ip VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO careers (career_name, pathway) VALUES
('Doctor','STEM'),('Engineer','STEM'),('Pilot','STEM'),('Nurse','STEM'),
('Architect','STEM'),('ICT Specialist','STEM'),('Scientist','STEM'),
('Teacher','SOCIAL SCIENCES'),('Lawyer','SOCIAL SCIENCES'),('Accountant','SOCIAL SCIENCES'),
('Journalist','SOCIAL SCIENCES'),('Entrepreneur','SOCIAL SCIENCES'),
('Artist','ARTS & SPORTS'),('Athlete','ARTS & SPORTS'),('Musician','ARTS & SPORTS'),('Chef','ARTS & SPORTS');
CREATE TABLE page_views (
  view_id INT AUTO_INCREMENT PRIMARY KEY,
  page VARCHAR(120),
  path VARCHAR(255),
  career VARCHAR(120) NULL,
  query VARCHAR(120) NULL,
  referrer VARCHAR(255) NULL,
  ip_hash CHAR(64) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_views_created (created_at),
  INDEX idx_views_page (page),
  INDEX idx_views_career (career)
);

CREATE TABLE testimonials (
  testimonial_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  school VARCHAR(120),
  career VARCHAR(120),
  photo VARCHAR(255),
  photo_alt VARCHAR(255),
  quote TEXT NOT NULL,
  status ENUM('published','hidden') DEFAULT 'published',
  sort_order INT DEFAULT 100,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_testimonials_order (status, sort_order)
);

CREATE TABLE scholarships (
  scholarship_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  provider VARCHAR(160),
  level VARCHAR(60),
  eligibility TEXT,
  deadline VARCHAR(80),
  url VARCHAR(255),
  image VARCHAR(255),
  status ENUM('published','hidden') DEFAULT 'published',
  sort_order INT DEFAULT 100,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_scholarships_order (status, sort_order)
);

CREATE TABLE career_overrides (
  override_id INT AUTO_INCREMENT PRIMARY KEY,
  career_name VARCHAR(120) NOT NULL,
  pathway VARCHAR(60) NULL,
  summary VARCHAR(255) NULL,
  description TEXT NULL,
  required_subjects VARCHAR(255) NULL,
  duties TEXT NULL,
  skills TEXT NULL,
  training TEXT NULL,
  institutions TEXT NULL,
  salary_range VARCHAR(120) NULL,
  demand VARCHAR(120) NULL,
  image VARCHAR(255) NULL,
  updated_by VARCHAR(100) NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_career_override (career_name)
);

CREATE TABLE login_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bucket VARCHAR(32) NOT NULL,
  identifier CHAR(64) NOT NULL,
  ip_hash CHAR(64) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_identifier (bucket, identifier, created_at),
  INDEX idx_login_ip (bucket, ip_hash, created_at)
);

-- Query indexes for larger school datasets. Existing installs can run
-- php tools/migrate_indexes.php instead of re-importing the schema.
CREATE INDEX idx_learners_status_created ON learners (status, created_at);
CREATE INDEX idx_learners_county ON learners (county);
CREATE INDEX idx_learners_grade ON learners (grade);
CREATE INDEX idx_profiles_pathway ON career_profiles (pathway);
CREATE INDEX idx_profiles_created ON career_profiles (created_at);
CREATE INDEX idx_profiles_career ON career_profiles (career_name);
CREATE INDEX idx_profiles_guidance ON career_profiles (wants_guidance);
CREATE INDEX idx_combos_learner_id ON learner_combinations (learner_id, id);
CREATE INDEX idx_audit_created ON audit_logs (created_at);
CREATE INDEX idx_audit_action ON audit_logs (action);
CREATE INDEX idx_requests_status_created ON school_requests (status, created_at);
CREATE INDEX idx_schools_name ON schools (school_name);
