-- Phieu 05 dung chung DB voi Phieu 04.
-- Neu may ban chua co DB, chay file nay de tao.
-- Neu da co roi (tu Phieu 04) thi KHONG can chay lai.

CREATE DATABASE IF NOT EXISTS minishop_cse485
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE minishop_cse485;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, description)
SELECT * FROM (SELECT 'Ban phim' AS name, 'Danh muc ban phim co / membrane' AS description) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Ban phim');

INSERT INTO categories (name, description)
SELECT * FROM (SELECT 'Chuot' AS name, 'Danh muc chuot may tinh' AS description) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Chuot');

INSERT INTO categories (name, description)
SELECT * FROM (SELECT 'Man hinh' AS name, 'Danh muc man hinh' AS description) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Man hinh');
