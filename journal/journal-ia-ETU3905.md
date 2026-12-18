# Journal d'usage de l'IA individuel

**Nom et prénom :** RATSIMA Andriamalala Tsilavo  
**Numéro étudiant :** ETU003905  
**Binôme avec :** MANJATONIELA Finaritra Daniellah (ETU003896)

## Journal

| N°  | Heure | Outil et modèle | Demande (résumé en une phrase)                                                   | Réponse : gardée, modifiée ou rejetée | Vos modifications                                                                                   | Vérification faite (jeu d'essai, relecture)                                          | Hash du commit                             |
| --- | ----- | --------------- | -------------------------------------------------------------------------------- | ------------------------------------- | --------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------ | ------------------------------------------ |
| 1   | 11h00 | ChatGPT         | Générer des données de test pour les réservations des trois bungalows existants. | Modifiée                              | Adaptation des données aux identifiants, capacités et tarifs des bungalows.                         | Vérification des données et des contraintes SQL.                                     | ``                                         |
| 2   | 11h10 | ChatGPT         | Écrire une fonction PHP pour récupérer les réservations d'un bungalow avec PDO.  | Modifiée                              | Ajout du filtrage sur le statut `CONFIRMEE` et correction de la requête SQL.                        | Relecture de la requête et vérification du résultat attendu.                         | `44e89c6aa11f936f493e300d057a6a8057d1648b` |
| 3   | 11h20 | ChatGPT         | Créer une fonction pour détecter les chevauchements entre deux séjours.          | Gardée                                | Utilisation d'une fonction indépendante `isChevauchement()` basée sur les intervalles semi-ouverts. | Vérification des cas de chevauchement et des départs/arrivées le même jour.          | `7cd9dd7304d05564a28f4818eec2e35de6c7f6be` |
| 4   | 11h25 | ChatGPT         | Séparer la vérification des réservations et des périodes de fermeture.           | Gardée                                | Création de fonctions distinctes `verifyReservation()` et `verifyFermeture()`.                      | Relecture des conditions SQL et vérification de la logique de comparaison des dates. | ` `                                        |
| 5   | 11h30 | ChatGPT         | Regrouper les vérifications dans une fonction globale de disponibilité.          | Gardée                                | Création de `verifyCheuvauchement()` qui appelle les deux fonctions de vérification.                | Vérification du résultat global : disponibilité ou indisponibilité.                  | ``                                         |

## Bilan personnel

1. J'ai utilisé l'IA pour générer des données de test adaptées aux trois bungalows existants.
2. J'ai appris à utiliser PDO et les requêtes préparées pour récupérer les réservations confirmées d'un bungalow.
3. J'ai compris la logique de chevauchement entre deux séjours : un départ et une arrivée le même jour ne constituent pas un chevauchement.
4. J'ai séparé les responsabilités en plusieurs fonctions : détection du chevauchement, vérification des réservations et vérification des fermetures.
5. J'ai regroupé ces vérifications dans une fonction globale afin de centraliser le contrôle de disponibilité.

## Déclaration

- [x] Ce journal recense les usages de l'IA ayant influencé mon travail.
- [x] Je peux expliquer et justifier l'ensemble du code livré.
