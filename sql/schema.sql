CREATE DATABASE IF NOT EXISTS `GUILLJIM`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `GUILLJIM`;

-- ------------------------------------------------------------
--  User
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `User` (
    `Pk`     INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    `Login`  VARCHAR(50)   NOT NULL UNIQUE,
    `Pswd`   VARCHAR(255)  NOT NULL,
    `Statut` TINYINT(1)    NOT NULL DEFAULT 1,  -- 1 = admin
    `Actif`  TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  Fonctions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `Fonctions` (
    `Pk`     INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    `Descr`  VARCHAR(100)  NOT NULL,
    `Niveau` TINYINT       NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  Tech
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `Tech` (
    `Pk`    INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    `Nom`   VARCHAR(80)   NOT NULL,
    `Pren`  VARCHAR(80)   NOT NULL,
    `Email` VARCHAR(150)  NOT NULL,
    `Actif` TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  Tech_Fonction  (un technicien peut avoir plusieurs fonctions)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `Tech_Fonction` (
    `Fk_Tech`     INT UNSIGNED NOT NULL,
    `Fk_Fonction` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`Fk_Tech`, `Fk_Fonction`),
    CONSTRAINT `fk_tf_tech`
        FOREIGN KEY (`Fk_Tech`)     REFERENCES `Tech`(`Pk`)      ON DELETE CASCADE,
    CONSTRAINT `fk_tf_fonction`
        FOREIGN KEY (`Fk_Fonction`) REFERENCES `Fonctions`(`Pk`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  Projet
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `Projet` (
    `Pk`       INT UNSIGNED   AUTO_INCREMENT PRIMARY KEY,
    `Ident`    VARCHAR(50)    NOT NULL UNIQUE,
    `Descr`    TEXT               NULL,
    `Dstart`   DATE               NULL,
    `DClotEst` DATE               NULL,
    `Budget`   DECIMAL(12,2)      NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  Job  (= Ticket)
--  Statut : 0=Ouvert  1=En cours  2=Clôturé
--  Prior  : 1=Haute   2=Normale   3=Basse
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `Job` (
    `Pk`        INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    `Fk_Projet` INT UNSIGNED      NULL,
    `Parent`    INT UNSIGNED      NULL,
    `Titre`     VARCHAR(150)  NOT NULL,
    `Descr`     TEXT              NULL,
    `Statut`    TINYINT       NOT NULL DEFAULT 0,
    `Prior`     TINYINT       NOT NULL DEFAULT 2,
    `Dstart`    DATE              NULL,
    `Dech`      DATE              NULL,
    `Dclot`     DATE              NULL,
    CONSTRAINT `fk_job_projet`
        FOREIGN KEY (`Fk_Projet`) REFERENCES `Projet`(`Pk`)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT `fk_job_parent`
        FOREIGN KEY (`Parent`)    REFERENCES `Job`(`Pk`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
--  Job_Tech  (un ticket peut avoir plusieurs techniciens)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `Job_Tech` (
    `Fk_Job`  INT UNSIGNED NOT NULL,
    `Fk_Tech` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`Fk_Job`, `Fk_Tech`),
    CONSTRAINT `fk_jt_job`
        FOREIGN KEY (`Fk_Job`)  REFERENCES `Job`(`Pk`)  ON DELETE CASCADE,
    CONSTRAINT `fk_jt_tech`
        FOREIGN KEY (`Fk_Tech`) REFERENCES `Tech`(`Pk`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
