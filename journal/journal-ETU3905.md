# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RATSIMA Andriamalala Tsilavo
**Numéro étudiant :** ETU003905
**Binôme avec :** MANJATONIELA Finaritra Daniellah (ETU003896)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h37 | 1 | Condition de chevauchement entre deux périodes (R2) | `10583c4` | Tableau à la main : 4 cas sur 4 | Dessin de deux segments fait sur papier avant de coder |
| 2 | 18/12 12h37 | 1 | Requête SQL de disponibilité, réservations confirmées | `44e89c6` | Ylang 13 → 15 janvier : refus | Réservation annulée encore bloquante, filtre sur le statut ajouté |
| 3 | 18/12 12h37 | 1 | Fermetures dans la disponibilité | `7cd9dd7` | Vanille 8 → 10 mars : accepté | Bornes identiques à celles des réservations |
| 4 | 18/12 13h30 | 2 | Séjour minimal (R7) | `d4c2e76` | 24 → 27 décembre 2027 : refus | La boucle sur les nuits ne s'arrête pas à la première nuit de haute saison |
| 5 | 18/12 14h10 | 2 | Remises, non-cumul, fidélité (R8 à R10) | `3b5a8f1` | Exemples C, D, D2, E | Fidélité absente en haute saison, testée sur E |
| 6 | 18/12 14h40 | 2 | Taxe et acompte (R11, R12) | `f6e07c3` | Exemples G et H | Acompte arrondi au millier supérieur |
| 7 | 18/12 12h53 | 1 | Répartition des fonctions de `Cheuvauchement.php` dans les models/controllers existants (R2) | `94e05fa` | Ylang 13 → 15 janvier : refus ; Vanille 8 → 10 mars : accepté | Aucune requête SQL dans `ReservationController`, aucune logique métier dans les models ; fichier renommé `Cheuvauchement-Back.php` |
| 8 | 18/12 13h38 | 2 | Création des tables `tarif`, `remise`, `statut` et des tables de liaison, plus migration SQLite (R8 à R10) | non commité | Base migrée : 3 tarifs, 4 remises, 2 statuts, 9 réservations avec `id_prix`, 12 lignes `status_reservation` | `id_prix` ajouté à `reservation` ; migration vérifiée avec Node/sqlite ; `user_version = 1` |
| 9 | 18/12 13h38 | 2 | Création d'un model et d'un controller pour chaque table, avec `getRemise()` et `applyRemise()` | non commité | `getRemise()` : 14 nuits → 15 %, 7 nuits → 10 %, fidélité 5 %/8 %, haute saison sans fidélité | SQL uniquement dans les models ; calcul du prix net dans `RemiseController` |
| 10 | 18/12 13h38 | 2 | Renommage des fonctions avec des noms explicites `get...` et `verifier...` | non commité | `getReservationsConfirmeesParBungalow()`, `getBungalows()`, `getRemisesActivesLe()`, `verifierDisponibiliteReservation()` | Relecture des appels : plus d'ancien nom actif hors `Cheuvauchement-Back.php` |
| 11 | 18/12 13h50 | 2 | Désactivation de la remise fidélité dès qu'une nuit est de haute saison (R9) | non commité | 13 → 18 juillet 2027 avec 8 séjours terminés : aucune remise ; 8 → 15 février 2027 : remise longue durée 10 % conservée | Détection via `SaisonController::contientNuitHauteSaison()` sur toutes les nuits du séjour |
| 12 | 18/12 13h50 | 2 | Calcul de la taxe de séjour à 2 000 Ar par adulte et par nuit sur 7 nuits maximum (R11) | non commité | 3 nuits, 2 adultes : 12 000 Ar ; 14 nuits, 2 adultes : 28 000 Ar | Enfants non comptés ; taxe plafonnée à 7 nuits dans `TaxeController` |
| 13 | 18/12 14h04 | 2 | Création des tables `saison` et `taxe`, avec migration SQLite et models dédiés | non commité | Migration appliquée : 7 saisons, 2 taxes ; taxe retenue le 13/07/2027 = 2 000 Ar | `SaisonController` utilise `saison` ; `TaxeController` utilise la taxe la plus récente avant l'arrivée |
| 14 | 18/12 14h04 | 2 | Remplacement des bornes et du montant codés en dur par les données des tables `saison` et `taxe` | non commité | 17 juillet 2027 : saison `HAUTE` ; 13 juillet 2027 : taxe 2 000 Ar au lieu de 1 800 Ar | Relecture SQL : requêtes paramétrées dans les models, décision métier dans les controllers |
| 15 | 18/12 14h36 | 2 | Comptage des séjours terminés à partir du courriel (R9) | non commité | `Jean@gmail.com`, `  JEAN@GMAIL.COM  ` et `jean@gmail.com` donnent le même nombre de séjours terminés | Seules les réservations `CONFIRMEE` dont `depart <= jourDuFormulaire()` sont comptées |
| 16 | 18/12 14h36 | 2 | Branchement du historique client sur le calcul de remise (R9) | non commité | `RemiseController::getRemiseParEmail()` calcule le nombre de séjour puis appelle `getRemise()` | La fidélité reste désactivée en haute saison |
| 17 | 18/12 14h49 | 2 | Calcul de l'acompte à 30 % du net, arrondi au millier supérieur (R12) | non commité | Exemples A, B, D et F : 184 000 Ar, 360 000 Ar, 259 000 Ar et 944 000 Ar | Calcul entier avec `intdiv()` ; l'acompte ne dépasse jamais le net |
| 18 | 18/12 14h49 | 2 | Exigence du net entier pour une arrivée dans moins de 7 jours (R12) | non commité | Exemple G : net 2 340 000 Ar exigé en entier le 26/02/2027 pour une arrivée le 01/03/2027 | `Dates::ecartJours()` compare la date du jour simulée et l'arrivée ; 7 jours exacts donnent encore 30 % |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `91d2e6c` | Le contrôle de date mélange lecture et règle métier : séparer | `2a6b9c0` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | | |
| 2 | `niveau-2` | `f6e07c3` |
| 3 | | |
