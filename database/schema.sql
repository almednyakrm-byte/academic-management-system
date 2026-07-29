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

CREATE TABLE دورات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE متقدمين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE طلاب (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE اساتذة (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_dورات (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  دورة_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (دورة_id),
  FOREIGN KEY (user_id) REFERENCES متقدمين(id),
  FOREIGN KEY (دورة_id) REFERENCES دورات(id)
);

CREATE TABLE user_طلاب (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  طالب_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (طالب_id),
  FOREIGN KEY (user_id) REFERENCES متقدمين(id),
  FOREIGN KEY (طالب_id) REFERENCES طلاب(id)
);

CREATE TABLE user_اساتذة (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  اساتذة_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (اساتذة_id),
  FOREIGN KEY (user_id) REFERENCES متقدمين(id),
  FOREIGN KEY (اساتذة_id) REFERENCES اساتذة(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO دورات (name, description)
VALUES ('دورة 1', 'وصف الدورة 1'),
       ('دورة 2', 'وصف الدورة 2');

INSERT INTO متقدمين (name, email, phone)
VALUES ('متقدم 1', 'متقدم1@example.com', '0123456789'),
       ('متقدم 2', 'متقدم2@example.com', '9876543210');

INSERT INTO طلاب (name, email, phone)
VALUES ('طالب 1', 'طالب1@example.com', '0123456789'),
       ('طالب 2', 'طالب2@example.com', '9876543210');

INSERT INTO اساتذة (name, email, phone)
VALUES ('استاذ 1', 'استاذ1@example.com', '0123456789'),
       ('استاذ 2', 'استاذ2@example.com', '9876543210');

INSERT INTO user_dورات (user_id, دورة_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);

INSERT INTO user_طلاب (user_id, طالب_id)
VALUES (1, 1),
       (2, 2);

INSERT INTO user_اساتذة (user_id, اساتذة_id)
VALUES (1, 1),
       (2, 2);