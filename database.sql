-- ============================================================================
-- Luxury Stone & Marble Contractor Website — Saudi Arabia
-- Database: stone_marble_db
-- Stage 1 — schema + settings seed only.
-- No admin account is created here. Admin creation comes via a secure
-- setup script in a later stage. Never store a plain-text password.
-- Statistics are placeholders (0) — NOT real business figures.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS stone_marble_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE stone_marble_db;

-- ----------------------------------------------------------------------------
-- admins
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- services
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title_ar VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_ar TEXT NOT NULL,
    description_en TEXT NOT NULL,
    image VARCHAR(255) NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_services_status (status),
    KEY idx_services_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- projects
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title_ar VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    description_ar TEXT NOT NULL,
    description_en TEXT NOT NULL,
    location VARCHAR(255) NULL,
    category VARCHAR(100) NULL,
    image VARCHAR(255) NULL,
    completion_date DATE NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_projects_status (status),
    KEY idx_projects_category (category),
    KEY idx_projects_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- gallery
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS gallery (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    image VARCHAR(255) NOT NULL,
    caption_ar VARCHAR(255) NULL,
    caption_en VARCHAR(255) NULL,
    category VARCHAR(100) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_gallery_status (status),
    KEY idx_gallery_category (category),
    KEY idx_gallery_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- quotations
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS quotations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    city VARCHAR(100) NOT NULL,
    service_id INT UNSIGNED NULL,
    project_details TEXT NOT NULL,
    status ENUM('pending', 'contacted', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_quotations_service_id (service_id),
    KEY idx_quotations_status (status),
    KEY idx_quotations_created_at (created_at),
    CONSTRAINT fk_quotations_service_id
        FOREIGN KEY (service_id) REFERENCES services (id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- messages
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_messages_is_read (is_read),
    KEY idx_messages_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- testimonials
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(150) NOT NULL,
    image VARCHAR(255) NULL,
    location VARCHAR(150) NULL,
    review_ar TEXT NOT NULL,
    review_en TEXT NOT NULL,
    rating TINYINT NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_testimonials_status (status),
    CONSTRAINT chk_testimonials_rating CHECK (rating IS NULL OR (rating >= 1 AND rating <= 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- settings (key-value)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_settings_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Settings seed
-- Statistics below are DEMO / placeholder values (0) until the owner
-- supplies real figures in the admin panel. Do not treat them as facts.
-- Location is intentionally empty — the owner supplies it in Settings.
-- ----------------------------------------------------------------------------
INSERT INTO settings (setting_key, setting_value) VALUES
    ('business_name_ar', 'معلم حجر والرخام'),
    ('business_name_en', 'Stone & Marble Specialist'),
    ('tagline_ar', 'توريد وتركيب وترميم الحجر والرخام بأعلى معايير الجودة والاحترافية.'),
    ('tagline_en', 'Premium Stone & Marble Supply, Installation & Restoration.'),
    ('whatsapp', '+966500109562'),
    ('phone', '+966500109562'),
    ('location_ar', ''),
    ('location_en', ''),
    ('stats_services', '0'),
    ('stats_projects', '0'),
    ('stats_experience', '0'),
    ('stats_support', '0')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Hero section (DB-driven, Dec 2026). INSERT IGNORE so re-importing
-- database.sql never overwrites an admin's hero image/text.
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
    ('hero_image', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1800&q=80'),
    ('hero_title_ar', 'جمال الحجر.. وفخامة الرخام'),
    ('hero_title_en', 'The Beauty of Stone. The Luxury of Marble.'),
    ('hero_description_ar', 'نقدم خدمات توريد وتركيب وترميم الحجر والرخام بأعلى معايير الجودة والاحترافية.'),
    ('hero_description_en', 'We provide professional stone and marble supply, installation, and restoration services with exceptional quality.');

-- ----------------------------------------------------------------------------
-- Stage 2 — DEMO seed data (clearly marked, editable from the admin panel).
-- These 5 services, 4 projects and 4 gallery images exist only so the
-- homepage is not empty after import. They are NOT real completed work
-- of this business. The owner replaces them with real content.
-- Each INSERT is guarded by NOT EXISTS so re-importing database.sql
-- does not duplicate the demo rows.
-- Image URLs are stock photos (Unsplash, verified HTTP 200).
-- ----------------------------------------------------------------------------

INSERT INTO services (title_ar, title_en, description_ar, description_en, image, status, sort_order)
SELECT 'تركيب البلاط', 'Tile Installation',
    'تركيب دقيق للبلاط للأرضيات والجدران بتشطيب نظيف ومتين.',
    'Precise tile installation for floors and walls with a clean, durable finish.',
    'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1200&q=80',
    'published', 1
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title_en = 'Tile Installation');

INSERT INTO services (title_ar, title_en, description_ar, description_en, image, status, sort_order)
SELECT 'تركيب الرخام', 'Marble Installation',
    'تركيب الرخام للمداخل والأرضيات وأسطح العمل بتشطيب فاخر.',
    'Marble installation for entrances, floors and countertops with a premium finish.',
    'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1200&q=80',
    'published', 2
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title_en = 'Marble Installation');

INSERT INTO services (title_ar, title_en, description_ar, description_en, image, status, sort_order)
SELECT 'أعمال الحجر', 'Stone Work',
    'أعمال حجر للواجهات والجدران الداخلية والخارجية بجودة عالية.',
    'Stone work for facades and interior and exterior walls, built to a high standard.',
    'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=80',
    'published', 3
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title_en = 'Stone Work');

INSERT INTO services (title_ar, title_en, description_ar, description_en, image, status, sort_order)
SELECT 'تلميع الرخام', 'Marble Polishing',
    'تلميع الرخام لاستعادة اللمعان والجمال الطبيعي.',
    'Marble polishing to restore natural shine and beauty.',
    'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
    'published', 4
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title_en = 'Marble Polishing');

INSERT INTO services (title_ar, title_en, description_ar, description_en, image, status, sort_order)
SELECT 'إصلاح الأضرار', 'Damage Repair',
    'إصلاح الشقوق والكسور والأضرار في الحجر والرخام.',
    'Repair of cracks, chips and damage in stone and marble.',
    'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
    'published', 5
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title_en = 'Damage Repair');

INSERT INTO projects (title_ar, title_en, description_ar, description_en, location, category, image, status, sort_order)
SELECT 'واجهة فيلا حجرية فاخرة (تجريبي)', 'Luxury Stone Villa Facade (Demo)',
    'مشروع تجريبي — واجهة حجرية لفيلا فاخرة.',
    'Demo project — stone facade for a luxury villa.',
    'Riyadh', 'Villa',
    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
    'published', 1
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title_en = 'Luxury Stone Villa Facade (Demo)');

