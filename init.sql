-- =====================================================================
-- Script d'initialisation de la base de données (ECF4)
-- Il est monté dans /docker-entrypoint-initdb.d/ par docker-compose.yml :
-- MySQL l'exécute automatiquement au PREMIER démarrage du conteneur
-- (base "coursportfolio" créée par la variable MYSQL_DATABASE).
-- =====================================================================

-- Table utilisée par Models/CreationModel.php pour la liste des créations.
CREATE TABLE IF NOT EXISTS creation (
    id_creation INT AUTO_INCREMENT PRIMARY KEY, -- identifiant unique de la création
    title VARCHAR(255) NOT NULL,               -- titre de la création
    description TEXT NOT NULL,                 -- description détaillée
    created_at DATE NOT NULL,                  -- date de réalisation
    picture VARCHAR(255) NOT NULL               -- chemin de l'image (public/images/...)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;        -- moteur transactionnel + encodage UTF-8 complet

-- Quelques créations d'exemple pour que la page "Mes créations" affiche du contenu
INSERT INTO creation (title, description, created_at, picture) VALUES
('Logo moderne', 'Creation d''un logo pour une association locale.', '2024-03-12', 'images/logo-design_1800x1012.jpg'),
('Affiche 3D', 'Rendu 3D d''une affiche publicitaire.', '2024-06-02', 'images/draw-buildings-main.jpg'),
('Monogramme', 'Conception d''un monogramme personnalisable.', '2024-09-21', 'images/create-monogram_1408x792.jpg');
