# Journal de bord individuel (exemple rempli)

**Nom et prénom :** MANJATONIELA Finaritra Daniellah
**Numéro étudiant :** ETU3896
**Binôme avec :** 

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h20 | 1 | Validation des dates (R1) | `df8d16` | Départ = arrivée : refus | `2027-2-5` acceptée à tort, lecture stricte du format |
| 2 | 18/12 11h40 | 1 | Contrôle de capacité et d'adulte (R3, R4) | `df8d16` | Vanille 2 / 5 enfants : refus | Arrondi supérieur oublié au premier essai |
| 3 | 18/12 12h05 | 1 | Route `POST /devis`, affichage des refus | `df8d16` | 15 essais du niveau 1 | Tous réussis sauf la date invalide, testée avec `curl` |
| 4 | 18/12 14h10 | 2.1 | Tarification de base (R5, R6, R7, entiers, détail nuit par nuit) | `df8d16e` | Calcul nuit par nuit, majoration WE +20 %, durées min 5/3/1 nuits, détail affiché | Erreur de syntaxe `$tarif` corrigée (accolade fermante en trop dans `devis()`) ; tout en `int` (`intdiv`) sans `float` |
| 5 | 18/12 15h30 | R13 & R14 / Annulation complète | Finaliser les seuils R13 (`0 %`, `30 %`, `70 %`, `100 %`), le doublement des seuils en haute saison (R14), l'action contrôleur `annuler()` et la mise à jour de `NOTES.md` | `c602ca9` | Ajout de `calculerReglementAnnulation()` et `annulerReservation()` dans `ReservationModel.php`, ajout de `annuler()` dans `ReservationController.php`, schéma SQLite `user_version = 3` pris en compte | Tout en `int` / `intdiv()` sans `float` ; suppression de `test_annulation.php` avant commit ; vérification que l'annulation logique ne fait jamais de `DELETE` |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4` |
| 2 | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits | `f6e07c3` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `94e05fa` |
| 2 | `niveau-2` | `5644b91` |
| 3 | `niveau-3` | `c602ca9` |

