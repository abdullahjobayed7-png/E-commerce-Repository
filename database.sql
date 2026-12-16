-- NeonPlay Gaming Website — MySQL database
-- Import this file in phpMyAdmin, or simply open install.php in your browser
-- (the installer creates the same tables automatically).

CREATE DATABASE IF NOT EXISTS gaming_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gaming_website;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS games (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(190) NOT NULL,
    description TEXT NULL,
    category_id INT UNSIGNED NULL,
    platform VARCHAR(50) NOT NULL DEFAULT 'PC',
    size VARCHAR(50) NULL,
    version VARCHAR(50) NULL,
    image_path VARCHAR(255) NULL,
    trailer_url VARCHAR(2048) NULL,
    preview_video VARCHAR(255) NULL,
    preview_video_name VARCHAR(255) NULL,
    preview_video_size BIGINT UNSIGNED NULL,
    download_url VARCHAR(2048) NULL,
    download_file VARCHAR(255) NULL,
    download_file_name VARCHAR(255) NULL,
    download_file_size BIGINT UNSIGNED NULL,
    downloads INT UNSIGNED NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_games_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS game_screenshots (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_screenshots_game (game_id, sort_order, id),
    CONSTRAINT fk_screenshots_game FOREIGN KEY (game_id)
        REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS game_download_files (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_id INT UNSIGNED NOT NULL,
    file_type VARCHAR(20) NOT NULL DEFAULT 'ZIP',
    label VARCHAR(190) NULL,
    source VARCHAR(10) NOT NULL DEFAULT 'upload',
    stored_file VARCHAR(255) NULL,
    original_name VARCHAR(255) NULL,
    download_url VARCHAR(2048) NULL,
    size_bytes BIGINT UNSIGNED NULL,
    manual_size_text VARCHAR(50) NULL,
    downloads INT UNSIGNED NOT NULL DEFAULT 0,
    sort_order INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_download_files_game (game_id, sort_order, id),
    CONSTRAINT fk_download_files_game FOREIGN KEY (game_id)
        REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO categories (name, slug) VALUES
    ('Action', 'action'),
    ('Adventure', 'adventure'),
    ('Racing', 'racing'),
    ('Sports', 'sports'),
    ('Strategy', 'strategy'),
    ('Puzzle', 'puzzle'),
    ('RPG', 'rpg'),
    ('Shooter', 'shooter');

-- Fictional demo games only (empty download links). Edit or delete them in Admin.
INSERT INTO games (title, description, category_id, platform, size, version, image_path, download_url, downloads, is_featured)
SELECT 'Neon Racer',
       'A fictional demo racing game. Drift through glowing city streets, tune your car, and chase the fastest lap. This is sample content — edit or delete it from the Admin Dashboard.',
       id, 'PC', '1.2 GB', '1.0', 'assets/img/demo-neon-racer.svg', '', 0, 1
FROM categories WHERE slug = 'racing';

INSERT INTO games (title, description, category_id, platform, size, version, image_path, download_url, downloads, is_featured)
SELECT 'Galaxy Strike',
       'A fictional demo space shooter. Pilot a starfighter, dodge asteroid fields, and defend the galaxy. This is sample content — edit or delete it from the Admin Dashboard.',
       id, 'Android', '850 MB', '1.0', 'assets/img/demo-galaxy-strike.svg', '', 0, 1
FROM categories WHERE slug = 'shooter';

INSERT INTO games (title, description, category_id, platform, size, version, image_path, download_url, downloads, is_featured)
SELECT 'Mystic Quest',
       'A fictional demo role-playing adventure. Explore enchanted forests, solve ancient puzzles, and grow your hero. This is sample content — edit or delete it from the Admin Dashboard.',
       id, 'PlayStation', '3.5 GB', '1.0', 'assets/img/demo-mystic-quest.svg', '', 0, 0
FROM categories WHERE slug = 'rpg';
