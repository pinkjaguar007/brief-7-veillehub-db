-- VeilleHub database schema

DROP DATABASE IF EXISTS veillehub;
CREATE DATABASE veillehub CHARACTER SET utf8mb4;
USE veillehub;

-- formateurs (teachers)

CREATE TABLE formateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE
);

-- apprenants (students)


CREATE TABLE apprenants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  classe VARCHAR(20) NOT NULL DEFAULT 'A1'
);

-- one formateur proposes many sujets



CREATE TABLE sujets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(200) NOT NULL,
  categorie ENUM('front', 'back', 'bdd', 'outils', 'soft_skills') NOT NULL,
  difficulte TINYINT NOT NULL CHECK (difficulte BETWEEN 1 AND 3),
  description TEXT,
  date_creation DATE NOT NULL DEFAULT (CURRENT_DATE),
  formateur_id INT NOT NULL,
  FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE RESTRICT
);

-- N:N between apprenants and sujets
-- a student can't present the same subject twice


CREATE TABLE presentations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  apprenant_id INT NOT NULL,
  sujet_id INT NOT NULL,
  date_presentation DATE NOT NULL,
  note DECIMAL(4,2) CHECK (note BETWEEN 0 AND 20),
  feedback TEXT,
  UNIQUE (apprenant_id, sujet_id),
  FOREIGN KEY (apprenant_id) REFERENCES apprenants(id) ON DELETE CASCADE,
  FOREIGN KEY (sujet_id) REFERENCES sujets(id) ON DELETE RESTRICT
  
);
