# Règles de gestion — Coopérative de livraison à moto

## 1. Affectation motos et livreurs
* **RG1 — Affectation par tournée :** Une tournée est assurée par un seul livreur et une seule moto, du départ au retour (`id_moto` et `id_livreur` portés directement par la table `tournee`).
* **RG2 — Changement de moto autorisé d'un jour à l'autre :** Un livreur n'est pas rattaché définitivement à une moto ; il peut conduire une moto différente chaque jour (ou même sur deux tournées distinctes), mais ne change jamais de moto au milieu d'une tournée.
* **RG3 — Non-chevauchement des tournées :** À un instant donné, une même moto ne peut pas effectuer deux tournées simultanées, et un même livreur ne peut pas assurer deux tournées qui se chevauchent dans le temps.

## 2. Dépôts, zones et distances
* **RG4 — Couple dépôt / zone obligatoire :** Toute tournée part d'un dépôt identifié (`depot`) vers une zone de livraison (`zone_livraison`). Le couple `(id_depot, id_zone)` doit exister dans `distance_zone` avant la saisie d'une tournée.
* **RG5 — Distance aller-retour :** La table `distance_zone` stocke la distance aller simple (`distance_km > 0`). Le kilométrage réel parcouru lors d'une tournée correspond à l'aller-retour (`2 × distance_km`).

## 3. Pannes et disponibilité des motos
* **RG6 — Indisponibilité pendant une panne :** Une moto déclarée en panne sur une période `[date_debut, date_fin]` (bornes incluses) est indisponible et ne peut être affectée à aucune tournée sur cette période.
* **RG7 — Pannes multi-mois et taux mensuel :** Une panne peut s'étendre sur plusieurs mois. Le taux de panne mensuel d'une moto est calculé sur une base forfaitaire de **25 jours ouvrés par mois**, en ne comptabilisant que les jours de panne appartenant au mois étudié.

## 4. Recettes, versements et rémunération des livreurs
* **RG8 — Versement minimum journalier par moto :** Chaque moto possède un `versement_minimum` journalier. Le bénéfice net d'une tournée est égal à `recette - carburant`.
* **RG9 — Calcul du salaire journalier du livreur :** La rémunération d'un livreur est calculée **par journée** sur la somme de ses recettes du jour :
  * Si le total journalier des recettes du livreur est **strictement supérieur** au versement minimum de référence, le taux haut (`25 %` par défaut) s'applique.
  * Sinon (inférieur ou égal), le taux bas (`8 %` par défaut) s'applique.
* **RG10 — Historisation des taux de salaire :** Les taux (`taux_haut` et `taux_bas`) sont historisés dans `param_salaire` avec une `date_application`. Pour chaque journée de travail, le système applique le paramétrage actif à cette date (la `date_application` la plus récente inférieure ou égale à la date de la tournée).