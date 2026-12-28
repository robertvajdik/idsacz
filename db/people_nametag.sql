-- Only if db/people.sql was imported before it had the column nametag. Run once.
SET NAMES utf8mb4;
ALTER TABLE `people` ADD COLUMN `nametag` varchar(100) NOT NULL DEFAULT '' AFTER `name`;
UPDATE `people` SET `nametag` = 'vilem-umlauf' WHERE `name` = 'Vilém Umlauf';
UPDATE `people` SET `nametag` = 'zdenek-kocourek' WHERE `name` = 'Zdeněk Kocourek';
UPDATE `people` SET `nametag` = 'robert-vajdik' WHERE `name` = 'Robert Vajdík';
UPDATE `people` SET `nametag` = 'pavel-gajdusek' WHERE `name` = 'Pavel Gajdůšek';
UPDATE `people` SET `nametag` = 'lenka-kocourkova' WHERE `name` = 'Lenka Kocourková';
