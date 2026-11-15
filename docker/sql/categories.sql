SET NAMES utf8mb4;

-- Entita Category (kategória vybavenia)
CREATE TABLE IF NOT EXISTS `categories`
(
    `id`          INT          NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(50)  NOT NULL,
    `description` TEXT         NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_name` (`name`)
    ) ENGINE = InnoDB
    DEFAULT CHARSET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;

-- Ukážkové dáta
INSERT INTO `categories` (`name`, `description`)
VALUES ('Bicykle', 'Horské, trekingové a mestské bicykle vrátane prilieb a zámkov.'),
       ('Zimné športy', 'Lyže, snowboardy a ďalšie vybavenie na zimné športy.'),
       ('Vodné športy', 'Kajaky, kanoe, padleboardy a plávacie vesty.'),
       ('Kemping', 'Stany, spacáky a ďalšie vybavenie na prežitie v prírode.');