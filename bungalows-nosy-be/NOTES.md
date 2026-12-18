# Notes du binôme

**Binôme :** MANJATONIELA Finaritra Daniellah (A) et RATSIMA Andriamalala Tsilavo (B)
**Groupe / classe :** Groupe B / S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des demandes (`validerDemande`), tarification de base nuit par nuit (`calculerTarificationBase`) et intégration progressive vers `release` (`cherry-pick`). | Travaux de base / modèle / vue / fonctionnalités complémentaires sur `dev-B` (`etu binome`, journal). |
| 2 | Évolution schéma SQLite (v2/v3 : `saison`, `taxe`, `tarif`, `remise`, `statut`, `status_reservation`, `remise_reservation`, `acompte`) et calculs entiers sans flottants. | Travaux niveau 2 sur `dev-B` (à compléter selon l'avancement exact de B). |
| 3 | Annulation logique R13 & R14 (`parId`, `verifierAnnulation`, `calculerReglementAnnulation`, `enregistrerAnnulation`, `annulerReservation`, `ReservationController::annuler`). | Travaux niveau 3 sur `dev-B` (à compléter selon l'avancement exact de B). |

## Architecture choisie

- `src/Base.php` : ouverture et configuration de la connexion PDO vers la base SQLite.
- `src/Models/BungalowModel.php` : lecture des bungalows disponibles et récupération d'un bungalow par identifiant (`parId`).
- `src/Models/FermetureModel.php` : lecture des périodes de fermeture par bungalow pour vérifier les indisponibilités.
- `src/Models/ReservationModel.php` : validation des demandes, calcul de tarification en entiers, vérification et exécution de l'annulation logique (R13/R14).
- `src/Controllers/ReservationController.php` : orchestration des actions HTTP (affichage de la page, lecture du formulaire, calcul de devis, annulation de réservation).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R3 / Capacité | Nombre impair d'enfants (ex. 1 ou 3 enfants) et capacité bungalow. | Calcul entier `intdiv($enfants + 1, 2)` (2 enfants = 1 place, arrondi supérieur). | Vérifié dans `validerDemande()` avec tests de capacité. |
| 2 | R1 & R4 / Dates et durée | Date d'arrivée dans le passé, départ `<=` arrivée, ou séjour `> 30` nuits. | Rejet avec message d'erreur explicite avant tout calcul tarifaire ou enregistrement. | Vérifié dans `validerDemande()` avec dates limites et simulation de `jour`. |
| 3 | Calcul monétaire | Multiplication de pourcentages/coefficients (`120%`, `150%`, taux de pénalité) en Ariary. | Utilisation exclusive d'`int` et `intdiv(..., 100)` pour éviter toute imprécision flottante. | Vérifié dans `calculerTarificationBase()` et `calculerReglementAnnulation()`. |
| 4 | Annulation (R13/R14) | Réservation inexistante, déjà `ANNULEE`, ou annulation à la date de départ ou après. | Refus immédiat avec erreur explicite ; `UPDATE` uniquement si valide (jamais de `DELETE`). | Vérifié dans `verifierAnnulation()` et `annulerReservation()`. |
| 5 | Annulation (R14) | Date d'arrivée située en haute saison (`estHauteSaison === true`). | Doublement des seuils de jours (`seuil * 2`) pour déterminer le taux de pénalité. | Vérifié dans `calculerReglementAnnulation()` avec `arrivee_haute_saison = true`. |
| 6 | Git / Intégration | Intégration incrémentale de commits de `dev-A` vers `release` via `cherry-pick`. | Application commit par commit dans l'ordre chronologique et nettoyage des doublons/balises de conflit. | Vérifié avec `git log --oneline`, `php -l` et exécution applicative. |

## Table de décision de l'annulation

*(Ajuste les plages de jours `>= 30`, `7..29`, `1..6`, `0` si ton énoncé définit d'autres seuils de base ; la colonne Haute saison applique le doublement R14.)*

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| `>= 30` jours (hors haute saison) / `>= 60` jours (haute saison) | `0 %` de pénalité | `0 %` de pénalité |
| `7` à `29` jours (hors haute saison) / `14` à `59` jours (haute saison) | `30 %` de pénalité | `30 %` de pénalité |
| `1` à `6` jours (hors haute saison) / `1` à `13` jours (haute saison) | `70 %` de pénalité | `70 %` de pénalité |
| `0` jour (jour même de l'arrivée) | `100 %` de pénalité | `100 %` de pénalité |
| Annulation `>=` date de départ ou réservation déjà `ANNULEE` / inexistante | Refusé | Refusé |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Lors des merges et `cherry-pick` sur `ReservationModel.php` et `ReservationController.php`, des accolades ou déclarations en double (`}` fermant la classe trop tôt, `use DateTimeImmutable;` en doublon ou signature isolée) ont provoqué des erreurs de syntaxe PHP (`unexpected token` ou `Cannot use ... because the name is already in use`). La cause venait de la fusion manuelle de blocs proches modifiés dans plusieurs commits. J'ai supprimé les doublons et vérifié chaque fichier avec `php -l` avant de continuer l'intégration.