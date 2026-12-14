# Modèle logique de données (MLD) — Coopérative de livraison à moto

## Tables et clés

* **depot** (`id_depot` PK, *nom* UK, adresse)
* **zone_livraison** (`id_zone` PK, *nom* UK)
* **distance_zone** (`id_depot` PK, FK -> depot.id_depot, `id_zone` PK, FK -> zone_livraison.id_zone, distance_km)
* **moto** (`id_moto` PK, *immatriculation* UK, modele, versement_minimum)
* **livreur** (`id_livreur` PK, nom, prenom, telephone)
* **tournee** (`id_tournee` PK, #id_moto -> moto.id_moto, #id_livreur -> livreur.id_livreur, #id_depot -> distance_zone.id_depot, #id_zone -> distance_zone.id_zone, date_debut, date_fin, recette, carburant)
* **panne** (`id_panne` PK, #id_moto -> moto.id_moto, date_debut, date_fin, motif)
* **param_salaire** (`id_param` PK, *date_application* UK, taux_haut, taux_bas)

## Règles d'intégrité clés
* `ON UPDATE CASCADE` et `ON DELETE RESTRICT` sur les clés étrangères de référence.
* Contraintes `CHECK` : `distance_km > 0`, `versement_minimum >= 0`, `recette >= 0`, `carburant >= 0`, `date_fin > date_debut` (tournée), `date_fin >= date_debut` (panne).