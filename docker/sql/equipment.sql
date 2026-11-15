SET NAMES utf8mb4;

-- Entita Equipment (vybavenie požičovne GearRent)
-- Vzťah Category 1:N Equipment: každé vybavenie patrí do práve jednej kategórie (cudzí kľúč category_id).
-- ON DELETE RESTRICT: kategóriu, v ktorej je vybavenie, databáza nedovolí zmazať.
CREATE TABLE IF NOT EXISTS `equipment`
(
    `id`            INT           NOT NULL AUTO_INCREMENT,
    `category_id`   INT           NOT NULL,
    `name`          VARCHAR(100)  NOT NULL,
    `description`   TEXT          NULL,
    `price_per_day` DECIMAL(8, 2) NOT NULL,
    `status`        VARCHAR(20)   NOT NULL DEFAULT 'available',
    PRIMARY KEY (`id`),
    KEY `idx_equipment_category` (`category_id`),
    CONSTRAINT `fk_equipment_category` FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
    ) ENGINE = InnoDB
    DEFAULT CHARSET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;

-- Ukážkové dáta
INSERT INTO `equipment` (`category_id`, `name`, `description`, `price_per_day`, `status`)
VALUES ((SELECT `id` FROM `categories` WHERE `name` = 'Bicykle'), 'Trek Marlin 7',
        'Univerzálny horský bicykel na lesné cesty aj celodenné výlety. Ľahký hliníkový rám, odpružená vidlica a hydraulické kotúčové brzdy. V cene je prilba a zámok.',
        18.00, 'available'),
       ((SELECT `id` FROM `categories` WHERE `name` = 'Bicykle'), 'Giant Talon 3',
        'Spoľahlivý horský bicykel pre začiatočníkov aj rekreačných cyklistov. Pohodlná geometria a 29" kolesá.',
        15.00, 'available'),
       ((SELECT `id` FROM `categories` WHERE `name` = 'Zimné športy'), 'Atomic Redster lyže',
        'Zjazdové lyže s viazaním pre pokročilých lyžiarov. V cene sú lyžiarske palice.',
        22.00, 'available'),
       ((SELECT `id` FROM `categories` WHERE `name` = 'Zimné športy'), 'Burton Custom snowboard',
        'Všestranný snowboard na zjazdovku aj mimo nej. Viazanie je súčasťou prenájmu.',
        25.00, 'maintenance'),
       ((SELECT `id` FROM `categories` WHERE `name` = 'Vodné športy'), 'Gumotex Seawave kajak',
        'Nafukovací dvojmiestny kajak vhodný na pokojné rieky a jazerá. V cene sú dve pádla a vesty.',
        28.00, 'available'),
       ((SELECT `id` FROM `categories` WHERE `name` = 'Kemping'), 'Hannah Tourist stan (3 osoby)',
        'Ľahký trojmiestny stan s predsieňkou. Rýchle postavenie, vhodný aj do dažďa.',
        12.00, 'available');