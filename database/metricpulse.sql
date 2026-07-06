-- ============================================================
--  METRICPULSE — Unified Database Schema
--  Merges: CareerCompass (career-advisor) + MetricPulse Analytics
--  Compatible with MySQL 5.7+ / MariaDB 10.3+
--
--  Import in phpMyAdmin, or run:
--    mysql -u root -e "SOURCE database/metricpulse.sql"
-- ============================================================

CREATE DATABASE IF NOT EXISTS metricpulse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE metricpulse;

SET SESSION sql_mode = '';

-- ============================================================
-- SECTION 1 — METRICPULSE ANALYTICS (dashboard / marketer side)
-- Tracks the CareerCompass site's presence across: Facebook,
-- Instagram, Reddit, Twitter/X, and the CareerCompass Website itself.
-- ============================================================

-- ─── ANALYTICS USERS (marketers / analysts who log into the dashboard) ───
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    avatar       VARCHAR(10)  DEFAULT NULL,
    plan         ENUM('free','pro','agency') DEFAULT 'free',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── SOCIAL / CHANNEL ACCOUNTS ────────────────────────────
-- platform values used across this app: facebook, instagram, reddit, twitter, website
CREATE TABLE IF NOT EXISTS social_accounts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    platform     VARCHAR(30)  NOT NULL,
    handle       VARCHAR(100) DEFAULT NULL,
    access_token TEXT         DEFAULT NULL,
    followers    INT          DEFAULT 0,
    growth_pct   DECIMAL(5,2) DEFAULT 0.00,
    connected    TINYINT(1)   DEFAULT 0,
    synced_at    DATETIME     DEFAULT NULL,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_user_platform (user_id, platform)
) ENGINE=InnoDB;

