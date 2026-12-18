PRAGMA foreign_keys = OFF;

BEGIN TRANSACTION;

CREATE TABLE IF NOT EXISTS acompte (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    taux        INTEGER NOT NULL CHECK (taux > 0 AND taux <= 100),
    arrondi     INTEGER NOT NULL CHECK (arrondi > 0),
    delai_jours INTEGER NOT NULL CHECK (delai_jours >= 0),
    "date"      TEXT    NOT NULL
);

INSERT OR IGNORE INTO acompte (taux, arrondi, delai_jours, "date") VALUES
 (30, 1000, 7, '2026-01-01');

CREATE INDEX IF NOT EXISTS idx_acompte_date ON acompte("date", id);

COMMIT;

PRAGMA foreign_keys = ON;
PRAGMA user_version = 3;
