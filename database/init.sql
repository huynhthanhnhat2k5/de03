SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS de04_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE de04_db;

CREATE TABLE IF NOT EXISTS `user` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` (name)
SELECT * FROM (SELECT 'Huỳnh Thanh Nhất' AS name) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `user` LIMIT 1);

INSERT INTO `user` (name)
SELECT * FROM (SELECT 'Nguyễn Văn An' AS name) AS tmp
WHERE (SELECT COUNT(*) FROM `user`) = 1;

INSERT INTO `user` (name)
SELECT * FROM (SELECT 'Trần Thị Bình' AS name) AS tmp
WHERE (SELECT COUNT(*) FROM `user`) = 2;
