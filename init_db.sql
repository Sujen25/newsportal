-- init_db.sql
CREATE DATABASE IF NOT EXISTS newsportal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE newsportal;

-- users table (site users + admin)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(255),
  password VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- categories table
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- news articles
CREATE TABLE articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  category_id INT NOT NULL,
  author VARCHAR(100),
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- reviews/comments
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  article_id INT NOT NULL,
  user_id INT NOT NULL,
  comment TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- site settings (logo path etc.)
CREATE TABLE settings (
  id INT PRIMARY KEY DEFAULT 1,
  logo_path VARCHAR(255) DEFAULT NULL,
  site_name VARCHAR(255) DEFAULT 'My News Portal'
) ENGINE=InnoDB;

-- default settings row
INSERT INTO settings (id, logo_path, site_name) VALUES (1, NULL, 'My News Portal')
  ON DUPLICATE KEY UPDATE id=id;

-- default admin user (username: admin, password: admin)
-- password hashed with PHP password_hash('admin', PASSWORD_DEFAULT).
-- Replace the hash below if you prefer another password.
INSERT INTO users (username, email, password, is_admin) VALUES
('admin', 'admin@example.com', '$2y$10$QO/6q4ls9k9g6suGexbLEO5Yb6mJqv1XoR0mZJQ6q1v9yQ0r8zQBu', 1)
ON DUPLICATE KEY UPDATE username=username;
