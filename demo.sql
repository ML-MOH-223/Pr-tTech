INSERT INTO categorie (id, libelle) VALUES
(1, 'Ordinateur'), (2, 'Audiovisuel'), (3, 'Réseau');

INSERT INTO materiel (id, reference, nom, description, date_achat, valeur, etat, categorie_id) VALUES
(1, 'PC-001', 'Ordinateur portable', '15 pouces', '2025-09-01', 800, 'en_service', 1),
(2, 'CAM-001', 'Caméra', NULL, '2024-03-15', 450, 'en_reparation', 2),
(3, 'VP-001', 'Vidéoprojecteur', NULL, '2025-01-10', 600, 'en_service', 2),
(4, 'KIT-001', 'Kit réseau', NULL, '2023-11-20', 300, 'hors_service', 3),
(5, 'PC-002', 'Ordinateur portable', '13 pouces', '2026-02-05', 700, 'en_service', 1);