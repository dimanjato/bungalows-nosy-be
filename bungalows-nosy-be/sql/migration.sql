PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

CREATE TABLE IF NOT EXISTS tarif (
    id      INTEGER PRIMARY KEY,
    montant INTEGER NOT NULL CHECK (montant > 0),
    "date"  TEXT    NOT NULL
);

CREATE TABLE IF NOT EXISTS remise (
    id          INTEGER PRIMARY KEY,
    libelle     TEXT    NOT NULL UNIQUE,
    pourcentage INTEGER NOT NULL CHECK (pourcentage >= 0 AND pourcentage <= 100),
    dateDebut   TEXT    NOT NULL,
    dateFin     TEXT    NOT NULL,
    CHECK (dateFin >= dateDebut)
);

CREATE TABLE IF NOT EXISTS statut (
    id      INTEGER PRIMARY KEY,
    libelle TEXT    NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS saison (
    id          INTEGER PRIMARY KEY,
    libelle     TEXT    NOT NULL CHECK (libelle IN ('BASSE','MOYENNE','HAUTE')),
    coefficient INTEGER NOT NULL CHECK (coefficient > 0),
    dateDebut   TEXT    NOT NULL,
    dateFin     TEXT    NOT NULL,
    CHECK (dateFin >= dateDebut)
);

CREATE TABLE IF NOT EXISTS taxe (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    montant INTEGER NOT NULL CHECK (montant > 0),
    "date"  TEXT    NOT NULL
);

CREATE TABLE IF NOT EXISTS remise_reservation (
    id             INTEGER PRIMARY KEY,
    id_reservation INTEGER NOT NULL REFERENCES reservation(id) ON DELETE CASCADE,
    id_remise      INTEGER NOT NULL REFERENCES remise(id),
    "date"         TEXT    NOT NULL
);

CREATE TABLE IF NOT EXISTS status_reservation (
    id             INTEGER PRIMARY KEY,
    id_reservation INTEGER NOT NULL REFERENCES reservation(id) ON DELETE CASCADE,
    id_statut      INTEGER NOT NULL REFERENCES statut(id),
    "date"         TEXT    NOT NULL
);

ALTER TABLE reservation ADD COLUMN id_prix INTEGER REFERENCES tarif(id);

INSERT OR IGNORE INTO tarif (id, montant, "date")
SELECT b.id, b.prix_base, '2026-01-01'
FROM bungalow b;

INSERT OR IGNORE INTO remise (id, libelle, pourcentage, dateDebut, dateFin) VALUES
 (1, 'Longue durée 7 nuits', 10, '2026-01-01', '9999-12-31'),
 (2, 'Longue durée 14 nuits', 15, '2026-01-01', '9999-12-31'),
 (3, 'Fidélité 5 %', 5, '2026-01-01', '9999-12-31'),
 (4, 'Fidélité 8 %', 8, '2026-01-01', '9999-12-31');

INSERT OR IGNORE INTO statut (id, libelle) VALUES
  (1, 'CONFIRMEE'),
  (2, 'ANNULEE');

INSERT OR IGNORE INTO saison (id, libelle, coefficient, dateDebut, dateFin) VALUES
  (1, 'BASSE', 100, '01-06', '04-30'),
  (2, 'MOYENNE', 120, '05-01', '07-14'),
  (3, 'HAUTE', 150, '07-15', '09-15'),
  (4, 'MOYENNE', 120, '09-16', '11-30'),
  (5, 'BASSE', 100, '12-01', '12-14'),
  (6, 'HAUTE', 150, '12-15', '12-31'),
  (7, 'HAUTE', 150, '01-01', '01-05');

INSERT OR IGNORE INTO taxe (id, montant, "date") VALUES
  (1, 1800, '2025-01-01'),
  (2, 2000, '2026-01-01');


UPDATE reservation
SET id_prix = (
    SELECT t.id
    FROM tarif t
    JOIN bungalow b ON b.prix_base = t.montant
    WHERE b.id = reservation.id_bungalow
    LIMIT 1
)
WHERE id_prix IS NULL;

INSERT INTO status_reservation (id_reservation, id_statut, "date")
SELECT r.id, s.id, r.cree_le
FROM reservation r
JOIN statut s ON s.libelle = 'CONFIRMEE'
WHERE NOT EXISTS (
    SELECT 1 FROM status_reservation sr
    WHERE sr.id_reservation = r.id AND sr.id_statut = s.id AND sr."date" = r.cree_le
);

INSERT INTO status_reservation (id_reservation, id_statut, "date")
SELECT r.id, s.id, r.annulee_le
FROM reservation r
JOIN statut s ON s.libelle = 'ANNULEE'
WHERE r.statut = 'ANNULEE'
  AND r.annulee_le IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM status_reservation sr
    WHERE sr.id_reservation = r.id AND sr.id_statut = s.id AND sr."date" = r.annulee_le
);

CREATE INDEX IF NOT EXISTS idx_reservation_id_prix ON reservation(id_prix);
CREATE INDEX IF NOT EXISTS idx_remise_reservation_reservation ON remise_reservation(id_reservation);
CREATE INDEX IF NOT EXISTS idx_status_reservation_reservation ON status_reservation(id_reservation);
CREATE INDEX IF NOT EXISTS idx_taxe_date ON taxe("date", id);

COMMIT;

PRAGMA foreign_keys = ON;
PRAGMA user_version = 2;
