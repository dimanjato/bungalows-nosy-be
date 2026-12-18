# Journal de bord individuel

**Nom et prénom :** RATSIMA Andriamalala Tsilavo
**Numéro étudiant :** ETU003905
**Binôme avec :** MANJATONIELA Finaritra Daniellah (ETU003896)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h18 | 1 | Écriture de la logique métier de chevauchement entre deux périodes (R2) | `5187ac0` | Tableau à la main : 4 cas sur 4 | Création de `Cheuvauchement.php` avant son intégration dans l'architecture MVC |
| 2 | 18/12 12h34 | 1 | Condition de chevauchement avec intervalles semi-ouverts (R2) | `10583c4` | 10 → 14 janvier et 14 → 16 janvier : pas de chevauchement | Deux comparaisons strictes |
| 3 | 18/12 12h35 | 1 | Requête SQL de disponibilité sur les réservations confirmées | `44e89c6` | Ylang 13 → 15 janvier : refus | Filtre sur le statut `CONFIRMEE` |
| 4 | 18/12 12h35 | 1 | Prise en compte des fermetures dans la disponibilité | `7cd9dd7` | Vanille 8 → 10 mars : accepté | Bornes identiques à celles des réservations |
| 5 | 18/12 12h53 | 1 | Répartition de `Cheuvauchement.php` dans les models/controllers existants (R2) | `94e05fa` | Ylang 13 → 15 janvier : refus ; Vanille 8 → 10 mars : accepté | Aucune requête SQL dans `ReservationController`, aucune logique métier dans les models ; fichier renommé `Cheuvauchement-Back.php` |
| 6 | 18/12 13h47 | 2 | Création des tables `tarif`, `remise`, `statut` et des tables de liaison, plus migration SQLite (R8 à R10) | `07be455` | Base migrée : 3 tarifs, 4 remises, 2 statuts, 9 réservations avec `id_prix`, 12 lignes `status_reservation` | `id_prix` ajouté à `reservation` ; migration vérifiée avec Node/sqlite ; `user_version = 1` |
| 7 | 18/12 13h47 | 2 | Création d'un model et d'un controller pour chaque table, avec `getRemise()` et `applyRemise()` | `07be455` | `getRemise()` : 14 nuits → 15 %, 7 nuits → 10 %, fidélité 5 %/8 %, haute saison sans fidélité | SQL uniquement dans les models ; calcul du prix net dans `RemiseController` |
| 8 | 18/12 14h23 | 2 | Désactivation de la remise fidélité dès qu'une nuit est de haute saison (R9) | `72cdde2` | 13 → 18 juillet 2027 avec 8 séjours terminés : aucune remise ; 8 → 15 février 2027 : remise longue durée 10 % conservée | Détection via `SaisonController::contientNuitHauteSaison()` sur toutes les nuits du séjour |
| 9 | 18/12 14h23 | 2 | Calcul de la taxe de séjour à 2 000 Ar par adulte et par nuit sur 7 nuits maximum (R11) | `72cdde2` | 3 nuits, 2 adultes : 12 000 Ar ; 14 nuits, 2 adultes : 28 000 Ar | Enfants non comptés ; taxe plafonnée à 7 nuits dans `TaxeController` |
| 10 | 18/12 14h23 | 2 | Création des tables `saison` et `taxe`, avec migration SQLite et models dédiés | `72cdde2` | Migration appliquée : 7 saisons, 2 taxes ; taxe retenue le 13/07/2027 = 2 000 Ar | `SaisonController` utilise `saison` ; `TaxeController` utilise la taxe la plus récente avant l'arrivée |
| 11 | 18/12 14h40 | 2 | Comptage des séjours terminés à partir du courriel (R9) | `901fb62` | `Jean@gmail.com`, `  JEAN@GMAIL.COM  ` et `jean@gmail.com` donnent le même nombre de séjours terminés | Seules les réservations `CONFIRMEE` dont `depart <= jourDuFormulaire()` sont comptées |
| 12 | 18/12 14h40 | 2 | Branchement du historique client sur le calcul de remise (R9) | `901fb62` | `RemiseController::getRemiseParEmail()` calcule le nombre de séjours puis appelle `getRemise()` | La fidélité reste désactivée en haute saison |
| 13 | 18/12 14h57 | 2 | Calcul de l'acompte à 30 % du net, arrondi au millier supérieur (R12) | `644865e` | Exemples A, B, D et F : 184 000 Ar, 360 000 Ar, 259 000 Ar et 944 000 Ar | Calcul entier avec `intdiv()` ; l'acompte ne dépasse jamais le net |
| 14 | 18/12 14h57 | 2 | Exigence du net entier pour une arrivée dans moins de 7 jours (R12) | `644865e` | Exemple G : net 2 340 000 Ar exigé en entier le 26/02/2027 pour une arrivée le 01/03/2027 | `Dates::ecartJours()` compare la date du jour simulée et l'arrivée ; 7 jours exacts donnent encore 30 % |
| 15 | 18/12 15h15 | 3 | Fonction `reserver()` et route `POST /reserver` avec transaction SQLite (R13/R15) | `9bb8a80` | Réservation disponible insérée ; indisponibilité ou exception → `ROLLBACK` | `BEGIN IMMEDIATE` dans le model ; calcul remise/taxe/acompte dans le controller |
| 16 | 18/12 16h11 | 2 | Affichage complet du devis et réponses aux questions 3 à 7 | non commité | Remise, net, taxe, total et acompte affichés avec le détail des nuits | Réponses ajoutées dans `NOTES.md` ; disponibilité contrôlée avant le devis |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `94e05fa` |
| 2 | `niveau-2` | `644865e` |
| 3 | `niveau-3` | `788f7d9` |
