-- Texts for search engines, edited in the admin (SEO). Empty text = the built-in one is used.
-- Run once on an existing database.
CREATE TABLE IF NOT EXISTS `seo_pages` (
  `page` varchar(64) NOT NULL,
  `lang` char(2) NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `description` varchar(500) NOT NULL DEFAULT '',
  `hidden` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`page`, `lang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

CREATE TABLE IF NOT EXISTS `seo_settings` (
  `name` varchar(32) NOT NULL,
  `value` varchar(255) NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
