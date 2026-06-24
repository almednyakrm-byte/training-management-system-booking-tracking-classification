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

CREATE TABLE training_courses (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE trainers (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE participants (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE schedules (
  id INT AUTO_INCREMENT,
  course_id INT NOT NULL,
  trainer_id INT NOT NULL,
  participant_id INT NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (course_id),
  KEY (trainer_id),
  KEY (participant_id),
  FOREIGN KEY (course_id) REFERENCES training_courses(id),
  FOREIGN KEY (trainer_id) REFERENCES trainers(id),
  FOREIGN KEY (participant_id) REFERENCES participants(id)
);

CREATE TABLE user_courses (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (course_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (course_id) REFERENCES training_courses(id)
);

CREATE TABLE user_trainers (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  trainer_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (trainer_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (trainer_id) REFERENCES trainers(id)
);

CREATE TABLE user_participants (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  participant_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (participant_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (participant_id) REFERENCES participants(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO training_courses (name, description)
VALUES ('Course 1', 'This is course 1'),
       ('Course 2', 'This is course 2');

INSERT INTO trainers (name, email, phone)
VALUES ('Trainer 1', 'trainer1@example.com', '1234567890'),
       ('Trainer 2', 'trainer2@example.com', '0987654321');

INSERT INTO participants (name, email, phone)
VALUES ('Participant 1', 'participant1@example.com', '1111111111'),
       ('Participant 2', 'participant2@example.com', '2222222222');

INSERT INTO schedules (course_id, trainer_id, participant_id, date, time)
VALUES (1, 1, 1, '2022-01-01', '10:00:00'),
       (2, 2, 2, '2022-01-02', '11:00:00');

INSERT INTO user_courses (user_id, course_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);

INSERT INTO user_trainers (user_id, trainer_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);

INSERT INTO user_participants (user_id, participant_id)
VALUES (1, 1),
       (1, 2),
       (2, 1);