INSERT INTO projects (title_ar, title_en, description_ar, description_en, location, category, image, status, sort_order)
SELECT 'أرضيات رخام سكنية (تجريبي)', 'Marble Floor Residence (Demo)',
    'مشروع تجريبي — أرضيات رخام لمسكن.',
    'Demo project — marble flooring for a residence.',
    'Jeddah', 'Residential',
    'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=80',
    'published', 2
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title_en = 'Marble Floor Residence (Demo)');

INSERT INTO projects (title_ar, title_en, description_ar, description_en, location, category, image, status, sort_order)
SELECT 'تكسية حجرية لفيلا (تجريبي)', 'Stone Cladding Villa (Demo)',
    'مشروع تجريبي — تكسية حجرية لواجهة فيلا.',
    'Demo project — stone cladding for a villa facade.',
    'Riyadh', 'Villa',
    'https://images.unsplash.com/photo-1600585152220-90363fe7e115?auto=format&fit=crop&w=1200&q=80',
    'published', 3
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title_en = 'Stone Cladding Villa (Demo)');

INSERT INTO projects (title_ar, title_en, description_ar, description_en, location, category, image, status, sort_order)
SELECT 'رخام بهو فندقي (تجريبي)', 'Hotel Lobby Marble (Demo)',
    'مشروع تجريبي — رخام لبهو تجاري.',
    'Demo project — marble for a commercial lobby.',
    'Dammam', 'Commercial',
    'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1200&q=80',
    'published', 4
WHERE NOT EXISTS (SELECT 1 FROM projects WHERE title_en = 'Hotel Lobby Marble (Demo)');

INSERT INTO gallery (image, caption_ar, caption_en, category, sort_order, status)
SELECT 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=1200&q=80',
    'واجهة مبنى حجرية فاخرة', 'Luxury stone building facade', 'facade', 1, 'published'
WHERE NOT EXISTS (SELECT 1 FROM gallery WHERE caption_en = 'Luxury stone building facade');

INSERT INTO gallery (image, caption_ar, caption_en, category, sort_order, status)
SELECT 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80',
    'أرضيات رخام', 'Marble flooring', 'flooring', 2, 'published'
WHERE NOT EXISTS (SELECT 1 FROM gallery WHERE caption_en = 'Marble flooring');

INSERT INTO gallery (image, caption_ar, caption_en, category, sort_order, status)
SELECT 'https://images.unsplash.com/photo-1600121848594-d8644e57abab?auto=format&fit=crop&w=1200&q=80',
    'درج رخام', 'Marble staircase', 'staircase', 3, 'published'
WHERE NOT EXISTS (SELECT 1 FROM gallery WHERE caption_en = 'Marble staircase');

INSERT INTO gallery (image, caption_ar, caption_en, category, sort_order, status)
SELECT 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80',
    'تركيب حجر احترافي', 'Professional stone installation', 'installation', 4, 'published'
WHERE NOT EXISTS (SELECT 1 FROM gallery WHERE caption_en = 'Professional stone installation');

