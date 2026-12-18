# Notes du binôme

**Binôme :** MANJATONIELA Finaritra Daniellah  (A) et RATSIMA Andriamalala Tsilavo (B)
**Groupe / classe :** Groupe B - S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4), modèles et contrôleurs de base | Chevauchement et disponibilité (R2), fermetures, intégration dans l’architecture MVC |
| 2 | Tarification de base : saisons, week-end, séjour minimal (R5 à R7) | Remises et fidélité (R8 à R10), taxe (R11), acompte (R12), tables/models/controllers associés |
| 3 | Annulation et pénalités (R13, R14) | Réservation sûre avec transaction (R15), route `POST /reserver`, preuve de concurrence |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe | Rôle |
|---|---|
| `Base` | Ouvre la connexion SQLite et initialise la base avec `schema.sql` et `seed.sql` si nécessaire. |
| `Dates` | Outils de dates : lecture, écart en jours, ajout de jours, liste des nuits d’un séjour. |
| `BungalowModel` | Requêtes SQL sur les bungalows (`getBungalows()`, `parId()`). |
| `FermetureModel` | Requêtes SQL sur les périodes de fermeture des bungalows. |
| `ReservationModel` | Requêtes SQL sur les réservations, validation des demandes, tarification de base et enregistrement transactionnel. |
| `TarifModel` | Requêtes SQL sur les tarifs. |
| `RemiseModel` | Requêtes SQL sur les remises et leur période de validité. |
| `RemiseReservationModel` | Requêtes SQL sur la liaison remise/réservation. |
| `StatutModel` | Requêtes SQL sur les libellés de statut. |
| `StatusReservationModel` | Requêtes SQL sur l’historique des statuts d’une réservation. |
| `SaisonModel` | Requêtes SQL sur les saisons (coefficient et bornes de dates). |
| `TaxeModel` | Requêtes SQL sur les montants de taxe et leur date d’application. |
| `AcompteModel` | Requêtes SQL sur les paramètres d’acompte (taux, arrondi, délai). |
| `BungalowController` | Expose les bungalows disponibles à la vue. |
| `FermetureController` | Expose les fermetures d’un bungalow. |
| `ReservationController` | Orchestre la page, `POST /devis`, `POST /reserver`, la disponibilité et l’historique client. |
| `TarifController` | Expose les tarifs. |
| `RemiseController` | Choisit la meilleure remise applicable et calcule le net après remise. |
| `RemiseReservationController` | Expose les remises associées aux réservations. |
| `StatutController` | Expose les statuts. |
| `StatusReservationController` | Expose l’historique des statuts d’une réservation. |
| `SaisonController` | Détermine la saison d’une date et si un séjour contient une nuit de haute saison. |
| `TaxeController` | Prend le montant de taxe le plus récent et calcule la taxe de séjour. |
| `AcompteController` | Calcule l’acompte (30 %, arrondi au millier supérieur, net entier si arrivée proche). |

`src/utils.php` fournit aussi `jourDuFormulaire()`, qui lit la date du jour simulée dans le formulaire. `Cheuvauchement-Back.php` conserve l’ancienne version fonctionnelle du chevauchement ; elle n’est plus branchée à l’application.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ d’un autre séjour | Pas de chevauchement : intervalles semi-ouverts `[arrivée, départ)` | Test 10 → 14 janvier contre 14 → 16 janvier : accepté |
| 2 | R2 | Réservation annulée | Elle ne bloque plus le bungalow | Filtre `statut = 'CONFIRMEE'` dans la requête, test avec une réservation `ANNULEE` |
| 3 | R2 | Fermeture du bungalow pendant le séjour | La demande est refusée | Vanille 8 → 10 mars 2027 : refusé |
| 4 | R1 | Date impossible comme `2027-02-30` ou départ avant l’arrivée | La demande est refusée avec un message de date | `Dates::lire()` et `validerDemande()` |
| 5 | R3 | Deux enfants ne comptent que pour une place | Capacité calculée avec `adultes + intdiv(enfants + 1, 2)` | Tests de capacité du bungalow |
| 6 | R4 | Séjour de plus de 30 nuits | Refus explicite | `validerDemande()` avec `NUITS_MAX = 30` |
| 7 | R7 | Nuit de haute saison ou période de Noël/Nouvel An | Minimum de 3 nuits ou 5 nuits | 24 → 27 décembre : refus ; 14 → 16 juillet : refus |
| 8 | R9 | Courriel avec majuscules et espaces autour | Même client identifié | `JEAN@GMAIL.COM`, ` Jean@gmail.com ` et `jean@gmail.com` donnent le même historique |
| 9 | R11 | Plus de 7 nuits ou enfants | Taxe limitée aux 7 premières nuits, enfants exonérés | 2 adultes, 14 nuits : 28 000 Ar |
| 10 | R12 | Arrivée dans moins de 7 jours | Net entier exigé à la place de 30 % | Exemple G : net 2 340 000 Ar |
| 11 | R12 | Acompte arrondi supérieur au net | L’acompte est plafonné au net | `min($acompte, $net)` dans `AcompteController` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 0 % | 0 % (28 ou plus) |
| 7 à 13 | 30 % | 30 % (14 à 27) |
| 2 à 6 | 70 % | 70 % (4 à 13) |
| 0 ou 1, ou arrivée dépassée | 100 % | 100 % (0 à 3) |

