-- Migration 002 — hero section settings (Dec 2026).
-- Adds the DB-driven hero fields: hero image + title/description (AR/EN).
-- For an EXISTING database, run this once in phpMyAdmin (stone_marble_db).
-- INSERT IGNORE adds each key only if it is missing and never overwrites
-- an existing value or deletes any record. Fresh installs already get
-- these keys from database.sql.
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
    ('hero_image', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1800&q=80'),
    ('hero_title_ar', 'جمال الحجر.. وفخامة الرخام'),
    ('hero_title_en', 'The Beauty of Stone. The Luxury of Marble.'),
    ('hero_description_ar', 'نقدم خدمات توريد وتركيب وترميم الحجر والرخام بأعلى معايير الجودة والاحترافية.'),
    ('hero_description_en', 'We provide professional stone and marble supply, installation, and restoration services with exceptional quality.');
