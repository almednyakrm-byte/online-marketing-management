CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE نشرات (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مشاريع (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مبيعات (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_nشرات (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  نشرات_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (نشرات_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (نشرات_id) REFERENCES نشرات(id)
);

CREATE TABLE user_مشاريع (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  مشاريع_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (مشاريع_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (مشاريع_id) REFERENCES مشاريع(id)
);

CREATE TABLE user_مبيعات (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  مبيعات_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (مبيعات_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (مبيعات_id) REFERENCES مبيعات(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO نشرات (title, description) VALUES
('نشرة 1', 'وصف نشرة 1'),
('نشرة 2', 'وصف نشرة 2');

INSERT INTO مشاريع (title, description) VALUES
('مشروع 1', 'وصف مشروع 1'),
('مشروع 2', 'وصف مشروع 2');

INSERT INTO مبيعات (title, description) VALUES
('مبيعات 1', 'وصف مبيعات 1'),
('مبيعات 2', 'وصف مبيعات 2');

INSERT INTO user_nشرات (user_id, نشرات_id) VALUES
(1, 1),
(1, 2);

INSERT INTO user_مشاريع (user_id, مشاريع_id) VALUES
(1, 1),
(1, 2);

INSERT INTO user_مبيعات (user_id, مبيعات_id) VALUES
(1, 1),
(1, 2);