## Réponses aux questions
**Question 1.** Quelle condition unique, avec deux comparaisons, couvre les quatre cas ? Un dessin de deux segments sur une droite aide beaucoup.
| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non |
| 10 → 14 janvier | 13 → 15 janvier | Oui |
| 10 → 20 janvier | 12 → 13 janvier | Oui |
| 10 → 12 janvier | 10 → 12 janvier | Oui |

1. Condition unique : `arrivee1 < depart2 ET arrivee2 < depart1`. En considérant chaque séjour comme un intervalle semi-ouvert `[arrivée, départ)`, il y a chevauchement si le début de l’un est avant la fin de l’autre **et** le début de l’autre est avant la fin du premier. Les deux comparaisons suffisent : si l’une est fausse, les segments ne se croisent pas.
**Question 2 (à noter dans `NOTES.md`).** Pourquoi la disponibilité doit-elle accepter une arrivée le jour d'un départ ? Donnez un exemple de la vie réelle.
2. Parce que la nuit du départ n’est plus occupée : le séjour est `[arrivée, départ)`, donc le jour du départ est libre. Exemple réel : un client quitte l’hôtel le matin (check-out) et un autre arrive l’après-midi (check-in) le même jour ; refuser cette arrivée ferait perdre une nuit de location. C’est pour cela que `estChevauchement()` utilise des inégalités strictes (`arrivee1 < depart2 && depart1 > arrivee2`) : `arrivee1 == depart2` ne constitue pas un chevauchement.

**Question 3.** Dans l'exemple C, la remise de fidélité est écartée. Dans l'exemple E, elle n'existe pas du tout. Expliquez la différence entre « non cumulable » (R10) et « non applicable » (R9).
3. En C, le client `faly@exemple.mg` a droit à 8 % de fidélité, mais la remise longue durée 10 % est plus forte : les deux sont éligibles, on en garde une seule (non-cumul, R10). En E, la haute saison rend la fidélité inapplicable : la règle R9 l’exclut avant même la comparaison ; seule la remise longue durée peut éventuellement exister.

**Question 4.** Dans l'exemple F, la taxe est de 28 000 Ar pour 14 nuits. Pourquoi ?
4. La taxe est de 2 000 Ar par adulte et par nuit, mais seulement sur les 7 premières nuits. Pour 14 nuits et 2 adultes : 2 × 2 000 × 7 = 28 000 Ar. Les 7 nuits restantes ne sont pas taxées, et les enfants sont exonérés.

**Question 5.** Une arrivée le 14 juillet 2027 (saison moyenne) et une arrivée le 15 juillet 2027 (haute saison), annulées 13 jours avant, ont des pénalités différentes (30 % et 70 %). Pourquoi ?
5. Le 14 juillet est en saison moyenne : seuils normaux, donc 13 jours avant l’arrivée ⇒ tranche 7 à 13 jours ⇒ 30 %. Le 15 juillet est en haute saison : les seuils sont doublés, donc 13 jours avant l’arrivée tombe dans la tranche 4 à 13 jours ⇒ 70 %. Pour R14, seule la nuit d’arrivée compte.

**Question 6.** Pourquoi supprimer la ligne (`DELETE`) serait une erreur pour la gérante ? Citez deux informations perdues.
6. Supprimer la ligne ferait perdre l’historique de la réservation : au moins la pénalité d’annulation et le remboursement calculés, ainsi que la date et le statut d’annulation. La gérante doit pouvoir justifier les sommes encaissées/remboursées et retrouver les séjours passés du client (fidélité R9). Une suppression logique (`ANNULEE`) garde la ligne.

**Question 7.** Entre « vérifier la disponibilité » et « insérer », deux clients peuvent se croiser. Dessinez la séquence d'événements qui produit une double réservation, puis expliquez en quoi `BEGIN IMMEDIATE` l'empêche.
7. Sans verrou :
```
A : vérifie disponibilité → libre
B : vérifie disponibilité → libre
A : INSERT → COMMIT
B : INSERT → COMMIT   → deux réservations
```
Avec `BEGIN IMMEDIATE`, chaque transaction prend le verrou d’écriture dès le début : B attend que A ait terminé. Quand B reprend, sa vérification voit la réservation de A et il refuse. Le contrôle et l’insertion deviennent atomiques.

**Question bonus.** Le déclencheur rend-il `BEGIN IMMEDIATE` inutile ? Argumentez.
Bonus. Non. Le déclencheur protège la base contre un `INSERT` direct qui chevauche une réservation confirmée, mais il ne remplace pas la transaction applicative : `BEGIN IMMEDIATE` verrouille avant les vérifications métier (disponibilité, fermetures, remise, taxe, acompte) et garantit que tout le devis et l’insertion restent cohérents. Le trigger est un dernier rempart d’intégrité SQL, pas l’orchestration métier.

## Bogue le plus instructif

- Symptôme : une réservation annulée bloquait encore le bungalow pendant la vérification de disponibilité.
- Cause : la requête récupérait les réservations sur les dates sans filtrer le statut `CONFIRMEE`.
- Correction : ajout de `statut = 'CONFIRMEE'` dans `ReservationModel::getReservationsConfirmeesParBungalow()`.
- Vérification : une réservation `ANNULEE` n’empêche plus une nouvelle réservation aux mêmes dates.
- Leçon : un statut métier doit faire partie du `WHERE`, pas seulement du nom de la méthode.
