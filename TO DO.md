# TO DO LIST
---

## 0. Préparation du projet

- [x] Installer les dépendances avec `composer install`.
- [x] Tester le projet initial.
- [x] Créer un dépôt GitHub/GitLab public.
- [x] Ajouter le deuxième membre comme collaborateur.
- [x] Initialiser Git et effectuer le premier commit.
- [x] Cloner le dépôt sur le deuxième ordinateur.
- [x] Vérifier le fonctionnement du projet sur les deux postes.
- [x] Créer les journaux individuels (journal de bord et journal IA).

---

## 1. Niveau 1 — Disponibilité et validation

### 1.1 Préparation

- [ ] Compléter le tableau des chevauchements de périodes.
- [ ] Répondre à la question 1 dans `NOTES.md`.
- [x] Définir les classes métier à créer dans `src/`.

### 1.2 Validation de la demande — Personne A

- [ ] **R1 — Validation des dates :** vérifier le format `AAAA-MM-JJ` et l'existence réelle des dates.
- [ ] **R1 — Date d'arrivée :** refuser les arrivées dans le passé.
- [ ] **R1 — Date de départ :** vérifier que le départ est après l'arrivée.
- [ ] **R3 — Capacité :** calculer les places occupées par les adultes et les enfants.
- [ ] **R4 — Durée maximale :** limiter le séjour à 30 nuits.
- [ ] **R4 — Adultes :** exiger au moins un adulte.

### 1.3 Disponibilité — Personne B

- [x] **R2 — Chevauchement :** détecter les séjours partageant au moins une nuit.
- [ ] **R2 — Requête SQL :** vérifier les conflits avec une seule requête SQL et des paramètres liés.
- [x] **R2 — Statut :** prendre uniquement les réservations `CONFIRMEE`.
- [x] **R2 — Fermetures :** considérer les périodes de fermeture comme des réservations.
- [ ] **Disponibilité :** permettre d'ignorer une réservation précise.

### 1.4 Intégration et tests

- [ ] Créer la route `POST /devis`.
- [ ] Intégrer les validations et la disponibilité.
- [ ] Afficher clairement les messages de refus.
- [ ] Tester tous les cas du niveau 1.
- [ ] Répondre à la question 2 dans `NOTES.md`.
- [ ] Effectuer une relecture croisée du code.

---

## 2. Niveau 2 — Tarification

### 2.1 Tarification de base — Personne A

- [ ] **R5 — Saisons :** identifier les saisons basse, moyenne et haute pour chaque nuit.
- [ ] **R6 — Week-end :** appliquer une majoration de 20 % les vendredis et samedis.
- [ ] **R6 — Prix :** calculer le prix de chaque nuit selon les coefficients saisonnier et week-end.
- [ ] **Arrondis :** effectuer les calculs en nombres entiers, sans `float`.
- [ ] **R7 — Noël/Nouvel An :** imposer 5 nuits minimum.
- [ ] **R7 — Haute saison :** imposer 3 nuits minimum.
- [ ] **R7 — Autres périodes :** imposer 1 nuit minimum.
- [ ] Générer le détail du prix nuit par nuit.

### 2.2 Remises et calcul final — Personne B

- [x] **R8 — Remise longue durée :** 10 % dès 7 nuits et 15 % dès 14 nuits.
- [x] **R9 — Historique client :** compter les séjours terminés à partir du courriel.
- [x] **R9 — Identification :** ignorer les majuscules et les espaces autour du courriel.
- [x] **R9 — Fidélité :** appliquer 5 % dès 2 séjours terminés et 8 % dès 5 séjours.
- [x] **R9 — Haute saison :** désactiver la remise fidélité si une nuit est de haute saison.
- [x] **R10 — Remises :** ne pas cumuler les remises et retenir la plus avantageuse.
- [x] **R10 — Égalité :** privilégier la remise longue durée.
- [x] Créer les tables `tarif`, `remise`, `statut` et les tables de liaison avec migration SQLite (B).
- [x] Créer les tables `saison` et `taxe` avec migration SQLite (B).
- [x] Créer les models et controllers correspondant aux tables de la base (B).
- [x] **R11 — Taxe :** calculer 2 000 Ar par adulte et par nuit sur les 7 premières nuits.
- [x] Prendre le montant de taxe le plus récent avant la date d'arrivée (B).
- [ ] **R12 — Acompte :** calculer 30 % du net, arrondi au millier supérieur.
- [ ] **R12 — Arrivée proche :** exiger le net entier si l'arrivée est dans moins de 7 jours.

### 2.3 Intégration et tests

- [x] Définir ensemble les noms et paramètres des méthodes.
- [x] Renommer les fonctions avec des noms explicites `get...` et `verifier...` (B).
- [ ] Intégrer les calculs dans `POST /devis`.
- [ ] Afficher le nombre de nuits.
- [ ] Afficher le détail des prix par nuit.
- [ ] Afficher le sous-total.
- [ ] Afficher la remise et son pourcentage.
- [ ] Afficher le net.
- [ ] Afficher la taxe de séjour.
- [ ] Afficher le total.
- [ ] Afficher l'acompte.
- [ ] Tester les exemples A à H du sujet.
- [ ] Répondre aux questions 3 et 4 dans `NOTES.md`.
- [ ] Effectuer une relecture croisée du code.

---

## 3. Niveau 3 — Annulation et réservation sûre

### 3.1 Annulation — Personne A

