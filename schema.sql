-- CREATE DATABASE todo_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE todo_app;

-- USERS
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- PRIORITIES (global)
CREATE TABLE IF NOT EXISTS priorities (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL,           -- Low, Medium, High, Urgent
  color VARCHAR(20) DEFAULT '#6c757d'  -- badge color hint
) ENGINE=InnoDB;

-- seed priorities
INSERT INTO priorities (name,color)
VALUES ('Low','#20c997'),('Medium','#0d6efd'),('High','#fd7e14'),('Urgent','#dc3545')
ON DUPLICATE KEY UPDATE name=VALUES(name), color=VALUES(color);

-- CATEGORIES (per-user)
CREATE TABLE IF NOT EXISTS categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  color VARCHAR(20) DEFAULT '#0d6efd',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cat_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_cat_user ON categories(user_id);

-- TASKS
CREATE TABLE IF NOT EXISTS tasks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  category_id INT NULL,
  priority_id INT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  due_date DATE NULL,
  status ENUM('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_task_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_task_cat  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_task_pri  FOREIGN KEY (priority_id) REFERENCES priorities(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE INDEX idx_task_user ON tasks(user_id);
CREATE INDEX idx_task_status ON tasks(status);
CREATE INDEX idx_task_due ON tasks(due_date);
CREATE INDEX idx_task_cat ON tasks(category_id);
CREATE INDEX idx_task_pri ON tasks(priority_id);
