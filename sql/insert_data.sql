

INSERT INTO depot (nom, adresse) VALUES
    ('Depot Analakely', 'Avenue de l Independance, Antananarivo'),
    ('Depot Ivandry', 'Route d Ivandry, Antananarivo');

INSERT INTO zone_livraison (nom) VALUES
    ('Analakely'),
    ('Ivandry'),
    ('Behoririka'),
    ('Ankorondrano');

INSERT INTO distance_zone (id_depot, id_zone, distance_km) VALUES
    (1, 1, 2.50),
    (1, 2, 8.00),
    (1, 3, 3.00),
    (1, 4, 6.50),
    (2, 1, 7.50),
    (2, 2, 2.00),
    (2, 3, 6.00),
    (2, 4, 3.50);

INSERT INTO moto (immatriculation, modele, versement_minimum) VALUES
    ('1234 TBA', 'Yamaha YBR 125', 50000.00),
    ('5678 TBA', 'Honda CB 125', 50000.00),
    ('9012 TBC', 'TVS Apache 160', 60000.00),
    ('3456 TBD', 'Suzuki GN 125', 45000.00);

INSERT INTO livreur (nom, prenom, telephone) VALUES
    ('Rakoto', 'Hery', '0340111111'),
    ('Rabe', 'Miora', '0340222222'),
    ('Randria', 'Tiana', '0340333333'),
    ('Andria', 'Faly', '0340444444');

INSERT INTO param_salaire (date_application, taux_haut, taux_bas) VALUES
    ('2026-10-01', 25.00, 8.00),
    ('2026-11-15', 28.00, 10.00);

INSERT INTO panne (id_moto, date_debut, date_fin, motif) VALUES
    (2, '2026-10-28', '2026-11-03', 'Kit chaine et freins'),
    (4, '2026-11-10', '2026-11-12', 'Crevaison et vidange');

INSERT INTO tournee (id_moto, id_livreur, id_depot, id_zone, date_debut, date_fin, recette, carburant) VALUES
    (1, 1, 1, 1, '2026-10-05 08:00:00', '2026-10-05 09:00:00', 30000.00, 5000.00),
    (1, 1, 1, 2, '2026-10-05 10:00:00', '2026-10-05 11:30:00', 35000.00, 9000.00),
    (2, 2, 1, 3, '2026-10-05 08:30:00', '2026-10-05 09:45:00', 20000.00, 6000.00),
    (3, 3, 2, 4, '2026-10-05 14:00:00', '2026-10-05 15:15:00', 28000.00, 7000.00),
    (3, 1, 2, 2, '2026-10-06 09:00:00', '2026-10-06 10:30:00', 40000.00, 8000.00),
    (4, 4, 2, 1, '2026-11-06 08:00:00', '2026-11-06 09:30:00', 22000.00, 7500.00),
    (1, 2, 1, 4, '2026-11-20 13:00:00', '2026-11-20 14:30:00', 55000.00, 9500.00),
    (3, 3, 2, 3, '2026-11-20 15:00:00', '2026-11-20 16:15:00', 18000.00, 6500.00);