- [ ] **R13 — Jours :** calculer le nombre de jours avant l'arrivée.
- [ ] **R13 — Pénalité :** appliquer les taux de 0 %, 30 %, 70 % ou 100 %.
- [ ] **R14 — Haute saison :** doubler les seuils de jours si la nuit d'arrivée est en haute saison.
- [ ] **R13 — Remboursement :** calculer le montant à rembourser.
- [ ] **R13 — Reste dû :** calculer le montant restant à payer.
- [ ] **Annulation logique :** modifier le statut en `ANNULEE` sans supprimer la ligne.
- [ ] Enregistrer la pénalité, le remboursement et la date d'annulation.
- [ ] Refuser une réservation inexistante.
- [ ] Refuser une réservation déjà annulée.
- [ ] Refuser une annulation à la date du départ ou après.
- [ ] Créer la table de décision des pénalités dans `NOTES.md`.

### 3.2 Réservation sécurisée — Personne B

- [ ] Créer la route `POST /reserver`.
- [ ] Refaire tous les contrôles du niveau 1.
- [ ] Recalculer le devis du niveau 2.
- [ ] Démarrer une transaction avec `BEGIN IMMEDIATE`.
- [ ] Vérifier la disponibilité pendant la transaction.
- [ ] Insérer la réservation si elle est disponible.
- [ ] Enregistrer le net, la taxe et l'acompte versé.
- [ ] Terminer la transaction avec `COMMIT` en cas de succès.
- [ ] Effectuer `ROLLBACK` en cas d'erreur ou d'exception.

### 3.3 Preuve de concurrence — Personne B

- [ ] Créer le script `concurrence.php`.
- [ ] Ouvrir deux connexions SQLite sur le même fichier.
- [ ] Démontrer le risque de double réservation sans verrou.
- [ ] Démontrer la protection avec `BEGIN IMMEDIATE`.
- [ ] Vérifier que la seconde réservation est refusée lorsque la première transaction détient le verrou.

### 3.4 Intégration et tests

- [ ] Intégrer la route `POST /annuler/@id`.
- [ ] Tester les pénalités hors haute saison.
- [ ] Tester les pénalités en haute saison.
- [ ] Tester les réservations acceptées et refusées.
- [ ] Vérifier qu'une réservation annulée ne bloque plus le bungalow.
- [ ] Vérifier qu'un séjour annulé ou futur ne compte pas dans la fidélité.
- [ ] Répondre aux questions 5, 6 et 7 dans `NOTES.md`.
- [ ] Effectuer une relecture croisée du code.

---

## 4. Bonus

### Bonus A — Prochaine arrivée libre

- [ ] Rechercher la première date permettant un séjour de plusieurs nuits consécutives.
- [ ] Limiter la recherche à un horizon d'un an.
- [ ] Afficher la date trouvée ou « aucune ».
- [ ] Intégrer le résultat dans la page.

### Bonus B — Déclencheur SQL

- [ ] Créer le fichier `bonus-declencheur.sql`.
- [ ] Créer un `TRIGGER` SQLite empêchant les réservations confirmées qui se chevauchent.
- [ ] Utiliser le message d'erreur `CHEVAUCHEMENT`.
- [ ] Tester le déclencheur avec deux `INSERT` directs.
- [ ] Répondre à la question bonus dans `NOTES.md`.

---

## 5. Git et suivi du travail

À effectuer pendant tout le développement.

- [ ] Effectuer au moins un commit par tâche.
- [ ] Utiliser des messages de commit courts en français.
- [ ] Noter la date et l'heure dans le journal individuel.
- [ ] Noter le niveau et la tâche réalisée.
- [ ] Enregistrer les 7 premiers caractères du hash du commit.
- [ ] Indiquer les jeux d'essai vérifiés.
- [ ] Déclarer les utilisations de l'IA dans le journal IA.
- [ ] Noter les réponses conservées, modifiées ou rejetées.
- [ ] Documenter les vérifications effectuées.
- [ ] Créer les étiquettes `niveau-1`, `niveau-2` et `niveau-3`.
- [ ] Envoyer régulièrement les commits avec `git push`.
- [ ] Envoyer les étiquettes avec `git push --tags`.

---

## 6. Livraison finale

- [ ] Livrer le code complet avec les routes dans `public/index.php`.
- [ ] Livrer les classes métier dans `src/`.
- [ ] Livrer `concurrence.php`.
- [ ] Livrer un journal de bord individuel par étudiant.
- [ ] Livrer un journal IA individuel par étudiant.
- [ ] Compléter `NOTES.md` avec la répartition des tâches.
- [ ] Documenter l'architecture du projet.
- [ ] Documenter au moins 5 cas limites (exigence, cas, décision et vérification).
- [ ] Ajouter la table de décision des annulations.
- [ ] Répondre aux questions 1 à 7.
- [ ] Décrire un bogue instructif.
- [ ] Ajouter une capture d'écran d'un devis.
- [ ] Ajouter une capture d'écran d'un refus.
- [ ] Ajouter une capture d'écran d'une réservation.
- [ ] Ajouter une capture d'écran d'une annulation.
- [ ] Tester le projet depuis une base SQLite neuve.
- [ ] Vérifier que tous les commits sont poussés.
- [ ] Vérifier que le dépôt est public et accessible sans connexion.
- [ ] Transmettre l'adresse du dépôt public à l'enseignant.

---

**Important :** chaque membre doit être capable d'expliquer et de modifier l'ensemble du code, y compris les parties réalisées par son binôme.