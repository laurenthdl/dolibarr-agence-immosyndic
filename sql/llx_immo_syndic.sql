-- Module immosyndic (700006) - Syndic de copropriete
-- Immeubles en syndic
CREATE TABLE IF NOT EXISTS llx_immo_syndic (
    rowid serial PRIMARY KEY,
    ref varchar(30) NOT NULL UNIQUE,
    label varchar(255),
    entity integer DEFAULT 1,
    adresse text,
    nb_lots integer DEFAULT 0,
    tantieme_total integer DEFAULT 1000,
    fk_user_creat integer,
    fk_user_modif integer,
    tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    date_creation datetime DEFAULT CURRENT_TIMESTAMP
);

-- Lots/appartements de l'immeuble
CREATE TABLE IF NOT EXISTS llx_immo_syndic_lot (
    rowid serial PRIMARY KEY,
    ref varchar(30) NOT NULL UNIQUE,
    label varchar(255),
    entity integer DEFAULT 1,
    fk_syndic integer NOT NULL,
    fk_bail integer,
    tantieme integer DEFAULT 100, -- parts de tantiemes
    surface real,
    fk_user_creat integer,
    fk_user_modif integer,
    tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Charges de copropriete
CREATE TABLE IF NOT EXISTS llx_immo_syndic_charge (
    rowid serial PRIMARY KEY,
    ref varchar(30) NOT NULL UNIQUE,
    label varchar(255),
    entity integer DEFAULT 1,
    fk_syndic integer NOT NULL,
    type_charge varchar(50), -- general, ascenseur, chauffage, etc.
    montant_total real,
    date_debut date,
    date_fin date,
    statut smallint DEFAULT 0,
    fk_user_creat integer,
    fk_user_modif integer,
    tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    date_creation datetime DEFAULT CURRENT_TIMESTAMP
);

-- Paiements charges par lot
CREATE TABLE IF NOT EXISTS llx_immo_syndic_paiement (
    rowid serial PRIMARY KEY,
    fk_charge integer NOT NULL,
    fk_lot integer NOT NULL,
    montant real,
    date_paiement date,
    mode_paiement varchar(50),
    statut smallint DEFAULT 0, -- 0=impaye, 1=paye
    fk_user_creat integer,
    fk_user_modif integer,
    tms timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
