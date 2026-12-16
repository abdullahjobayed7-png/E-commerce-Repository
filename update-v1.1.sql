-- NeonPlay v1.1 update: ZIP-file download option
-- Run this ONCE in phpMyAdmin (SQL tab) on an existing v1.0 database.
-- It only adds three new columns to the games table; existing games,
-- users and settings are not touched.
--
-- If you see an error like "Duplicate column name", the update has
-- already been applied — you can ignore it and continue.

ALTER TABLE games
    ADD COLUMN download_file VARCHAR(255) NULL AFTER download_url,
    ADD COLUMN download_file_name VARCHAR(255) NULL AFTER download_file,
    ADD COLUMN download_file_size BIGINT UNSIGNED NULL AFTER download_file_name;
