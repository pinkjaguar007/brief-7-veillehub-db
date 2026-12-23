SET NAMES utf8mb4;
USE veillehub;

-- 3 formateurs


INSERT INTO formateurs (nom, prenom, email) VALUES
  ('Alaoui', 'Karim', 'karim.alaoui@example.com'),
  ('Chraibi', 'Nadia', 'nadia.chraibi@example.com'),
  ('Tazi', 'Omar', 'omar.tazi@example.com');

-- 12 apprenants, Reda has no presentation


INSERT INTO apprenants (nom, prenom, email, classe) VALUES

  ('Idrissi', 'Salma', 'salma.idrissi@example.com', 'A1'),
  ('Amrani', 'Yassine', 'yassine.amrani@example.com', 'A1'),
  ('Ouali', 'Hiba', 'hiba.ouali@example.com', 'A1'),
  ('Bennani', 'Anas', 'anas.bennani@example.com', 'A1'),
  ('El Fassi', 'Sara', 'sara.elfassi@example.com', 'A1'),
  ('Bouzid', 'Mehdi', 'mehdi.bouzid@example.com', 'A1'),
  ('Kabbaj', 'Lina', 'lina.kabbaj@example.com', 'A1'),
  ('Rachidi', 'Adam', 'adam.rachidi@example.com', 'A1'),
  ('Saidi', 'Nour', 'nour.saidi@example.com', 'A1'),
  ('Berrada', 'Youssef', 'youssef.berrada@example.com', 'A1'),
  ('Lahlou', 'Imane', 'imane.lahlou@example.com', 'A1'),
  ('Mansouri', 'Reda', 'reda.mansouri@example.com', 'A1');

-- 10 sujets, sujets 7 to 10 are never presented

INSERT INTO sujets (titre, categorie, difficulte, description, date_creation, formateur_id) VALUES
  ('Docker pour les débutants', 'outils', 1, 'Image, conteneur, docker run, docker ps, docker exec.', '2026-12-01', 1),
  ('Les jointures SQL', 'bdd', 2, 'INNER JOIN, LEFT JOIN, jointures sur plusieurs tables.', '2026-12-01', 2),
  ('Git : les branches', 'outils', 2, 'Créer une branche, fusionner, résoudre un conflit simple.', '2026-12-02', 1),
  ('Flexbox et CSS Grid', 'front', 1, 'Mettre en page une interface responsive avec Flexbox et Grid.', '2026-12-02', 2),
  ('Les requêtes préparées en PHP', 'back', 2, 'PDO::prepare, execute, protection contre les injections SQL.', '2026-12-03', 3),
  ('Index et performances MySQL', 'bdd', 3, 'Comprendre un index, quand et comment le créer, lire EXPLAIN.', '2026-12-03', 2),
  ('TypeScript : les bases', 'front', 2, 'Types, interfaces et intérêt du typage statique en JavaScript.', '2026-12-04', 3),
  ('Accessibilité web', 'front', 1, 'HTML sémantique, contrastes, navigation au clavier, ARIA.', '2026-12-04', 2),
  ('Communication en réunion', 'soft_skills', 1, 'Préparer, argumenter et synthétiser lors d''une réunion d''équipe.', '2026-12-05', 3),
  ('Authentification par session', 'back', 3, 'Sessions PHP, cookies, mot de passe hashé, pages protégées.', '2026-12-05', 1);

-- 15 presentations, 3 are not graded yet


INSERT INTO presentations (apprenant_id, sujet_id, date_presentation, note, feedback) VALUES
  (1, 1, '2026-12-15', 17.50, 'Démo claire, très bonne gestion du temps.'),
  (1, 6, '2026-12-20', 16.00, 'Bon équilibre entre théorie et démonstration.'),
  (2, 2, '2026-12-16', 15.00, 'Exemples concrets, explications précises.'),
  (2, 5, '2026-12-21', 14.50, 'Bonne démonstration, prévoir un schéma de conclusion.'),
  (3, 3, '2026-12-14', 15.50, 'Mise en situation réussie, gestion des conflits claire.'),
  (3, 4, '2026-12-22', 13.50, 'Bonne maquette responsive, attention aux espaces.'),
  (5, 1, '2026-12-17', 16.00, 'Explications pédagogiques et bien illustrées.'),
  (5, 2, '2026-12-23', NULL, NULL),
  (6, 4, '2026-12-10', 12.00, 'Les bases sont là, à approfondir sur les unités relatives.'),
  (7, 3, '2026-12-11', 13.00, 'Démo correcte, ralentir sur les commandes avancées.'),
  (8, 5, '2026-12-12', 11.50, 'Le concept est compris, il manque des exemples de code.'),
  (9, 6, '2026-12-18', 14.00, 'Bonne analyse des plans d''exécution.'),
  (10, 2, '2026-12-23', NULL, NULL),
  (11, 1, '2026-12-09', 18.00, 'Excellente présentation, très claire et complète.'),
  (4, 6, '2026-12-25', NULL, NULL);
