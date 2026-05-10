CREATE DATABASE IF NOT EXISTS native_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE native_cms;

CREATE TABLE roles (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) UNIQUE NOT NULL);
CREATE TABLE permissions (id INT AUTO_INCREMENT PRIMARY KEY, perm_key VARCHAR(100) UNIQUE NOT NULL);
CREATE TABLE role_permissions (role_id INT, permission_id INT, PRIMARY KEY(role_id,permission_id));

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT DEFAULT 1,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  avatar VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) DEFAULT NULL,
  content MEDIUMTEXT,
  seo_title VARCHAR(255) DEFAULT NULL,
  seo_description TEXT,
  status ENUM('draft','published') DEFAULT 'draft',
  user_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pages LIKE posts;
ALTER TABLE pages MODIFY status ENUM('draft','published') DEFAULT 'published';

CREATE TABLE media (id INT AUTO_INCREMENT PRIMARY KEY, filename VARCHAR(255), mime VARCHAR(100), size BIGINT, uploaded_by INT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE faq (id INT AUTO_INCREMENT PRIMARY KEY, question VARCHAR(255), answer TEXT, sort_order INT DEFAULT 0);
CREATE TABLE settings (`key` VARCHAR(100) PRIMARY KEY, `value` TEXT);
CREATE TABLE notifications (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, title VARCHAR(255), body TEXT, is_read TINYINT(1) DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE analytics (id INT AUTO_INCREMENT PRIMARY KEY, page VARCHAR(255), ip VARCHAR(45), ua TEXT, visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE chatbot_messages (id INT AUTO_INCREMENT PRIMARY KEY, user_name VARCHAR(100), message TEXT, response TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE comments (id INT AUTO_INCREMENT PRIMARY KEY, post_id INT, author VARCHAR(100), content TEXT, status ENUM('pending','approved','spam') DEFAULT 'pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

INSERT INTO roles(name) VALUES ('Super Admin'), ('Editor');
INSERT INTO users(name,email,password,role_id) VALUES ('Administrator','admin@example.com','$2y$10$Qf3NE0sM5V7M8f0UkN74reM9QYel7GBAtD4s.rgS0Ba4vgyX5k1W6',1);
INSERT INTO permissions(perm_key) VALUES ('posts.create'),('posts.edit'),('posts.delete'),('users.manage'),('settings.manage');
