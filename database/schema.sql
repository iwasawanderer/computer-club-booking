CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

CREATE TABLE zones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    CONSTRAINT uq_zones_name UNIQUE (name)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

CREATE TABLE computers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    zone_id INT UNSIGNED NOT NULL,
    label VARCHAR(40) NOT NULL,
    is_bookable TINYINT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT uq_computers_label UNIQUE (label),
    CONSTRAINT chk_computers_is_bookable CHECK (is_bookable IN (0, 1)),
    CONSTRAINT fk_computers_zone FOREIGN KEY (zone_id) REFERENCES zones (id)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- Timestamps use UTC. Each booking starts on the hour and lasts one hour.
CREATE TABLE bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    computer_id INT UNSIGNED NOT NULL,
    starts_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT (UTC_TIMESTAMP()),
    cancelled_at DATETIME NULL,
    -- Keep cancelled bookings in the history while releasing their slot.
    occupied_at DATETIME GENERATED ALWAYS AS (
        CASE WHEN cancelled_at IS NULL THEN starts_at ELSE NULL END
    ) VIRTUAL,
    CONSTRAINT uq_bookings_slot UNIQUE (computer_id, occupied_at),
    CONSTRAINT chk_bookings_whole_hour CHECK (MINUTE(starts_at) = 0 AND SECOND(starts_at) = 0),
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users (id),
    CONSTRAINT fk_bookings_computer FOREIGN KEY (computer_id) REFERENCES computers (id),
    INDEX idx_bookings_user_start (user_id, starts_at),
    INDEX idx_bookings_start (starts_at)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;
