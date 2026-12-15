<?php
$h = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$v = fn($k) => $h($ancien[$k] ?? '');
$sel = fn($k, $id) => ((string) ($ancien[$k] ?? '') === (string) $id) ? 'selected' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Saisie d'une tournée</title>
</head>
<body>

<h1>Saisie d'une tournée</h1>

<?php if ($ok): ?>
  <p>Tournée enregistrée.</p>
<?php endif; ?>

<?php if ($erreurs): ?>
  <ul>
    <?php foreach ($erreurs as $e): ?>
      <li><?= $h($e) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" action="/tournees">

  <label for="id_moto">Moto</label><br>
  <select name="id_moto" id="id_moto" required>
    <option value="">-- choisir --</option>
    <?php foreach ($motos as $m): ?>
      <option value="<?= $m['id_moto'] ?>" <?= $sel('id_moto', $m['id_moto']) ?>><?= $h($m['immatriculation'] . ' - ' . $m['modele']) ?></option>
    <?php endforeach; ?>
  </select>
  <br><br>

  <label for="id_livreur">Livreur</label><br>
  <select name="id_livreur" id="id_livreur" required>
    <option value="">-- choisir --</option>
    <?php foreach ($livreurs as $l): ?>
      <option value="<?= $l['id_livreur'] ?>" <?= $sel('id_livreur', $l['id_livreur']) ?>><?= $h($l['nom'] . ' ' . $l['prenom']) ?></option>
    <?php endforeach; ?>
  </select>
  <br><br>

  <label for="id_depot">Dépôt de départ</label><br>
  <select name="id_depot" id="id_depot" required>
    <option value="">-- choisir --</option>
    <?php foreach ($depots as $d): ?>
      <option value="<?= $d['id_depot'] ?>" <?= $sel('id_depot', $d['id_depot']) ?>><?= $h($d['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <br><br>

  <label for="id_zone">Zone de livraison</label><br>
  <select name="id_zone" id="id_zone" required>
    <option value="">-- choisir --</option>
    <?php foreach ($zones as $z): ?>
      <option value="<?= $z['id_zone'] ?>" <?= $sel('id_zone', $z['id_zone']) ?>><?= $h($z['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <br><br>

  <label for="date_debut">Date et heure de début</label><br>
  <input type="datetime-local" name="date_debut" id="date_debut" value="<?= $v('date_debut') ?>" required>
  <br><br>

  <label for="date_fin">Date et heure de fin</label><br>
  <input type="datetime-local" name="date_fin" id="date_fin" value="<?= $v('date_fin') ?>" required>
  <br><br>

  <label for="recette">Montant de la recette (frais de livraison encaissés)</label><br>
  <input type="number" name="recette" id="recette" min="0" step="0.01" value="<?= $v('recette') ?>" required>
  <br><br>

  <label for="carburant">Montant du carburant</label><br>
  <input type="number" name="carburant" id="carburant" min="0" step="0.01" value="<?= $v('carburant') ?>" required>
  <br><br>

  <button type="submit">Enregistrer la tournée</button>

</form>

<br>
<h2>Dernières tournées</h2>

<table border="1" cellpadding="5">
  <tr>
    <th>Début</th>
    <th>Fin</th>
    <th>Moto</th>
    <th>Livreur</th>
    <th>Dépôt → Zone</th>
    <th>Recette</th>
    <th>Carburant</th>
  </tr>
  <?php foreach ($dernieres as $t): ?>
  <tr>
    <td><?= $h($t['date_debut']) ?></td>
    <td><?= $h($t['date_fin']) ?></td>
    <td><?= $h($t['immatriculation']) ?></td>
    <td><?= $h($t['livreur']) ?></td>
    <td><?= $h($t['depot'] . ' → ' . $t['zone']) ?></td>
    <td><?= number_format((float) $t['recette'], 0, ',', ' ') ?></td>
    <td><?= number_format((float) $t['carburant'], 0, ',', ' ') ?></td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>