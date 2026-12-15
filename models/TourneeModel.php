<?php
class TourneeModel
{
    public static function motos(PDO $pdo): array
    {
        return $pdo->query('SELECT id_moto, immatriculation, modele FROM moto ORDER BY immatriculation')->fetchAll();
    }

    public static function livreurs(PDO $pdo): array
    {
        return $pdo->query('SELECT id_livreur, nom, prenom FROM livreur ORDER BY nom, prenom')->fetchAll();
    }

    public static function depots(PDO $pdo): array
    {
        return $pdo->query('SELECT id_depot, nom FROM depot ORDER BY nom')->fetchAll();
    }

    public static function zones(PDO $pdo): array
    {
        return $pdo->query('SELECT id_zone, nom FROM zone_livraison ORDER BY nom')->fetchAll();
    }

    public static function dernieres(PDO $pdo, int $limite = 10): array
    {
        $sql = 'SELECT t.id_tournee, t.date_debut, t.date_fin, t.recette, t.carburant,
                       m.immatriculation, CONCAT(l.nom, " ", l.prenom) AS livreur,
                       d.nom AS depot, z.nom AS zone
                FROM tournee t
                JOIN moto m ON m.id_moto = t.id_moto
                JOIN livreur l ON l.id_livreur = t.id_livreur
                JOIN depot d ON d.id_depot = t.id_depot
                JOIN zone_livraison z ON z.id_zone = t.id_zone
                ORDER BY t.date_debut DESC
                LIMIT ' . (int) $limite;
        return $pdo->query($sql)->fetchAll();
    }

    // Retourne la liste des erreurs (tableau vide = valide)
    public static function valider(PDO $pdo, array $d): array
    {
        $erreurs = [];

        if ($d['id_moto'] <= 0 || $d['id_livreur'] <= 0 || $d['id_depot'] <= 0 || $d['id_zone'] <= 0) {
            $erreurs[] = 'Moto, livreur, dépôt et zone sont obligatoires.';
        }
        if ($d['debut'] === null || $d['fin'] === null) {
            $erreurs[] = 'Les dates de début et de fin sont obligatoires et doivent être valides.';
        }
        if ($d['recette'] === null || $d['recette'] < 0) {
            $erreurs[] = 'La recette doit être un nombre positif ou nul.';
        }
        if ($d['carburant'] === null || $d['carburant'] < 0) {
            $erreurs[] = 'Le carburant doit être un nombre positif ou nul.';
        }
        if ($erreurs) {
            return $erreurs;
        }

        // Fin postérieure au début
        if ($d['fin'] <= $d['debut']) {
            return ['La date de fin doit être postérieure à la date de début.'];
        }

        // Couple dépôt / zone connu (RG4)
        $st = $pdo->prepare('SELECT 1 FROM distance_zone WHERE id_depot = ? AND id_zone = ?');
        $st->execute([$d['id_depot'], $d['id_zone']]);
        if (!$st->fetchColumn()) {
            $erreurs[] = 'Aucune distance définie pour ce couple dépôt / zone.';
        }

        // Moto : pas de tournée qui chevauche (RG3)
        $st = $pdo->prepare('SELECT COUNT(*) FROM tournee WHERE id_moto = ? AND date_debut < ? AND date_fin > ?');
        $st->execute([$d['id_moto'], $d['fin'], $d['debut']]);
        if ((int) $st->fetchColumn() > 0) {
            $erreurs[] = 'Cette moto a déjà une tournée qui chevauche cette période.';
        }

        // Livreur : pas de tournée qui chevauche => pas de changement de moto en cours de tournée (RG2, RG3)
        $st = $pdo->prepare('SELECT COUNT(*) FROM tournee WHERE id_livreur = ? AND date_debut < ? AND date_fin > ?');
        $st->execute([$d['id_livreur'], $d['fin'], $d['debut']]);
        if ((int) $st->fetchColumn() > 0) {
            $erreurs[] = 'Ce livreur a déjà une tournée qui chevauche cette période.';
        }

        // Moto pas en panne (RG6, bornes incluses)
        $st = $pdo->prepare('SELECT COUNT(*) FROM panne WHERE id_moto = ? AND date_debut <= DATE(?) AND date_fin >= DATE(?)');
        $st->execute([$d['id_moto'], $d['fin'], $d['debut']]);
        if ((int) $st->fetchColumn() > 0) {
            $erreurs[] = 'Cette moto est en panne à cette date.';
        }

        return $erreurs;
    }

    public static function inserer(PDO $pdo, array $d): int
    {
        $st = $pdo->prepare('INSERT INTO tournee
            (id_moto, id_livreur, id_depot, id_zone, date_debut, date_fin, recette, carburant)
            VALUES (?,?,?,?,?,?,?,?)');
        $st->execute([
            $d['id_moto'], $d['id_livreur'], $d['id_depot'], $d['id_zone'],
            $d['debut'], $d['fin'], $d['recette'], $d['carburant'],
        ]);
        return (int) $pdo->lastInsertId();
    }
}