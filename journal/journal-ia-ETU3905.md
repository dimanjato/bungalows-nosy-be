# Journal d'usage de l'IA individuel

**Nom et prénom :** RATSIMA Andriamalala Tsilavo  
**Numéro étudiant :** ETU003905  
**Binôme avec :** MANJATONIELA Finaritra Daniellah (ETU003896)

## Journal

| N°  | Heure | Outil et modèle | Demande (résumé en une phrase)                                                   | Réponse : gardée, modifiée ou rejetée | Vos modifications                                                                                   | Vérification faite (jeu d'essai, relecture)                                          | Hash du commit |
| --- | ----- | --------------- | -------------------------------------------------------------------------------- | ------------------------------------- | --------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------ | -------------- |
| 1   | 11h00 | ChatGPT         | Générer des données de test pour les réservations des trois bungalows existants. | Modifiée                              | Adaptation des données aux identifiants, capacités et tarifs des bungalows.                         | Vérification des données et des contraintes SQL.                                     | `5187ac0`      |
| 2   | 11h10 | ChatGPT         | Écrire une fonction PHP pour récupérer les réservations d'un bungalow avec PDO.  | Modifiée                              | Ajout du filtrage sur le statut `CONFIRMEE` et correction de la requête SQL.                        | Relecture de la requête et vérification du résultat attendu.                         | `44e89c6`      |
| 3   | 11h20 | ChatGPT         | Créer une fonction pour détecter les chevauchements entre deux séjours.          | Gardée                                | Utilisation d'une fonction indépendante `isChevauchement()` basée sur les intervalles semi-ouverts. | Vérification des cas de chevauchement et des départs/arrivées le même jour.          | `10583c4`      |
| 4   | 11h25 | ChatGPT         | Séparer la vérification des réservations et des périodes de fermeture.           | Gardée                                | Création de fonctions distinctes `verifyReservation()` et `verifyFermeture()`.                      | Relecture des conditions SQL et vérification de la logique de comparaison des dates. | `7cd9dd7`      |
| 5   | 11h30 | ChatGPT         | Regrouper les vérifications dans une fonction globale de disponibilité.          | Gardée                                | Création de `verifyReservation()` qui appelle les deux fonctions de vérification.                   | Vérification du résultat global : disponibilité ou indisponibilité.                  | `7cd9dd7`      |
| 6   | 12h53 | OpenCode / big-pickle | Répartir les fonctions de `Cheuvauchement.php` dans les models et les controllers existants. | Modifiée                      | SQL déplacée dans `ReservationModel::confirmeesParBungalow()` et `FermetureModel::pourBungalow()` ; logique métier mise dans `ReservationController` ; fichier source renommé `Cheuvauchement-Back.php`. | Relecture du diff : aucune requête SQL dans le contrôleur, aucune logique métier dans les models. | `94e05fa` |
| 7   | 13h38 | OpenCode / big-pickle | Créer les tables `tarif`, `remise`, `statut` et les tables de liaison avec une migration SQLite. | Modifiée | Ajout de `id_prix` dans `reservation`, des indexes et des données initiales ; `schema.sql` et `seed.sql` alignés avec la migration. | Migration exécutée sur une copie puis sur la base réelle ; contrôle du schéma et des données avec Node/sqlite. | non commité |
| 8   | 13h38 | OpenCode / big-pickle | Créer un model et un controller par table, puis ajouter `getRemise()` et `applyRemise()`. | Modifiée | SQL placée dans les models ; logique de choix de remise et calcul du net placés dans `RemiseController` ; contrôleurs d'accès créés pour les nouvelles tables. | Vérification des règles R8 à R10 : 15 % dès 14 nuits, 10 % dès 7 nuits, fidélité 5 %/8 %, non-cumul et priorité à la durée en cas d'égalité. | non commité |
| 9   | 13h38 | OpenCode / big-pickle | Renommer les fonctions avec des noms plus explicites du type `getRemise` et `getReservationConfirmees`. | Gardée | Renommage en `getReservationsConfirmeesParBungalow()`, `getBungalows()`, `getRemisesActivesLe()`, `verifierDisponibiliteReservation()`, etc. ; mise à jour de tous les appels. | Recherche des anciens noms dans `src/` : seules les fonctions historiques de `Cheuvauchement-Back.php` restent inchangées. | non commité |

## Bilan personnel

1. J'ai utilisé l'IA pour générer des données de test adaptées aux trois bungalows existants.
2. J'ai appris à utiliser PDO et les requêtes préparées pour récupérer les réservations confirmées d'un bungalow.
3. J'ai compris la logique de chevauchement entre deux séjours : un départ et une arrivée le même jour ne constituent pas un chevauchement.
4. J'ai séparé les responsabilités en plusieurs fonctions : détection du chevauchement, vérification des réservations et vérification des fermetures.
5. J'ai regroupé ces vérifications dans une fonction globale afin de centraliser le contrôle de disponibilité.
6. J'ai appris à séparer les responsabilités : les requêtes SQL restent dans les models et la logique métier dans les controllers.
7. J'ai utilisé l'IA pour concevoir la migration des tables de tarification, de remise et de statut sans casser les données existantes.
8. J'ai vérifié que le calcul de remise respecte le non-cumul et la priorité à la remise longue durée en cas d'égalité.
9. J'ai remplacé les noms courts ou ambigus par des noms explicites pour rendre le code plus lisible.

## Déclaration

- [x] Ce journal recense les usages de l'IA ayant influencé mon travail.
- [x] Je peux expliquer et justifier l'ensemble du code livré.
