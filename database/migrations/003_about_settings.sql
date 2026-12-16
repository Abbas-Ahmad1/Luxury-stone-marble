-- Migration 003 — About page settings (client update, Dec 2026).
-- For an EXISTING database, run this once in phpMyAdmin (stone_marble_db).
-- INSERT IGNORE adds each key only if missing and never overwrites an
-- existing value. Fresh installs already get these keys from database.sql.
-- Seeded only with existing generic language-file text.
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
    ('about_image', 'assets/img/placeholder-about.svg'),
    ('about_title_ar', 'من نحن'),
    ('about_title_en', 'About Us'),
    ('about_text_ar', 'نحن متخصصون في توريد وتركيب وترميم الحجر والرخام، ونلتزم بأعلى معايير الجودة والحرفية في كل مشروع.'),
    ('about_text_en', 'We specialise in the supply, installation and restoration of stone and marble, committed to the highest standards of quality and craftsmanship in every project.');
