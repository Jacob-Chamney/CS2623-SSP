CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50) NOT NULL UNIQUE,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME     NOT NULL
);

CREATE TABLE categories (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
);

INSERT INTO categories (name) VALUES
('Work'),('School'),('Personal'),('Health'),('Finance');

CREATE TABLE tasks (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT          NOT NULL,
  category_id INT,
  title       VARCHAR(200) NOT NULL,
  description TEXT,
  priority    ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
  status      ENUM('pending','in_progress','done') NOT NULL DEFAULT 'pending',
  due_date    DATE,
  created_at  DATETIME      NOT NULL,
  updated_at  DATETIME      NOT NULL,
  FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);
