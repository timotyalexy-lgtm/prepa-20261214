<?php
require_once __DIR__ . '/../models/TourneeModel.php';

class TourneeController
{
    // GET /tournees/nouvelle
    public static function formulaire(): void
    {
        $pdo = Flight::get('pdo');
        Flight::render('tournee_form', self::donneesVue($pdo, [], []));
    }

    // POST /tournees
    public static function enregistrer(): void
    {
        $pdo = Flight::get('pdo');
        $req = Flight::request()->data;

        $saisie = [
            'id_moto'    => (int) $req->id_moto,
            'id_livreur' => (int) $req->id_livreur,
            'id_depot'   => (int) $req->id_depot,
            'id_zone'    => (int) $req->id_zone,
            'debut'      => self::dateSql((string) $req->date_debut),
            'fin'        => self::dateSql((string) $req->date_fin),
            'recette'    => self::nombre((string) $req->recette),
            'carburant'  => self::nombre((string) $req->carburant),
        ];

        $erreurs = TourneeModel::valider($pdo, $saisie);
        if ($erreurs) {
            Flight::render('tournee_form', self::donneesVue($pdo, $erreurs, (array) $req->getData()));
            return;
        }

        TourneeModel::inserer($pdo, $saisie);
        Flight::redirect('/tournees/nouvelle?ok=1');
    }

    private static function donneesVue(PDO $pdo, array $erreurs, array $ancien): array
    {
        return [
            'motos'     => TourneeModel::motos($pdo),
            'livreurs'  => TourneeModel::livreurs($pdo),
            'depots'    => TourneeModel::depots($pdo),
            'zones'     => TourneeModel::zones($pdo),
            'dernieres' => TourneeModel::dernieres($pdo),
            'erreurs'   => $erreurs,
            'ancien'    => $ancien,
            'ok'        => isset($_GET['ok']),
        ];
    }

    // "2026-10-05T08:00" (datetime-local) -> "2026-10-05 08:00:00", ou null
    private static function dateSql(string $v): ?string
    {
        $dt = DateTime::createFromFormat('Y-m-d\TH:i', $v) ?: DateTime::createFromFormat('Y-m-d\TH:i:s', $v);
        return $dt ? $dt->format('Y-m-d H:i:s') : null;
    }

    private static function nombre(string $v): ?float
    {
        $v = str_replace([' ', ','], ['', '.'], trim($v));
        return is_numeric($v) ? (float) $v : null;
    }
}