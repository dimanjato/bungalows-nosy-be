# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** MANJATONIELA Finaritra Daniellah
**Numéro étudiant :** ETU003896
**Binôme avec :** RATSIMA Andriamalala Tsilavo (ETU003905)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h30 | Gemini | Ajouter la validation des dates, de la capacité et de la durée sur la demande | Modifiée | Placée dans `ReservationModel`, capacité ajustée avec `intdiv($enfants + 1, 2)` (2 enfants = 1 place) et retour anticipé retiré pour tout afficher | Tests dates invalides/passées, `départ <= arrivée`, `> 30` nuits, `adultes < 1`, capacité et relecture du code | `df8d16e` |
| 2 | 12h55 | Gemini | Adapter l'appel de validation dans `ReservationController` pour `POST /devis` | Gardée | Branché sur `$this->reservations->validerDemande(...)` et renvoyé les erreurs dans `$resultat['erreurs']` | Relecture de `ReservationController` et de la vue `accueil` (`$resultat['erreurs']`) | `df8d16e` |
| 3 | 13h07 | Gemini | Diagnostiquer l'erreur `500` lors de l'envoi de `POST /devis` | Gardée | Lancement du serveur avec `display_errors=1` pour identifier la cause exacte de l'erreur `500` | Test `POST /devis` sur le serveur intégré PHP et vérification de la méthode `BungalowModel` | `df8d16e` |
| 4 | 13h20 | Gemini | Comprendre la logique de tarification nuit par nuit (2.1) et charger le seed SQLite | Gardée | Création du schéma dans un fichier SQLite persistant et insertion des données (`bungalow`, `fermeture`, `reservation`) | Vérification `.tables` et `SELECT COUNT(*)` ; validation niveau 1 confirmée sur `POST /devis` | `df8d16e` |

## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates.
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.

df8d16e
# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** MANJATONIELA Finaritra Daniellah
**Numéro étudiant :** ETU003896
**Binôme avec :** RATSIMA Andriamalala Tsilavo (ETU003905)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h30 | Gemini | Ajouter la validation des dates, de la capacité et de la durée sur la demande | Modifiée | Placée dans `ReservationModel`, capacité ajustée avec `intdiv($enfants + 1, 2)` (2 enfants = 1 place) et retour anticipé retiré pour tout afficher | Tests dates invalides/passées, `départ <= arrivée`, `> 30` nuits, `adultes < 1`, capacité et relecture du code | `df8d16e` |
| 2 | 12h55 | Gemini | Adapter l'appel de validation dans `ReservationController` pour `POST /devis` | Gardée | Branché sur `$this->reservations->validerDemande(...)` et renvoyé les erreurs dans `$resultat['erreurs']` | Relecture de `ReservationController` et de la vue `accueil` (`$resultat['erreurs']`) | `df8d16e` |
| 3 | 13h07 | Gemini | Diagnostiquer l'erreur `500` lors de l'envoi de `POST /devis` | Gardée | Lancement du serveur avec `display_errors=1` pour identifier la cause exacte de l'erreur `500` | Test `POST /devis` sur le serveur intégré PHP et vérification de la méthode `BungalowModel` | `df8d16e` |
| 4 | 13h20 | Gemini | Comprendre la logique de tarification nuit par nuit (2.1) et charger le seed SQLite | Gardée | Création du schéma dans un fichier SQLite persistant et insertion des données (`bungalow`, `fermeture`, `reservation`) | Vérification `.tables` et `SELECT COUNT(*)` ; validation niveau 1 confirmée sur `POST /devis` | `df8d16e` |
| 5 | 14h05 | Gemini | Corriger l'erreur de syntaxe `$tarif` dans `ReservationController::devis()` et compléter `ReservationModel` pour la 2.1 | Gardée | Suppression des accolades fermantes prématurées et du message niveau 1, ajout de `calculerTarificationBase()` et `analyserPeriodeNuit()` en entiers (`intdiv`) | Relecture de `ReservationController.php`, `ReservationModel.php` et de la vue ; calcul en entiers sans `float` | `d21c776` |
| 6 | 14h42 | Gemini | Ajouter `parId()`, `verifierAnnulation()` et `enregistrerAnnulation()` dans `ReservationModel` (3.1 sans les seuils R13/R14) | Gardée | Intégration dans `ReservationModel.php` avec contrôle d'existence, de statut `ANNULEE`, de date >= départ, jours avant arrivée et `UPDATE` logique | Script CLI `test_annulation.php` en SQLite `:memory:` (inexistante, déjà annulée, après départ, valide HS +20j, `UPDATE` logique) | `53bcc78` |

## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates.
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
