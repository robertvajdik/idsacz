-- Sign-ups from the website footer. A row is also the record of when the person agreed.
-- Run once on an existing database, after newsletter.sql.
CREATE TABLE IF NOT EXISTS `subscription_requests` (
  `email` varchar(254) NOT NULL,
  `lang` char(2) NOT NULL DEFAULT 'cs',
  `token` char(32) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `confirmed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`email`),
  UNIQUE KEY `token` (`token`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
