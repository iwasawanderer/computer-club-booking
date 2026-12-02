SET NAMES utf8mb4;

INSERT INTO zones (id, name) VALUES
    (1, 'Стандарт'),
    (2, 'VIP')
ON DUPLICATE KEY UPDATE id = zones.id;

INSERT INTO computers (zone_id, label, is_bookable) VALUES
    (1, 'ПК-01', 1),
    (1, 'ПК-02', 1),
    (1, 'ПК-03', 1),
    (1, 'ПК-04', 1),
    (1, 'ПК-05', 1),
    (1, 'ПК-06', 1),
    (1, 'ПК-09', 1),
    (1, 'ПК-10', 0),
    (2, 'ПК-07', 1),
    (2, 'ПК-08', 1),
    (2, 'ПК-11', 1),
    (2, 'ПК-12', 1),
    (2, 'ПК-13', 1)
ON DUPLICATE KEY UPDATE id = computers.id;
