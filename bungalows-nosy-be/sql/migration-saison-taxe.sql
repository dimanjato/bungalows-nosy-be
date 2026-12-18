PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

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

CREATE INDEX IF NOT EXISTS idx_taxe_date ON taxe("date", id);

COMMIT;

PRAGMA foreign_keys = ON;
PRAGMA user_version = 2;
