SET NAMES utf8mb4;

-- Entita Equipment (vybavenie požičovne GearRent)
CREATE TABLE IF NOT EXISTS `equipment`
(
    `id`            INT           NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(100)  NOT NULL,
    `category`      VARCHAR(50)   NOT NULL,
    `description`   TEXT          NULL,
    `price_per_day` DECIMAL(8, 2) NOT NULL,
    `status`        VARCHAR(20)   NOT NULL DEFAULT 'available',
    PRIMARY KEY (`id`)
    ) ENGINE = InnoDB
    DEFAULT CHARSET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;

-- Ukážkové dáta
INSERT INTO `equipment` (`name`, `category`, `description`, `price_per_day`, `status`)
VALUES ('Trek Marlin 7', 'Bicykle',
        'Univerzálny horský bicykel na lesné cesty aj celodenné výlety. Ľahký hliníkový rám, odpružená vidlica a hydraulické kotúčové brzdy. V cene je prilba a zámok.',
        18.00, 'available'),
       ('Giant Talon 3', 'Bicykle',
        'Spoľahlivý horský bicykel pre začiatočníkov aj rekreačných cyklistov. Pohodlná geometria a 29" kolesá.',
        15.00, 'available'),
       ('Atomic Redster lyže', 'Zimné športy',
        'Zjazdové lyže s viazaním pre pokročilých lyžiarov. V cene sú lyžiarske palice.',
        22.00, 'available'),
       ('Burton Custom snowboard', 'Zimné športy',
        'Všestranný snowboard na zjazdovku aj mimo nej. Viazanie je súčasťou prenájmu.',
        25.00, 'maintenance'),
       ('Gumotex Seawave kajak', 'Vodné športy',
        'Nafukovací dvojmiestny kajak vhodný na pokojné rieky a jazerá. V cene sú dve pádla a vesty.',
        28.00, 'available'),
       ('Hannah Tourist stan (3 osoby)', 'Kemping',
        'Ľahký trojmiestny stan s predsieňkou. Rýchle postavenie, vhodný aj do dažďa.',
        12.00, 'available');