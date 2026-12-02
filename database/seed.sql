SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO zones (id, name) VALUES
    (1, 'Стандарт'),
    (2, 'VIP')
ON DUPLICATE KEY UPDATE id = zones.id;

-- Swap legacy labels in two passes so existing booking links keep their computer IDs.
UPDATE computers
SET label = CASE label
    WHEN 'ПК-07' THEN 'floor-renumber-09'
    WHEN 'ПК-08' THEN 'floor-renumber-10'
    WHEN 'ПК-09' THEN 'floor-renumber-07'
    WHEN 'ПК-10' THEN 'floor-renumber-08'
END
WHERE (zone_id = 1 AND label IN ('ПК-09', 'ПК-10'))
   OR (zone_id = 2 AND label IN ('ПК-07', 'ПК-08'));

UPDATE computers
SET label = CONCAT('ПК-', RIGHT(label, 2))
WHERE (zone_id = 1 AND label IN ('floor-renumber-07', 'floor-renumber-08'))
   OR (zone_id = 2 AND label IN ('floor-renumber-09', 'floor-renumber-10'));

INSERT INTO computers (zone_id, label, is_bookable) VALUES
    (1, 'ПК-01', 1),
    (1, 'ПК-02', 1),
    (1, 'ПК-03', 1),
    (1, 'ПК-04', 1),
    (1, 'ПК-05', 1),
    (1, 'ПК-06', 1),
    (1, 'ПК-07', 1),
    (1, 'ПК-08', 0),
    (2, 'ПК-09', 1),
    (2, 'ПК-10', 1),
    (2, 'ПК-11', 1),
    (2, 'ПК-12', 1),
    (2, 'ПК-13', 1)
ON DUPLICATE KEY UPDATE id = computers.id;

COMMIT;
