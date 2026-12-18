# Notes du binôme

**Binôme :** MANJATONIELA Finaritra Daniellah (A) et RATSIMA Andriamalala Tsilavo (B)
**Groupe / classe :** Groupe B / S5

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions
| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non |
| 10 → 14 janvier | 13 → 15 janvier | Oui |
| 10 → 20 janvier | 12 → 13 janvier | Oui |
| 10 → 12 janvier | 10 → 12 janvier | Oui |

1. Condition unique : `arrivee1 < depart2 ET arrivee2 < depart1`. En considérant chaque séjour comme un intervalle semi-ouvert `[arrivée, départ)`, il y a chevauchement si le début de l’un est avant la fin de l’autre **et** le début de l’autre est avant la fin du premier. Les deux comparaisons suffisent : si l’une est fausse, les segments ne se croisent pas.
   
2. Parce que la nuit du départ n’est plus occupée : le séjour est `[arrivée, départ)`, donc le jour du départ est libre. Exemple réel : un client quitte l’hôtel le matin (check-out) et un autre arrive l’après-midi (check-in) le même jour ; refuser cette arrivée ferait perdre une nuit de location. C’est pour cela que `estChevauchement()` utilise des inégalités strictes (`arrivee1 < depart2 && depart1 > arrivee2`) : `arrivee1 == depart2` ne constitue pas un chevauchement.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
