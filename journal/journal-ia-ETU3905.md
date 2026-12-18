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
| 7   | 13h38 | OpenCode / big-pickle | Créer les tables `tarif`, `remise`, `statut` et les tables de liaison avec une migration SQLite. | Modifiée | Ajout de `id_prix` dans `reservation`, des indexes et des données initiales ; `schema.sql` et `seed.sql` alignés avec la migration. | Migration exécutée sur une copie puis sur la base réelle ; contrôle du schéma et des données avec Node/sqlite. | `07be455` |
| 8   | 13h38 | OpenCode / big-pickle | Créer un model et un controller par table, puis ajouter `getRemise()` et `applyRemise()`. | Modifiée | SQL placée dans les models ; logique de choix de remise et calcul du net placés dans `RemiseController` ; contrôleurs d'accès créés pour les nouvelles tables. | Vérification des règles R8 à R10 : 15 % dès 14 nuits, 10 % dès 7 nuits, fidélité 5 %/8 %, non-cumul et priorité à la durée en cas d'égalité. | `07be455` |
| 9   | 13h38 | OpenCode / big-pickle | Renommer les fonctions avec des noms plus explicites du type `getRemise` et `getReservationConfirmees`. | Gardée | Renommage en `getReservationsConfirmeesParBungalow()`, `getBungalows()`, `getRemisesActivesLe()`, `verifierDisponibiliteReservation()`, etc. ; mise à jour de tous les appels. | Recherche des anciens noms dans `src/` : seules les fonctions historiques de `Cheuvauchement-Back.php` restent inchangées. | `07be455` |
| 10  | 13h50 | OpenCode / big-pickle | Ajouter la règle R9 qui supprime la remise fidélité si une nuit est de haute saison. | Modifiée | `getRemise()` accepte désormais les dates d'arrivée et de départ ; `SaisonController` détecte les nuits du 15/07 au 15/09 et du 15/12 au 05/01. | Vérification sur 13 → 18 juillet 2027 : aucune remise ; sur 8 → 15 février 2027 : remise longue durée 10 % conservée. | `72cdde2` |
| 11  | 13h50 | OpenCode / big-pickle | Ajouter la règle R11 de taxe de séjour. | Gardée | Création de `TaxeController::getTaxeSejour()` avec 2 000 Ar par adulte et par nuit, limité aux 7 premières nuits. | Vérification : 2 adultes sur 3 nuits donnent 12 000 Ar ; 2 adultes sur 14 nuits donnent 28 000 Ar. | `72cdde2` |
| 12  | 14h04 | OpenCode / big-pickle | Créer les tables `saison` et `taxe` et prendre le montant de taxe le plus récent. | Modifiée | Création de `SaisonModel`, `TaxeModel` et de `migration-saison-taxe.sql` ; les controllers utilisent désormais la base au lieu des constantes. | Migration validée avec Node/sqlite : 7 saisons, 2 taxes, taxe 2 000 Ar retenue pour une arrivée en 2027, saison `HAUTE` le 17/07/2027. | `72cdde2` |
| 13  | 14h36 | OpenCode / big-pickle | Compter les séjours terminés à partir du courriel. | Gardée | Ajout de `ReservationModel::getReservationsConfirmeesParEmail()` et `ReservationController::getNombreSejoursTermines()` avec normalisation `strtolower(trim())`. | Vérification via Node/sqlite : le courriel est insensible à la casse et aux espaces ; une réservation annulée ou future n'est pas comptée. | `901fb62` |
| 14  | 14h36 | OpenCode / big-pickle | Brancher l'historique client sur le calcul de la remise. | Modifiée | `RemiseController::getRemiseParEmail()` calcule le nombre de séjours terminés avant d'appeler `getRemise()`. | Le nombre est obtenu à partir de `jourDuFormulaire()`, puis la remise fidélité suit les seuils de 2 et 5 séjours. | `901fb62` |
| 15  | 14h49 | OpenCode / big-pickle | Calculer l'acompte à 30 % du net avec arrivée proche. | Modifiée | Création de `AcompteController` avec arrondi entier au millier supérieur et retour du net complet si l'arrivée est à moins de 7 jours. | Vérification sur les exemples A, B, D, F et G du sujet ; l'acompte est plafonné au net. | `644865e` |
| 16  | 15h15 | OpenCode / big-pickle | Implémenter la fonction `reserver()` et la route `POST /reserver` avec transaction SQLite. | Modifiée | Ajout de `ReservationModel::reserver()` avec `BEGIN IMMEDIATE`, `COMMIT` et `ROLLBACK` ; orchestration remise/taxe/acompte dans `ReservationController`. | Réservation disponible insérée ; indisponibilité ou exception déclenche un `ROLLBACK`. | `9bb8a80` |
| 17  | 16h11 | OpenCode / big-pickle | Compléter l’affichage du devis et répondre aux questions du sujet. | Modifiée | `ReservationController::devis()` calcule et transmet remise, net, taxe, total et acompte ; `NOTES.md` contient les réponses 3 à 7 et bonus. | Contrôle visuel de la vue et relecture des réponses ; `git diff --check` propre. | non commité |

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
10. J'ai déplacé la détection de haute saison dans un contrôleur dédié pour éviter de dupliquer les bornes de dates.
11. J'ai isolé le calcul de la taxe dans un contrôleur distinct afin de garder le calcul du net indépendant.
12. J'ai déplacé les bornes de saison et les montants de taxe dans la base pour pouvoir les faire évoluer sans modifier le code.
13. J'ai normalisé le courriel côté controller et laissé le model ne faire que la sélection SQL des réservations confirmées.
14. J'ai isolé l'acompte dans un contrôleur dédié pour garder l'arrondi et la règle d'arrivée proche au même endroit.
15. J'ai regroupé l'enregistrement d'une réservation dans une transaction pour éviter les réservations partielles.
16. J'ai complété l'affichage du devis pour montrer tous les montants intermédiaires et j'ai explicité les réponses aux questions du sujet.

## Déclaration

- [x] Ce journal recense les usages de l'IA ayant influencé mon travail.
- [x] Je peux expliquer et justifier l'ensemble du code livré.
