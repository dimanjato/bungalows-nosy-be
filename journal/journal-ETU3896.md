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

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4` |
| 2 | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits | `f6e07c3` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `df8d16` |
| 2 | | |
| 3 | | |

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
| 4 | 18/12 14h10 | 2.1 | Tarification de base (R5, R6, R7, entiers, détail nuit par nuit) | `d21c776` | Calcul nuit par nuit, majoration WE +20 %, durées min 5/3/1 nuits, détail affiché | Erreur de syntaxe `$tarif` corrigée (accolade fermante en trop dans `devis()`) ; tout en `int` (`intdiv`) sans `float` |
| 5 | 18/12 14h42 | 3.1 | Gardes d'annulation, jours avant arrivée et annulation logique (`ReservationModel`) | `53bcc78` | 5 cas via `test_annulation.php` (inexistante, déjà `ANNULEE`, date >= départ, valide HS +20j, `UPDATE` logique) | Tous réussis ; seuils de pénalité R13/R14 et table `NOTES.md` restants à compléter |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4` |
| 2 | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits | `f6e07c3` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `df8d16` |
| 2 | | |
| 3 | | |
