CREATE DATABASE IF NOT EXISTS spk_makanan_sehat
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spk_makanan_sehat;

DROP TABLE IF EXISTS food_scores;
DROP TABLE IF EXISTS foods;
DROP TABLE IF EXISTS criteria;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL
);

CREATE TABLE criteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  weight DECIMAL(6,4) NOT NULL,
  attribute ENUM('benefit','cost') NOT NULL,
  unit VARCHAR(30) NOT NULL
);

CREATE TABLE foods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE food_scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  food_id INT NOT NULL,
  criterion_id INT NOT NULL,
  score DECIMAL(12,3) NOT NULL,
  UNIQUE KEY unique_food_criterion (food_id, criterion_id),
  CONSTRAINT fk_score_food FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE CASCADE,
  CONSTRAINT fk_score_criterion FOREIGN KEY (criterion_id) REFERENCES criteria(id) ON DELETE CASCADE
);

-- Akun demo: admin / admin123
INSERT INTO users (username, password, full_name)
VALUES ('admin', '$2y$12$Mv7zrK2sCMOaJvoIfxsWmeXZ3/pzKpYSUyG0Y7Vn99eFmJKR7/z3y', 'Administrator');

INSERT INTO criteria (code, name, weight, attribute, unit) VALUES
('PRO', 'Protein', 0.25, 'benefit', 'gram'),
('SER', 'Serat', 0.20, 'benefit', 'gram'),
('KAL', 'Kalori', 0.20, 'cost', 'kkal'),
('GUL', 'Gula', 0.20, 'cost', 'gram'),
('LEM', 'Lemak', 0.15, 'cost', 'gram');

INSERT INTO foods (name, description) VALUES
('Dada ayam panggang', 'Sumber protein; contoh data per porsi 100 gram.'),
('Ikan kembung', 'Ikan sumber protein; contoh data per porsi 100 gram.'),
('Salad sayur dan kacang', 'Pilihan tinggi serat; contoh data per porsi.'),
('Oatmeal pisang', 'Menu sarapan; contoh data per mangkuk.'),
('Tempe kukus', 'Sumber protein nabati; contoh data per porsi 100 gram.');

-- Angka adalah data contoh untuk demonstrasi tugas, bukan rekomendasi medis.
INSERT INTO food_scores (food_id, criterion_id, score) VALUES
(1,1,31),(1,2,0.1),(1,3,165),(1,4,0.1),(1,5,3.6),
(2,1,19),(2,2,0.1),(2,3,190),(2,4,0.1),(2,5,11.0),
(3,1,8),(3,2,6.5),(3,3,180),(3,4,3.0),(3,5,8.0),
(4,1,6),(4,2,5.0),(4,3,220),(4,4,12.0),(4,5,4.0),
(5,1,20),(5,2,1.4),(5,3,193),(5,4,2.0),(5,5,10.8);