-- ─── CAMPAIGNS ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS campaigns (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    name         VARCHAR(200) NOT NULL,
    platform     VARCHAR(50)  NOT NULL,
    budget       DECIMAL(10,2) DEFAULT 0.00,
    spent        DECIMAL(10,2) DEFAULT 0.00,
    conversions  INT           DEFAULT 0,
    roi          DECIMAL(6,2)  DEFAULT 0.00,
    status       ENUM('draft','active','paused','completed') DEFAULT 'draft',
    start_date   DATE          DEFAULT NULL,
    end_date     DATE          DEFAULT NULL,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── POSTS (content planner) ─────────────────────────────
CREATE TABLE IF NOT EXISTS posts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    platform     VARCHAR(50)  NOT NULL,
    content      TEXT         NOT NULL,
    likes        INT          DEFAULT 0,
    comments     INT          DEFAULT 0,
    shares       INT          DEFAULT 0,
    reach        INT          DEFAULT 0,
    impressions  INT          DEFAULT 0,
    status       ENUM('draft','scheduled','published') DEFAULT 'draft',
    scheduled_at DATETIME     DEFAULT NULL,
    published_at DATETIME     DEFAULT NULL,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── METRICS (daily snapshots) ───────────────────────────
CREATE TABLE IF NOT EXISTS metrics (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    platform     VARCHAR(50)  NOT NULL,
    metric_date  DATE         NOT NULL,
    reach        INT          DEFAULT 0,
    impressions  INT          DEFAULT 0,
    clicks       INT          DEFAULT 0,
    followers    INT          DEFAULT 0,
    engagement   DECIMAL(5,2) DEFAULT 0.00,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_daily (user_id, platform, metric_date)
) ENGINE=InnoDB;

-- ─── REPORTS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reports (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    report_type  VARCHAR(100) NOT NULL,
    date_from    DATE         DEFAULT NULL,
    date_to      DATE         DEFAULT NULL,
    format       ENUM('pdf','csv') DEFAULT 'pdf',
    file_path    VARCHAR(255) DEFAULT NULL,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── NOTIFICATIONS ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS notifications (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    message      VARCHAR(255) NOT NULL,
    type         VARCHAR(50)  DEFAULT 'info',
    is_read      TINYINT(1)   DEFAULT 0,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── AUDIENCE SNAPSHOTS ──────────────────────────────────
CREATE TABLE IF NOT EXISTS audience_data (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    snapshot_date DATE        NOT NULL,
    age_18_24     INT DEFAULT 0,
    age_25_34     INT DEFAULT 0,
    age_35_44     INT DEFAULT 0,
    age_45_54     INT DEFAULT 0,
    age_55_plus   INT DEFAULT 0,
    gender_male   INT DEFAULT 0,
    gender_female INT DEFAULT 0,
    gender_other  INT DEFAULT 0,
    top_country   VARCHAR(50) DEFAULT NULL,
    created_at    DATETIME   DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ============================================================
-- SECTION 2 — CAREERCOMPASS (public career-advisor site)
-- Note: the site's own "users" table is named `site_users` here
-- to avoid clashing with the analytics `users` table above.
-- ============================================================

-- ─── SITE USERS (students + site admins) ─────────────────
CREATE TABLE IF NOT EXISTS site_users (
  user_id     INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100)  NOT NULL,
  email       VARCHAR(100)  NOT NULL UNIQUE,
  password    VARCHAR(255)  NOT NULL,
  role        ENUM('student','admin') DEFAULT 'student',
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── CAREER PATHS ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS career_paths (
  career_id       INT AUTO_INCREMENT PRIMARY KEY,
  title           VARCHAR(150) NOT NULL,
  level           ENUM('After 10th','After 12th','Degree') NOT NULL,
  stream          VARCHAR(100),
  description     TEXT,
  required_degree VARCHAR(100),
  job_roles       TEXT,
  further_study   TEXT,
  avg_salary      VARCHAR(50),
  duration        VARCHAR(50),
  created_at      DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── ROADMAPS ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS roadmaps (
  roadmap_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  title       VARCHAR(100) NOT NULL,
  steps       TEXT,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES site_users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── BLOGS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS blogs (
  blog_id      INT AUTO_INCREMENT PRIMARY KEY,
  author_id    INT NOT NULL,
  title        VARCHAR(150) NOT NULL,
  content      TEXT NOT NULL,
  excerpt      VARCHAR(300),
  tags         VARCHAR(200),
  category     VARCHAR(80),
  cover_emoji  VARCHAR(10) DEFAULT '📘',
  status       ENUM('draft','published') DEFAULT 'draft',
  published_at DATETIME,
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES site_users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─── FEEDBACK ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS feedback (
  feedback_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT,
  name         VARCHAR(100),
  email        VARCHAR(100),
  rating       TINYINT DEFAULT 5,
  message      TEXT NOT NULL,
  status       ENUM('pending','reviewed') DEFAULT 'pending',
  submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES site_users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ─── CONTACT MESSAGES ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS contact_messages (
  contact_id   INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(100) NOT NULL,
  email        VARCHAR(100) NOT NULL,
  subject      VARCHAR(150),
  message      TEXT NOT NULL,
  submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─── ADS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS ads (
  ad_id       INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  image_path  VARCHAR(255),
  link_url    VARCHAR(255),
  alt_text    VARCHAR(200),
  position    ENUM('header_banner','footer_banner') NOT NULL,
  is_active   TINYINT(1) DEFAULT 1,
  start_date  DATE,
  end_date    DATE,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ============================================================
-- SECTION 3 — SEED DATA
-- ============================================================

-- ── Analytics demo login: demo@metricpulse.app / demo1234 ──
INSERT INTO users (name, email, password, avatar, plan) VALUES
('Alex Johnson', 'demo@metricpulse.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'AJ', 'pro');

SET @uid = LAST_INSERT_ID();

-- Channels tracked for CareerCompass: Facebook, Instagram, Reddit, Twitter/X, and the Website itself
INSERT INTO social_accounts (user_id, platform, handle, followers, growth_pct, connected) VALUES
(@uid, 'facebook',  'CareerCompass',        18200, 3.20,  1),
(@uid, 'instagram', '@careercompass',       24800, 12.40, 1),
(@uid, 'reddit',    'u/CareerCompassHQ',     6200, 9.10,  1),
(@uid, 'twitter',   '@careercompass',        9400, 7.80,  1),
(@uid, 'website',   'careercompass.example', 15600, 5.60, 1);

INSERT INTO campaigns (user_id, name, platform, budget, spent, conversions, roi, status, start_date, end_date) VALUES
(@uid, 'Stream Selection Awareness',   'Instagram',      5000.00, 3200.00, 284, 220.00, 'active',    '2025-05-01', '2025-07-31'),
(@uid, 'CareerCompass Brand Push',     'Facebook',       8000.00, 8000.00, 621, 180.00, 'completed', '2025-04-01', '2025-06-30'),
(@uid, 'r/CareerGuidance AMA Series',  'Reddit',         3500.00, 1800.00,  92, 145.00, 'active',    '2025-06-01', '2025-08-31'),
(@uid, 'Exam Season Retargeting',      'Twitter',        2000.00, 2000.00, 198, 310.00, 'completed', '2025-03-01', '2025-05-31'),
(@uid, 'Site SEO & Content Push',      'Career Advisor', 4000.00,  900.00,  48,  60.00, 'active',    '2025-06-01', '2025-12-31');

INSERT INTO posts (user_id, platform, content, likes, comments, shares, reach, impressions, status, published_at) VALUES
(@uid, 'Instagram',      'Behind-the-scenes: how students pick their stream 🎯', 4821, 312, 198, 42000, 78000, 'published', '2025-06-10 09:00:00'),
(@uid, 'Facebook',       'How CareerCompass helped 1000+ students find their path', 2190, 445, 623, 31000, 55000, 'published', '2025-06-08 14:00:00'),
(@uid, 'Reddit',         'AMA: Ask our career counsellors anything about MCA vs MBA', 1120, 340, 88, 15000, 21000, 'published', '2025-06-06 12:00:00'),
(@uid, 'Twitter',        'Thread: 10 career mistakes students make after 12th', 1892, 201, 987, 18000, 34000, 'published', '2025-06-05 11:00:00'),
(@uid, 'Career Advisor', 'New blog: Top 10 Career Options After 12th Science', 892, 134, 211, 9800, 16000, 'published', '2025-06-03 10:00:00'),
(@uid, 'Instagram',      'New feature drop 🎉 — introducing AI Roadmap Builder!', 0, 0, 0, 0, 0, 'scheduled', '2025-06-18 09:00:00'),
(@uid, 'Reddit',         'Poll: What is your biggest challenge picking a career?', 0, 0, 0, 0, 0, 'draft', '2025-06-19 11:00:00');

INSERT INTO metrics (user_id, platform, metric_date, reach, impressions, clicks, followers, engagement) VALUES
(@uid,'instagram','2025-06-10',4200,8100,320,24600,7.2),
(@uid,'instagram','2025-06-11',5800,10200,410,24650,7.5),
(@uid,'instagram','2025-06-12',4900,9100,380,24680,6.9),
(@uid,'instagram','2025-06-13',6200,11500,490,24720,8.1),
(@uid,'instagram','2025-06-14',7100,13200,560,24760,8.4),
(@uid,'instagram','2025-06-15',8400,15100,620,24790,9.1),
(@uid,'instagram','2025-06-16',6800,12400,510,24800,7.8),
(@uid,'facebook', '2025-06-10',3100,6200,210,18100,4.1),
(@uid,'facebook', '2025-06-11',2900,5800,190,18120,3.8),
(@uid,'facebook', '2025-06-12',3400,6800,230,18140,4.4),
(@uid,'facebook', '2025-06-13',4100,8100,280,18160,5.1),
(@uid,'facebook', '2025-06-14',3800,7600,260,18180,4.8),
(@uid,'facebook', '2025-06-15',2600,5200,180,18190,3.5),
(@uid,'facebook', '2025-06-16',2200,4400,160,18200,3.1),
(@uid,'reddit',   '2025-06-10',1200,2400, 90, 5900,3.9),
(@uid,'reddit',   '2025-06-11',1400,2800,110, 5950,4.3),
(@uid,'reddit',   '2025-06-12',1100,2200, 80, 6000,3.6),
(@uid,'reddit',   '2025-06-13',1800,3600,140, 6080,5.0),
(@uid,'reddit',   '2025-06-14',2100,4200,160, 6140,5.6),
(@uid,'reddit',   '2025-06-15',1700,3400,130, 6180,4.8),
(@uid,'reddit',   '2025-06-16',1500,3000,115, 6200,4.4),
(@uid,'twitter',  '2025-06-10',1800,3600,140,9340,5.2),
(@uid,'twitter',  '2025-06-11',2100,4200,160,9350,5.8),
(@uid,'twitter',  '2025-06-12',1600,3200,120,9360,4.9),
(@uid,'twitter',  '2025-06-13',2400,4800,185,9370,6.3),
(@uid,'twitter',  '2025-06-14',2900,5800,210,9380,7.1),
(@uid,'twitter',  '2025-06-15',2200,4400,170,9390,6.0),
(@uid,'twitter',  '2025-06-16',1900,3800,145,9400,5.4),
(@uid,'website',  '2025-06-10',3400,3400,410,15200,6.1),
(@uid,'website',  '2025-06-11',3900,3900,460,15280,6.4),
(@uid,'website',  '2025-06-12',3600,3600,430,15340,6.0),
(@uid,'website',  '2025-06-13',4300,4300,510,15420,6.8),
(@uid,'website',  '2025-06-14',4700,4700,560,15490,7.2),
(@uid,'website',  '2025-06-15',5100,5100,610,15550,7.6),
(@uid,'website',  '2025-06-16',4400,4400,520,15600,6.9);

INSERT INTO notifications (user_id, message, type, is_read) VALUES
(@uid, 'Instagram report is ready to download', 'report', 0),
(@uid, 'Campaign "CareerCompass Brand Push" hit budget cap', 'campaign', 0),
(@uid, 'New follower milestone: 25K on Instagram', 'milestone', 1);

INSERT INTO audience_data (user_id, snapshot_date, age_18_24, age_25_34, age_35_44, age_45_54, age_55_plus, gender_male, gender_female, gender_other, top_country) VALUES
(@uid, '2025-06-16', 58, 24, 10, 6, 2, 51, 44, 5, 'India');

-- ── CareerCompass default admin: admin@careercompass.com / admin123 ──
INSERT INTO site_users (name, email, password, role) VALUES
('Admin', 'admin@careercompass.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ── Seed: Sample Career Paths ─────────────────────────────
INSERT INTO career_paths (title, level, stream, description, required_degree, job_roles, further_study, avg_salary, duration) VALUES
('Science (PCM)', 'After 10th', 'Science', 'Physics, Chemistry, Maths stream for engineering aspirants.', '10th Pass', 'Student', 'B.Tech, B.Sc, BCA', '—', '2 years'),
('Science (PCB)', 'After 10th', 'Science', 'Physics, Chemistry, Biology stream for medical aspirants.', '10th Pass', 'Student', 'MBBS, BPharm, Nursing', '—', '2 years'),
('Commerce', 'After 10th', 'Commerce', 'Accounts, Economics, Business Studies.', '10th Pass', 'Student', 'B.Com, BBA, CA', '—', '2 years'),
('Arts / Humanities', 'After 10th', 'Arts', 'History, Geography, Political Science, Psychology.', '10th Pass', 'Student', 'BA, Law, Journalism', '—', '2 years'),
('B.Tech / B.E.', 'After 12th', 'Science (PCM)', 'Bachelor of Technology in various engineering disciplines.', '12th Science (PCM)', 'Software Engineer, Civil Engineer, Mech Engineer', 'M.Tech, MBA, MS Abroad', '₹4–12 LPA', '4 years'),
('MBBS', 'After 12th', 'Science (PCB)', 'Bachelor of Medicine and Surgery.', '12th Science (PCB)', 'Doctor, Surgeon, Researcher', 'MD, MS, DM', '₹8–25 LPA', '5.5 years'),
('BCA', 'After 12th', 'Science / Commerce', 'Bachelor of Computer Applications.', '12th Any Stream', 'Programmer, Web Developer, DBA', 'MCA, M.Sc CS, MBA IT', '₹3–8 LPA', '3 years'),
('B.Com', 'After 12th', 'Commerce', 'Bachelor of Commerce.', '12th Commerce', 'Accountant, Auditor, Finance Analyst', 'M.Com, MBA, CA, CPA', '₹2–6 LPA', '3 years'),
('BBA', 'After 12th', 'Commerce / Arts', 'Bachelor of Business Administration.', '12th Any Stream', 'Manager, Entrepreneur, HR', 'MBA, PGDM', '₹3–7 LPA', '3 years'),
('BA / B.Sc', 'After 12th', 'Arts / Science', 'General undergraduate in Arts or Science.', '12th Any Stream', 'Teacher, Researcher, Civil Services', 'MA, M.Sc, PhD, LLB', '₹2–5 LPA', '3 years'),
('Software Engineer', 'Degree', 'Engineering / CS', 'Design, develop and maintain software systems.', 'B.Tech CS / BCA / B.Sc CS', 'Junior Dev, Senior Dev, Architect', 'M.Tech, MS, MBA', '₹5–30 LPA', 'Career'),
('Data Scientist', 'Degree', 'Engineering / CS / Stats', 'Analyse data using ML and statistical models.', 'B.Tech / B.Sc Stats / BCA', 'Data Analyst, ML Engineer, AI Researcher', 'M.Tech AI/ML, MS Data Science', '₹6–35 LPA', 'Career'),
('CA (Chartered Accountant)', 'Degree', 'Commerce', 'Professional accountancy and finance certification.', 'B.Com / BBA / Any Graduate', 'Auditor, Finance Manager, CFO', 'ACCA, CFA, MBA Finance', '₹7–25 LPA', 'Career'),
('Doctor (MD/MS)', 'Degree', 'Medical', 'Postgraduate medical specialisation.', 'MBBS', 'Specialist Doctor, Surgeon, Consultant', 'DM, MCh, Fellowship', '₹15–60 LPA', 'Career');

-- ── Seed: Sample Blogs ────────────────────────────────────
INSERT INTO blogs (author_id, title, content, excerpt, tags, category, cover_emoji, status, published_at) VALUES
(1, 'How to Choose Between Science and Commerce After 10th', 'Choosing the right stream after 10th is one of the most critical decisions...\n\nScience stream opens doors to engineering (B.Tech), medicine (MBBS), research, and technology careers. If you enjoy solving problems, experimenting, and have a strong interest in math or biology, Science is for you.\n\nCommerce stream leads to CA, MBA, finance, banking, and business careers. If you love economics, accounts, and entrepreneurship, Commerce suits you best.\n\nArts/Humanities is perfect for those interested in law, civil services, journalism, psychology, and social work.\n\nKey factors to consider:\n1. Your interest and passion\n2. Career goals and job market\n3. Academic strengths\n4. Parental guidance\n\nRemember — there is no "better" stream. The best stream is the one that aligns with your strengths and goals.', 'Choosing between Science and Commerce after 10th is a life-changing decision. Here is a complete guide to help you decide.', 'stream selection,10th,career,science,commerce', 'Career Guidance', '🎯', 'published', NOW()),
(1, 'Top 10 Career Options After 12th Science (PCM)', 'If you are a PCM student wondering what to do after 12th, you have more options than just B.Tech...\n\n1. B.Tech/B.E. — Most popular choice for engineering roles\n2. B.Sc — For research and academic paths\n3. BCA — For software and IT careers\n4. NDA — For defence services\n5. Merchant Navy — Lucrative maritime career\n6. B.Arch — Architecture for creative minds\n7. Pilot Training — Aviation career\n8. BSc Forensic Science — Crime investigation\n9. BSc Data Science — Future-ready analytics career\n10. BCA + MCA — Full computer applications path\n\nChoose based on your interest, budget, and long-term vision.', 'PCM students have more than just B.Tech as an option. Explore top 10 career paths available after 12th Science.', 'PCM,12th science,career options,B.Tech,BCA', 'Career Guidance', '🔬', 'published', NOW()),
(1, 'MCA vs MBA: Which is Better for a BCA Graduate?', 'After completing BCA, two paths are most popular — MCA and MBA. Both are excellent but serve very different goals.\n\nMCA (Master of Computer Applications):\n- Technical depth in programming, databases, networking\n- Best for software developers, system architects\n- Average salary: ₹5–18 LPA\n- Top recruiters: TCS, Infosys, Wipro, startups\n\nMBA (Master of Business Administration):\n- Management, leadership, strategy, marketing\n- Best for those wanting to move into management or entrepreneurship\n- Average salary: ₹6–25 LPA (top B-schools)\n- Top recruiters: Consulting firms, banks, FMCG companies\n\nVerdict: If you love coding → MCA. If you want to lead teams and build businesses → MBA. If you want both → MCA + MBA dual degree or MBA with IT specialization.', 'MCA vs MBA is the most common dilemma for BCA graduates. This guide breaks down both options to help you decide.', 'MCA,MBA,BCA,postgraduate,career', 'Higher Education', '🎓', 'published', NOW());

-- ── Seed: Sample Ads ─────────────────────────────────────
INSERT INTO ads (title, image_path, link_url, alt_text, position, is_active) VALUES
('Header Promo', '', 'https://example.com', 'Special Offer — Click to Learn More', 'header_banner', 1),
('Footer Promo', '', 'https://example.com', 'Explore Our Partner Courses', 'footer_banner', 1);
