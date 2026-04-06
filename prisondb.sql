-- ============================================================
-- PRISON MANAGEMENT SYSTEM — DATABASE
-- ============================================================
-- Database   : prisondb
-- Version    : 2.0 (Enhanced — Warden Edition)
-- Generated  : 2026-03-23
-- Charset    : utf8mb4
-- Collation  : utf8mb4_unicode_ci
--
-- Tables:
--   Admin, Warden, Warden_phone, Deleted_wardens,
--   Officer, Officer_phone, Section, Prisoner,
--   Crime, Commits, Visitor, Visit
--
-- Views:
--   Dashboard_Stats, Section_Overview,
--   Prisoner_Details, Visit_Schedule, Warden_Overview
--
-- Stored Procedures:
--   sp_transfer_prisoner, sp_release_prisoner,
--   sp_add_ipc_to_prisoner, sp_get_prisoner_full
--
-- Triggers:
--   trg_update_section_population_insert
--   trg_update_section_population_update
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+05:30";
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- ============================================================
-- CREATE & SELECT DATABASE
-- ============================================================
CREATE DATABASE IF NOT EXISTS `prisondb`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `prisondb`;

-- ============================================================
-- DROP EXISTING TABLES (safe order — children first)
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `Visit`;
DROP TABLE IF EXISTS `Visitor`;
DROP TABLE IF EXISTS `Commits`;
DROP TABLE IF EXISTS `Crime`;
DROP TABLE IF EXISTS `Prisoner`;
DROP TABLE IF EXISTS `Section`;
DROP TABLE IF EXISTS `Officer_phone`;
DROP TABLE IF EXISTS `Officer`;
DROP TABLE IF EXISTS `Warden_phone`;
DROP TABLE IF EXISTS `Deleted_wardens`;
DROP TABLE IF EXISTS `Warden`;
DROP TABLE IF EXISTS `Admin`;

DROP VIEW IF EXISTS `Dashboard_Stats`;
DROP VIEW IF EXISTS `Section_Overview`;
DROP VIEW IF EXISTS `Prisoner_Details`;
DROP VIEW IF EXISTS `Visit_Schedule`;
DROP VIEW IF EXISTS `Warden_Overview`;

DROP PROCEDURE IF EXISTS `sp_transfer_prisoner`;
DROP PROCEDURE IF EXISTS `sp_release_prisoner`;
DROP PROCEDURE IF EXISTS `sp_add_ipc_to_prisoner`;
DROP PROCEDURE IF EXISTS `sp_get_prisoner_full`;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- TABLE: Admin
-- ============================================================
CREATE TABLE `Admin` (
    `Admin_id`     INT(11)      NOT NULL AUTO_INCREMENT,
    `Admin_uname`  VARCHAR(100) NOT NULL,
    `Admin_pwd`    TEXT         NOT NULL COMMENT 'Store hashed passwords in production',
    `First_name`   VARCHAR(25)  NOT NULL,
    `Last_name`    VARCHAR(25)  NOT NULL,
    `Email`        VARCHAR(100) DEFAULT NULL,
    `Created_date` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Admin_id`),
    UNIQUE KEY `uq_admin_uname` (`Admin_uname`(100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='System administrators with full access';

-- ============================================================
-- TABLE: Warden  (formerly Jailor)
-- ============================================================
CREATE TABLE `Warden` (
    `Warden_id`    INT(11)      NOT NULL AUTO_INCREMENT,
    `Warden_uname` VARCHAR(100) NOT NULL,
    `Warden_pwd`   TEXT         NOT NULL COMMENT 'Store hashed passwords in production',
    `First_name`   VARCHAR(25)  NOT NULL,
    `Last_name`    VARCHAR(25)  NOT NULL,
    `Email`        VARCHAR(100) DEFAULT NULL,
    `Date_of_birth` DATE        DEFAULT NULL,
    `Hire_date`    DATE         DEFAULT NULL,
    `Status`       ENUM('Active','Inactive','Suspended') NOT NULL DEFAULT 'Active',
    `Created_date` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Warden_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Section wardens responsible for managing prison blocks';

-- ============================================================
-- TABLE: Warden_phone
-- ============================================================
CREATE TABLE `Warden_phone` (
    `Warden_phone` VARCHAR(15)  NOT NULL,
    `Warden_id`    INT(11)      NOT NULL,
    `Phone_type`   ENUM('Primary','Secondary','Emergency') NOT NULL DEFAULT 'Primary',
    PRIMARY KEY (`Warden_phone`, `Warden_id`),
    CONSTRAINT `fk_warden_phone`
        FOREIGN KEY (`Warden_id`) REFERENCES `Warden`(`Warden_id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Phone numbers for each warden';

-- ============================================================
-- TABLE: Deleted_wardens  (formerly Deleted_jailors)
-- ============================================================
CREATE TABLE `Deleted_wardens` (
    `Warden_id`           INT(11)      NOT NULL,
    `Warden_uname`        VARCHAR(100) NOT NULL,
    `Warden_pwd`          LONGTEXT     NOT NULL,
    `First_name`          VARCHAR(25)  NOT NULL,
    `Last_name`           VARCHAR(25)  NOT NULL,
    `Deleted_date`        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `Reason_for_deletion` TEXT         DEFAULT NULL,
    `Deleted_by`          VARCHAR(50)  DEFAULT 'admin',
    PRIMARY KEY (`Warden_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Archive of removed wardens for audit trail';

-- ============================================================
-- TABLE: Officer
-- ============================================================
CREATE TABLE `Officer` (
    `Officer_id`    INT(11)      NOT NULL AUTO_INCREMENT,
    `Officer_uname` VARCHAR(100) NOT NULL,
    `Officer_pwd`   TEXT         NOT NULL COMMENT 'Store hashed passwords in production',
    `First_name`    VARCHAR(25)  NOT NULL,
    `Last_name`     VARCHAR(25)  NOT NULL,
    `Title`         VARCHAR(50)  NOT NULL,
    `Date_of_birth` DATE         NOT NULL,
    `Email`         VARCHAR(100) DEFAULT NULL,
    `Hire_date`     DATE         DEFAULT NULL,
    `Department`    VARCHAR(50)  DEFAULT NULL,
    `Status`        ENUM('Active','Inactive','Suspended') NOT NULL DEFAULT 'Active',
    `Created_date`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Officer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Law enforcement officers with operational access';

-- ============================================================
-- TABLE: Officer_phone
-- ============================================================
CREATE TABLE `Officer_phone` (
    `Officer_phone` VARCHAR(15)  NOT NULL,
    `Officer_id`    INT(11)      NOT NULL,
    `Phone_type`    ENUM('Primary','Secondary','Emergency') NOT NULL DEFAULT 'Primary',
    PRIMARY KEY (`Officer_phone`, `Officer_id`),
    CONSTRAINT `fk_officer_phone`
        FOREIGN KEY (`Officer_id`) REFERENCES `Officer`(`Officer_id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Phone numbers for each officer';

-- ============================================================
-- TABLE: Section
-- ============================================================
CREATE TABLE `Section` (
    `Section_id`         INT(3)       NOT NULL AUTO_INCREMENT,
    `Section_name`       VARCHAR(50)  NOT NULL,
    `Capacity`           INT(3)       NOT NULL DEFAULT 50,
    `Current_population` INT(3)       NOT NULL DEFAULT 0,
    `Security_level`     ENUM('Minimum','Medium','Maximum','Super Maximum') NOT NULL DEFAULT 'Medium',
    `Warden_id`          INT(11)      NOT NULL,
    `Created_date`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Section_id`),
    CONSTRAINT `fk_section_warden`
        FOREIGN KEY (`Warden_id`) REFERENCES `Warden`(`Warden_id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_population`
        CHECK (`Current_population` >= 0 AND `Current_population` <= `Capacity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Prison blocks / wards managed by a warden';

-- ============================================================
-- TABLE: Prisoner
-- ============================================================
CREATE TABLE `Prisoner` (
    `Prisoner_id`       INT(11)      NOT NULL AUTO_INCREMENT,
    `First_name`        VARCHAR(25)  NOT NULL,
    `Last_name`         VARCHAR(25)  NOT NULL,
    `Date_in`           DATE         NOT NULL,
    `Dob`               DATE         NOT NULL,
    `Height`            INT(3)       NOT NULL COMMENT 'cm',
    `Weight`            INT(3)       DEFAULT NULL COMMENT 'kg',
    `Date_out`          DATE         DEFAULT NULL,
    `Address`           LONGTEXT     NOT NULL,
    `Section_id`        INT(3)       NOT NULL,
    `Status_inout`      ENUM('in','out','transferred','released','escaped') NOT NULL DEFAULT 'in',
    `Crime_category`    ENUM('Violent','Non-Violent','Drug-Related','White-Collar','Sexual','Property') NOT NULL DEFAULT 'Non-Violent',
    `Risk_level`        ENUM('Low','Medium','High','Maximum') NOT NULL DEFAULT 'Medium',
    `Medical_conditions` TEXT        DEFAULT NULL,
    `Emergency_contact` VARCHAR(100) DEFAULT NULL,
    `Created_date`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Prisoner_id`),
    CONSTRAINT `fk_prisoner_section`
        FOREIGN KEY (`Section_id`) REFERENCES `Section`(`Section_id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Incarcerated individuals';

-- ============================================================
-- TABLE: Crime  (IPC definitions)
-- ============================================================
CREATE TABLE `Crime` (
    `IPC`         INT(11)   NOT NULL,
    `Description` LONGTEXT  NOT NULL,
    `Category`    ENUM('Violent','Non-Violent','Drug-Related','White-Collar','Sexual','Property','Cyber') NOT NULL DEFAULT 'Non-Violent',
    `Severity`    ENUM('Minor','Major','Serious','Very Serious') NOT NULL DEFAULT 'Major',
    PRIMARY KEY (`IPC`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Indian Penal Code section definitions';

-- ============================================================
-- TABLE: Commits  (Prisoner ↔ Crime junction)
-- ============================================================
CREATE TABLE `Commits` (
    `IPC`                    INT(11)        NOT NULL,
    `Prisoner_id`            INT(11)        NOT NULL,
    `Conviction_date`        DATE           DEFAULT NULL,
    `Sentence_length_months` INT(11)        DEFAULT NULL,
    `Fine_amount`            DECIMAL(12,2)  DEFAULT 0.00,
    PRIMARY KEY (`IPC`, `Prisoner_id`),
    CONSTRAINT `fk_commits_crime`
        FOREIGN KEY (`IPC`) REFERENCES `Crime`(`IPC`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_commits_prisoner`
        FOREIGN KEY (`Prisoner_id`) REFERENCES `Prisoner`(`Prisoner_id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Links prisoners to their convicted IPC sections';

-- ============================================================
-- TABLE: Visitor
-- ============================================================
CREATE TABLE `Visitor` (
    `Aadhaar`                  VARCHAR(12)  NOT NULL,
    `First_name`               VARCHAR(25)  NOT NULL,
    `Last_name`                VARCHAR(25)  NOT NULL,
    `Phone`                    VARCHAR(15)  DEFAULT NULL,
    `Email`                    VARCHAR(100) DEFAULT NULL,
    `Relationship_with_prisoner` VARCHAR(50) DEFAULT NULL,
    `Address`                  TEXT         DEFAULT NULL,
    `Created_date`             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Aadhaar`),
    CONSTRAINT `chk_aadhaar_length` CHECK (CHAR_LENGTH(`Aadhaar`) = 12)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Approved prison visitors identified by Aadhaar';

-- ============================================================
-- TABLE: Visit
-- ============================================================
CREATE TABLE `Visit` (
    `Visit_id`       INT(11)      NOT NULL AUTO_INCREMENT,
    `Visitor_aadhaar` VARCHAR(12) NOT NULL,
    `Date_visit`     DATE         NOT NULL,
    `Time_slot`      VARCHAR(25)  NOT NULL,
    `Prisoner_id`    INT(11)      NOT NULL,
    `Status`         ENUM('Scheduled','Completed','Cancelled','No-Show') NOT NULL DEFAULT 'Scheduled',
    `Notes`          TEXT         DEFAULT NULL,
    `Created_date`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`Visit_id`),
    CONSTRAINT `fk_visit_visitor`
        FOREIGN KEY (`Visitor_aadhaar`) REFERENCES `Visitor`(`Aadhaar`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_visit_prisoner`
        FOREIGN KEY (`Prisoner_id`) REFERENCES `Prisoner`(`Prisoner_id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Scheduled and historical visit records';

-- ============================================================
-- INDEXES
-- ============================================================

-- Visit uniqueness rules
CREATE UNIQUE INDEX `uq_visitor_slot`       ON `Visit` (`Date_visit`, `Time_slot`, `Visitor_aadhaar`);
CREATE UNIQUE INDEX `uq_prisoner_slot`      ON `Visit` (`Date_visit`, `Time_slot`, `Prisoner_id`);
CREATE UNIQUE INDEX `uq_prisoner_day`       ON `Visit` (`Date_visit`, `Prisoner_id`);
CREATE UNIQUE INDEX `uq_visitor_day`        ON `Visit` (`Date_visit`, `Visitor_aadhaar`);

-- Performance indexes
CREATE INDEX `idx_prisoner_status`          ON `Prisoner`  (`Status_inout`);
CREATE INDEX `idx_prisoner_section`         ON `Prisoner`  (`Section_id`);
CREATE INDEX `idx_prisoner_risk`            ON `Prisoner`  (`Risk_level`);
CREATE INDEX `idx_prisoner_crime_cat`       ON `Prisoner`  (`Crime_category`);
CREATE INDEX `idx_crime_category`           ON `Crime`     (`Category`);
CREATE INDEX `idx_crime_severity`           ON `Crime`     (`Severity`);
CREATE INDEX `idx_visit_date`               ON `Visit`     (`Date_visit`);
CREATE INDEX `idx_visit_status`             ON `Visit`     (`Status`);
CREATE INDEX `idx_warden_status`            ON `Warden`    (`Status`);
CREATE INDEX `idx_officer_status`           ON `Officer`   (`Status`);
CREATE INDEX `idx_officer_dept`             ON `Officer`   (`Department`);
CREATE INDEX `idx_section_security`         ON `Section`   (`Security_level`);

-- ============================================================
-- TRIGGERS — auto-update Section.Current_population
-- ============================================================
DELIMITER $$

CREATE TRIGGER `trg_update_pop_after_insert`
AFTER INSERT ON `Prisoner`
FOR EACH ROW
BEGIN
    UPDATE `Section`
    SET `Current_population` = (
        SELECT COUNT(*) FROM `Prisoner`
        WHERE `Section_id` = NEW.Section_id AND `Status_inout` = 'in'
    )
    WHERE `Section_id` = NEW.Section_id;
END$$

CREATE TRIGGER `trg_update_pop_after_update`
AFTER UPDATE ON `Prisoner`
FOR EACH ROW
BEGIN
    -- Update old section
    UPDATE `Section`
    SET `Current_population` = (
        SELECT COUNT(*) FROM `Prisoner`
        WHERE `Section_id` = OLD.Section_id AND `Status_inout` = 'in'
    )
    WHERE `Section_id` = OLD.Section_id;

    -- Update new section if transferred
    IF OLD.Section_id <> NEW.Section_id THEN
        UPDATE `Section`
        SET `Current_population` = (
            SELECT COUNT(*) FROM `Prisoner`
            WHERE `Section_id` = NEW.Section_id AND `Status_inout` = 'in'
        )
        WHERE `Section_id` = NEW.Section_id;
    END IF;
END$$

CREATE TRIGGER `trg_update_pop_after_delete`
AFTER DELETE ON `Prisoner`
FOR EACH ROW
BEGIN
    UPDATE `Section`
    SET `Current_population` = (
        SELECT COUNT(*) FROM `Prisoner`
        WHERE `Section_id` = OLD.Section_id AND `Status_inout` = 'in'
    )
    WHERE `Section_id` = OLD.Section_id;
END$$

DELIMITER ;

-- ============================================================
-- STORED PROCEDURES
-- ============================================================
DELIMITER $$

-- Transfer prisoner to a new section
CREATE PROCEDURE `sp_transfer_prisoner` (
    IN  p_prisoner_id  INT,
    IN  p_new_section  INT,
    OUT p_result       VARCHAR(100)
)
BEGIN
    DECLARE v_exists INT DEFAULT 0;
    DECLARE v_capacity INT DEFAULT 0;
    DECLARE v_population INT DEFAULT 0;

    SELECT COUNT(*) INTO v_exists FROM `Prisoner` WHERE `Prisoner_id` = p_prisoner_id;
    IF v_exists = 0 THEN
        SET p_result = 'ERROR: Prisoner not found';
    ELSE
        SELECT `Capacity`, `Current_population`
        INTO v_capacity, v_population
        FROM `Section` WHERE `Section_id` = p_new_section;

        IF v_population >= v_capacity THEN
            SET p_result = 'ERROR: Target section is at full capacity';
        ELSE
            UPDATE `Prisoner`
            SET `Section_id` = p_new_section, `Status_inout` = 'transferred'
            WHERE `Prisoner_id` = p_prisoner_id;
            SET p_result = CONCAT('SUCCESS: Prisoner ', p_prisoner_id, ' transferred to Section ', p_new_section);
        END IF;
    END IF;
END$$

-- Release a prisoner
CREATE PROCEDURE `sp_release_prisoner` (
    IN  p_prisoner_id  INT,
    IN  p_release_date DATE,
    OUT p_result       VARCHAR(100)
)
BEGIN
    DECLARE v_exists INT DEFAULT 0;
    SELECT COUNT(*) INTO v_exists FROM `Prisoner` WHERE `Prisoner_id` = p_prisoner_id AND `Status_inout` = 'in';
    IF v_exists = 0 THEN
        SET p_result = 'ERROR: Active prisoner not found';
    ELSE
        UPDATE `Prisoner`
        SET `Status_inout` = 'released', `Date_out` = p_release_date
        WHERE `Prisoner_id` = p_prisoner_id;
        SET p_result = CONCAT('SUCCESS: Prisoner ', p_prisoner_id, ' released on ', p_release_date);
    END IF;
END$$

-- Add a new IPC charge to an existing prisoner
CREATE PROCEDURE `sp_add_ipc_to_prisoner` (
    IN  p_prisoner_id   INT,
    IN  p_ipc           INT,
    IN  p_conv_date     DATE,
    IN  p_sentence_mo   INT,
    IN  p_fine          DECIMAL(12,2),
    OUT p_result        VARCHAR(100)
)
BEGIN
    DECLARE v_dup INT DEFAULT 0;
    SELECT COUNT(*) INTO v_dup FROM `Commits`
    WHERE `IPC` = p_ipc AND `Prisoner_id` = p_prisoner_id;

    IF v_dup > 0 THEN
        SET p_result = 'ERROR: IPC already assigned to this prisoner';
    ELSE
        INSERT INTO `Commits` (`IPC`, `Prisoner_id`, `Conviction_date`, `Sentence_length_months`, `Fine_amount`)
        VALUES (p_ipc, p_prisoner_id, p_conv_date, p_sentence_mo, p_fine);
        SET p_result = CONCAT('SUCCESS: IPC §', p_ipc, ' added to Prisoner ', p_prisoner_id);
    END IF;
END$$

-- Get full prisoner profile
CREATE PROCEDURE `sp_get_prisoner_full` (
    IN p_prisoner_id INT
)
BEGIN
    -- Basic info
    SELECT p.*, s.Section_name, s.Security_level,
           CONCAT(w.First_name, ' ', w.Last_name) AS Warden_Name,
           DATEDIFF(p.Date_out, CURDATE())         AS Days_Remaining
    FROM `Prisoner` p
    JOIN `Section`  s ON p.Section_id  = s.Section_id
    JOIN `Warden`   w ON s.Warden_id   = w.Warden_id
    WHERE p.Prisoner_id = p_prisoner_id;

    -- Crimes
    SELECT c.IPC, c.Description, c.Category, c.Severity,
           cm.Conviction_date, cm.Sentence_length_months, cm.Fine_amount
    FROM `Commits` cm
    JOIN `Crime`   c ON cm.IPC = c.IPC
    WHERE cm.Prisoner_id = p_prisoner_id;

    -- Visit history
    SELECT v.Visit_id, v.Date_visit, v.Time_slot, v.Status,
           CONCAT(vis.First_name, ' ', vis.Last_name) AS Visitor_Name,
           vis.Phone, vis.Relationship_with_prisoner
    FROM `Visit`   v
    JOIN `Visitor` vis ON v.Visitor_aadhaar = vis.Aadhaar
    WHERE v.Prisoner_id = p_prisoner_id
    ORDER BY v.Date_visit DESC;
END$$

DELIMITER ;

-- ============================================================
-- VIEWS
-- ============================================================

-- Dashboard summary statistics
CREATE OR REPLACE VIEW `Dashboard_Stats` AS
SELECT
    (SELECT COUNT(*)   FROM `Prisoner` WHERE `Status_inout` = 'in')                              AS Total_Prisoners,
    (SELECT COUNT(*)   FROM `Warden`   WHERE `Status` = 'Active')                                AS Active_Wardens,
    (SELECT COUNT(*)   FROM `Officer`  WHERE `Status` = 'Active')                                AS Active_Officers,
    (SELECT COUNT(*)   FROM `Section`)                                                            AS Total_Sections,
    (SELECT SUM(`Capacity`) FROM `Section`)                                                       AS Total_Capacity,
    (SELECT COUNT(*)   FROM `Visit`    WHERE `Date_visit` = CURDATE())                            AS Today_Visits,
    (SELECT COUNT(*)   FROM `Prisoner` WHERE `Status_inout` = 'in' AND `Crime_category` = 'Violent') AS Violent_Criminals,
    (SELECT COUNT(*)   FROM `Prisoner` WHERE `Status_inout` = 'in' AND `Risk_level` = 'High')    AS High_Risk_Prisoners,
    (SELECT COUNT(*)   FROM `Prisoner` WHERE `Status_inout` = 'in' AND `Risk_level` = 'Maximum') AS Maximum_Risk_Prisoners,
    (SELECT COUNT(*)   FROM `Prisoner` WHERE `Date_out` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND `Status_inout` = 'in') AS Releases_Next_30_Days;

-- Section overview with warden and occupancy
CREATE OR REPLACE VIEW `Section_Overview` AS
SELECT
    s.`Section_id`,
    s.`Section_name`,
    s.`Capacity`,
    s.`Current_population`,
    s.`Security_level`,
    CONCAT(w.`First_name`, ' ', w.`Last_name`)            AS Warden_Name,
    wp.`Warden_phone`                                      AS Warden_Phone,
    w.`Email`                                              AS Warden_Email,
    ROUND((s.`Current_population` / s.`Capacity`) * 100, 1) AS Occupancy_Pct,
    (s.`Capacity` - s.`Current_population`)                AS Available_Beds
FROM `Section` s
JOIN `Warden`       w  ON s.`Warden_id` = w.`Warden_id`
JOIN `Warden_phone` wp ON w.`Warden_id` = wp.`Warden_id`
WHERE wp.`Phone_type` = 'Primary';

-- Full prisoner detail view
CREATE OR REPLACE VIEW `Prisoner_Details` AS
SELECT
    p.`Prisoner_id`,
    CONCAT(p.`First_name`, ' ', p.`Last_name`)            AS Full_Name,
    p.`Dob`,
    p.`Date_in`,
    p.`Date_out`,
    p.`Status_inout`,
    p.`Crime_category`,
    p.`Risk_level`,
    p.`Medical_conditions`,
    s.`Section_name`,
    s.`Security_level`,
    CONCAT(w.`First_name`, ' ', w.`Last_name`)            AS Warden_Name,
    GROUP_CONCAT(c.`Description` ORDER BY c.`IPC` SEPARATOR ' | ') AS Crimes,
    GROUP_CONCAT(cm.`IPC` ORDER BY cm.`IPC` SEPARATOR ', ')        AS IPC_Codes,
    DATEDIFF(p.`Date_out`, CURDATE())                              AS Days_Remaining
FROM `Prisoner` p
JOIN `Section`  s  ON p.`Section_id`  = s.`Section_id`
JOIN `Warden`   w  ON s.`Warden_id`   = w.`Warden_id`
LEFT JOIN `Commits` cm ON p.`Prisoner_id` = cm.`Prisoner_id`
LEFT JOIN `Crime`   c  ON cm.`IPC`        = c.`IPC`
WHERE p.`Status_inout` = 'in'
GROUP BY p.`Prisoner_id`;

-- Full visit schedule with names
CREATE OR REPLACE VIEW `Visit_Schedule` AS
SELECT
    v.`Visit_id`,
    v.`Date_visit`,
    v.`Time_slot`,
    v.`Status`,
    v.`Notes`,
    CONCAT(vis.`First_name`, ' ', vis.`Last_name`)       AS Visitor_Name,
    vis.`Aadhaar`                                         AS Visitor_Aadhaar,
    vis.`Phone`                                           AS Visitor_Phone,
    vis.`Relationship_with_prisoner`,
    CONCAT(p.`First_name`, ' ', p.`Last_name`)           AS Prisoner_Name,
    p.`Prisoner_id`,
    s.`Section_name`
FROM `Visit`    v
JOIN `Visitor`  vis ON v.`Visitor_aadhaar` = vis.`Aadhaar`
JOIN `Prisoner` p   ON v.`Prisoner_id`     = p.`Prisoner_id`
JOIN `Section`  s   ON p.`Section_id`      = s.`Section_id`
ORDER BY v.`Date_visit`, v.`Time_slot`;

-- Warden with assigned section summary
CREATE OR REPLACE VIEW `Warden_Overview` AS
SELECT
    w.`Warden_id`,
    CONCAT(w.`First_name`, ' ', w.`Last_name`)           AS Warden_Name,
    w.`Email`,
    wp.`Warden_phone`                                     AS Phone,
    w.`Hire_date`,
    w.`Status`,
    s.`Section_id`,
    s.`Section_name`,
    s.`Security_level`,
    s.`Capacity`,
    s.`Current_population`
FROM `Warden`       w
JOIN `Warden_phone` wp ON w.`Warden_id`  = wp.`Warden_id`
JOIN `Section`      s  ON s.`Warden_id`  = w.`Warden_id`
WHERE wp.`Phone_type` = 'Primary';

-- ============================================================
-- SEED DATA — Admin
-- ============================================================
INSERT INTO `Admin` (`Admin_id`, `Admin_uname`, `Admin_pwd`, `First_name`, `Last_name`, `Email`)
VALUES
(1, 'admin', 'password', 'Tuhin', 'Chakrabarty', 'admin@prison.gov.in');

-- ============================================================
-- SEED DATA — Officers
-- ============================================================
INSERT INTO `Officer` (`Officer_id`, `Officer_uname`, `Officer_pwd`, `First_name`, `Last_name`, `Title`, `Date_of_birth`, `Email`, `Hire_date`, `Department`, `Status`)
VALUES
(1, 'officer1', 'officer1', 'Shaun',   'Brown',    'Senior Inspector',  '1960-01-12', 'shaun.brown@prison.gov.in',    '2010-03-15', 'Security',       'Active'),
(2, 'officer2', 'officer2', 'Michael', 'Johnson',  'Inspector',         '1975-06-22', 'michael.johnson@prison.gov.in','2015-08-10', 'Investigation',  'Active'),
(3, 'officer3', 'officer3', 'David',   'Williams', 'Deputy Inspector',  '1982-11-08', 'david.williams@prison.gov.in', '2018-01-20', 'Administration', 'Active'),
(4, 'officer4', 'officer4', 'Robert',  'Davis',    'Inspector',         '1978-04-30', 'robert.davis@prison.gov.in',   '2012-09-05', 'Security',       'Active'),
(5, 'officer5', 'officer5', 'James',   'Miller',   'Senior Officer',    '1985-12-14', 'james.miller@prison.gov.in',   '2019-06-12', 'Medical',        'Active');

INSERT INTO `Officer_phone` (`Officer_phone`, `Officer_id`, `Phone_type`)
VALUES
('9988776655', 1, 'Primary'),
('9876543210', 2, 'Primary'),
('8765432109', 3, 'Primary'),
('7654321098', 4, 'Primary'),
('6543210987', 5, 'Primary');

-- ============================================================
-- SEED DATA — Wardens  (formerly Jailors)
-- ============================================================
INSERT INTO `Warden` (`Warden_id`, `Warden_uname`, `Warden_pwd`, `First_name`, `Last_name`, `Email`, `Date_of_birth`, `Hire_date`, `Status`)
VALUES
(1, 'warden1', 'warden1', 'Steve',  'Quay',  'steve.quay@prison.gov.in',  '1970-03-15', '2012-01-10', 'Active'),
(2, 'warden2', 'warden2', 'Marcus', 'Quay',  'marcus.quay@prison.gov.in', '1972-07-22', '2013-05-20', 'Active'),
(3, 'warden3', 'warden3', 'Jim',    'Smith', 'jim.smith@prison.gov.in',   '1968-11-08', '2010-08-15', 'Active'),
(4, 'warden4', 'warden4', 'Cory',   'Roy',   'cory.roy@prison.gov.in',    '1975-04-30', '2015-03-12', 'Active'),
(5, 'warden5', 'warden5', 'Rob',    'Cole',  'rob.cole@prison.gov.in',    '1980-12-14', '2018-09-25', 'Active');

INSERT INTO `Warden_phone` (`Warden_phone`, `Warden_id`, `Phone_type`)
VALUES
('8876171369', 1, 'Primary'),
('6559892327', 2, 'Primary'),
('3893906914', 3, 'Primary'),
('7473154442', 4, 'Primary'),
('8251538586', 5, 'Primary');

-- ============================================================
-- SEED DATA — Sections
-- ============================================================
INSERT INTO `Section` (`Section_id`, `Section_name`, `Capacity`, `Current_population`, `Security_level`, `Warden_id`)
VALUES
(111, 'A - General Population',  60, 4, 'Medium',        1),
(222, 'B - High Security',       40, 3, 'Maximum',        2),
(333, 'C - Minimum Security',    80, 2, 'Minimum',        3),
(444, 'D - Medical Ward',        30, 1, 'Medium',         4),
(555, 'E - Solitary Confinement',20, 1, 'Super Maximum',  5);

-- ============================================================
-- SEED DATA — IPC Crime Definitions
-- ============================================================
INSERT INTO `Crime` (`IPC`, `Description`, `Category`, `Severity`)
VALUES
(1,   'Title and extent of operation of the Code.',                                                              'Non-Violent', 'Minor'),
(3,   'Punishment of offences committed beyond but which by law may be tried within India.',                     'Non-Violent', 'Major'),
(191, 'Giving false evidence.',                                                                                  'White-Collar','Major'),
(300, 'Murder. When culpable homicide is not murder.',                                                           'Violent',     'Very Serious'),
(302, 'Murder.',                                                                                                 'Violent',     'Very Serious'),
(304, 'Culpable homicide not amounting to murder.',                                                              'Violent',     'Serious'),
(307, 'Attempt to murder.',                                                                                      'Violent',     'Serious'),
(308, 'Attempt to commit culpable homicide.',                                                                    'Violent',     'Serious'),
(323, 'Voluntarily causing hurt.',                                                                               'Violent',     'Major'),
(324, 'Voluntarily causing hurt by dangerous weapons or means.',                                                 'Violent',     'Major'),
(354, 'Assault or criminal force to woman with intent to outrage her modesty.',                                  'Sexual',      'Serious'),
(363, 'Kidnapping.',                                                                                             'Violent',     'Serious'),
(366, 'Kidnapping, abducting or inducing woman to compel her marriage.',                                         'Violent',     'Serious'),
(376, 'Rape.',                                                                                                   'Sexual',      'Very Serious'),
(378, 'Theft.',                                                                                                  'Property',    'Major'),
(379, 'Theft in dwelling house.',                                                                                'Property',    'Major'),
(380, 'Theft in a building, tent or vessel.',                                                                    'Property',    'Major'),
(392, 'Robbery.',                                                                                                'Violent',     'Serious'),
(395, 'Dacoity.',                                                                                                'Violent',     'Serious'),
(415, 'Cheating.',                                                                                               'White-Collar','Major'),
(420, 'Cheating and dishonestly inducing delivery of property.',                                                 'White-Collar','Major'),
(426, 'Mischief.',                                                                                               'Property',    'Minor'),
(435, 'Mischief by fire or explosive substance.',                                                                'Property',    'Serious'),
(447, 'Criminal trespass.',                                                                                      'Property',    'Minor'),
(448, 'House-trespass.',                                                                                         'Property',    'Major'),
(454, 'Lurking house-trespass or house-breaking.',                                                               'Property',    'Major'),
(457, 'Lurking house-trespass or house-breaking by night.',                                                      'Property',    'Serious'),
(465, 'Forgery.',                                                                                                'White-Collar','Major'),
(467, 'Forgery of valuable security, will, etc.',                                                                'White-Collar','Serious'),
(468, 'Forgery for purpose of cheating.',                                                                        'White-Collar','Major'),
(471, 'Using as genuine a forged document.',                                                                     'White-Collar','Major'),
(489, 'Using as genuine, forged or counterfeit currency-notes or bank-notes.',                                   'White-Collar','Serious'),
(499, 'Defamation.',                                                                                             'Non-Violent', 'Minor'),
(500, 'Punishment for defamation.',                                                                              'Non-Violent', 'Minor'),
(503, 'Criminal intimidation.',                                                                                  'Non-Violent', 'Major'),
(506, 'Punishment for criminal intimidation.',                                                                   'Non-Violent', 'Major'),
(511, 'Punishment for attempting to commit offences punishable with imprisonment for life or other imprisonment.','Non-Violent', 'Major');

-- ============================================================
-- SEED DATA — Prisoners
-- ============================================================
INSERT INTO `Prisoner`
    (`Prisoner_id`,`First_name`,`Last_name`,`Date_in`,`Dob`,`Height`,`Weight`,`Date_out`,`Address`,`Section_id`,`Status_inout`,`Crime_category`,`Risk_level`,`Medical_conditions`,`Emergency_contact`)
VALUES
(1,  'Rajesh',  'Agarwal', '2021-05-10','1993-09-20',175,70,'2024-07-20','123 Main Street, Andheri West, Mumbai, Maharashtra',         111,'in','White-Collar','Medium', 'Diabetes Type 2','Priya Agarwal - 9876543210'),
(2,  'Amit',    'Gupta',   '2021-02-10','2000-05-25',180,75,'2025-09-21','456 Park Avenue, Connaught Place, Delhi',                    222,'in','Violent',     'High',   'Hypertension',   'Sunita Gupta - 8765432109'),
(3,  'Vikram',  'Pandey',  '2021-05-07','1995-05-27',168,65,'2027-03-18','789 Lake Road, Bandra East, Mumbai, Maharashtra',            333,'in','Drug-Related','Medium', 'None',            'Rekha Pandey - 7654321098'),
(4,  'Suresh',  'Kumar',   '2022-01-15','1988-12-03',172,68,'2026-06-15','321 Gandhi Street, Koramangala, Bangalore, Karnataka',       111,'in','Property',    'Low',    'Asthma',          'Lakshmi Kumar - 6543210987'),
(5,  'Ramesh',  'Singh',   '2022-03-20','1990-07-14',178,72,'2025-12-20','654 Nehru Road, Salt Lake, Kolkata, West Bengal',            222,'in','Violent',     'High',   'None',            'Geeta Singh - 5432109876'),
(6,  'Dinesh',  'Patel',   '2022-06-10','1985-11-28',170,66,'2024-11-10','987 Tagore Lane, Banjara Hills, Hyderabad, Telangana',       333,'in','Non-Violent', 'Low',    'None',            'Meera Patel - 4321098765'),
(7,  'Arun',    'Sharma',  '2022-08-05','1992-04-16',175,70,'2026-02-05','147 Vivekananda Street, Anna Nagar, Chennai, Tamil Nadu',    444,'in','White-Collar','Medium', 'Heart Condition', 'Anita Sharma - 3210987654'),
(8,  'Mohan',   'Verma',   '2022-09-12','1987-08-22',173,69,'2025-05-12','258 Subhash Marg, Civil Lines, Lucknow, Uttar Pradesh',      555,'in','Violent',     'Maximum','None',            'Kavita Verma - 2109876543'),
(9,  'Prakash', 'Yadav',   '2022-11-30','1994-01-09',176,71,'2026-08-30','369 Ambedkar Road, MG Road, Pune, Maharashtra',              111,'in','Property',    'Medium', 'None',            'Sita Yadav - 1098765432'),
(10, 'Sanjay',  'Joshi',   '2023-01-25','1989-06-18',174,67,'2025-10-25','741 Indira Colony, Sector 15, Chandigarh',                   222,'in','Drug-Related','High',   'Hepatitis C',     'Rekha Joshi - 0987654321');

-- ============================================================
-- SEED DATA — Commits (Prisoner ↔ IPC)
-- ============================================================
INSERT INTO `Commits` (`IPC`, `Prisoner_id`, `Conviction_date`, `Sentence_length_months`, `Fine_amount`)
VALUES
(420, 1,  '2021-05-10', 36,  50000.00),
(300, 2,  '2021-02-10', 60, 100000.00),
(191, 2,  '2021-02-10', 24,  25000.00),
(378, 3,  '2021-05-07', 48,  75000.00),
(415, 4,  '2022-01-15', 18,  30000.00),
(302, 5,  '2022-03-20', 72, 150000.00),
(499, 6,  '2022-06-10', 12,  10000.00),
(465, 7,  '2022-08-05', 30,  45000.00),
(376, 8,  '2022-09-12', 84, 200000.00),
(392, 9,  '2022-11-30', 42,  80000.00),
(420, 10, '2023-01-25', 36,  60000.00);

-- ============================================================
-- SEED DATA — Visitors
-- ============================================================
INSERT INTO `Visitor` (`Aadhaar`, `First_name`, `Last_name`, `Phone`, `Email`, `Relationship_with_prisoner`, `Address`)
VALUES
('123456789123','Priya',   'Agarwal','9876543210','priya.agarwal@email.com',  'Wife',     '123 Main Street, Andheri West, Mumbai, Maharashtra'),
('234567890234','Sunita',  'Gupta',  '8765432109','sunita.gupta@email.com',   'Mother',   '456 Park Avenue, Connaught Place, Delhi'),
('345678901345','Rekha',   'Pandey', '7654321098','rekha.pandey@email.com',   'Sister',   '789 Lake Road, Bandra East, Mumbai, Maharashtra'),
('456789012456','Lakshmi', 'Kumar',  '6543210987','lakshmi.kumar@email.com',  'Wife',     '321 Gandhi Street, Koramangala, Bangalore, Karnataka'),
('567890123567','Geeta',   'Singh',  '5432109876','geeta.singh@email.com',    'Mother',   '654 Nehru Road, Salt Lake, Kolkata, West Bengal'),
('678901234678','Meera',   'Patel',  '4321098765','meera.patel@email.com',    'Wife',     '987 Tagore Lane, Banjara Hills, Hyderabad, Telangana'),
('789012345789','Anita',   'Sharma', '3210987654','anita.sharma@email.com',   'Daughter', '147 Vivekananda Street, Anna Nagar, Chennai, Tamil Nadu'),
('890123456890','Kavita',  'Verma',  '2109876543','kavita.verma@email.com',   'Wife',     '258 Subhash Marg, Civil Lines, Lucknow, Uttar Pradesh'),
('901234567901','Sita',    'Yadav',  '1098765432','sita.yadav@email.com',     'Mother',   '369 Ambedkar Road, MG Road, Pune, Maharashtra'),
('012345678012','Rekha',   'Joshi',  '0987654321','rekha.joshi@email.com',    'Sister',   '741 Indira Colony, Sector 15, Chandigarh');

-- ============================================================
-- SEED DATA — Visits
-- ============================================================
INSERT INTO `Visit` (`Visitor_aadhaar`, `Date_visit`, `Time_slot`, `Prisoner_id`, `Status`, `Notes`)
VALUES
('123456789123','2024-01-15','10:00-11:00',1,'Completed','Regular family visit'),
('234567890234','2024-01-16','14:00-15:00',2,'Completed','Mother visited'),
('345678901345','2024-01-17','11:00-12:00',3,'Completed','Sister visit'),
('456789012456','2024-01-18','15:00-16:00',4,'Completed','Wife visit'),
('567890123567','2024-01-19','09:00-10:00',5,'Completed','Mother visit'),
('123456789123','2024-02-01','10:00-11:00',1,'Scheduled','Monthly visit'),
('234567890234','2024-02-02','14:00-15:00',2,'Scheduled','Monthly visit'),
('345678901345','2024-02-03','11:00-12:00',3,'Scheduled','Monthly visit'),
('456789012456','2024-02-04','15:00-16:00',4,'Scheduled','Monthly visit'),
('567890123567','2024-02-05','09:00-10:00',5,'Scheduled','Monthly visit');

-- ============================================================
-- SEED DATA — Deleted Wardens archive
-- ============================================================
INSERT INTO `Deleted_wardens` (`Warden_id`, `Warden_uname`, `Warden_pwd`, `First_name`, `Last_name`, `Reason_for_deletion`, `Deleted_by`)
VALUES
(6, 'warden6', 'warden6', 'John', 'Doe', 'Retirement after 20 years of service', 'admin');

-- ============================================================
-- Recalculate Section populations from actual Prisoner data
-- ============================================================
UPDATE `Section` SET `Current_population` = (
    SELECT COUNT(*) FROM `Prisoner`
    WHERE `Section_id` = `Section`.`Section_id`
    AND   `Status_inout` = 'in'
);

COMMIT;

-- ============================================================
-- QUICK VERIFICATION QUERIES (uncomment to test after import)
-- ============================================================
-- SELECT * FROM Dashboard_Stats;
-- SELECT * FROM Section_Overview;
-- SELECT * FROM Prisoner_Details;
-- SELECT * FROM Visit_Schedule;
-- SELECT * FROM Warden_Overview;
-- CALL sp_get_prisoner_full(1);
-- CALL sp_transfer_prisoner(1, 222, @result); SELECT @result;
-- CALL sp_release_prisoner(6, CURDATE(), @result); SELECT @result;

-- ============================================================
-- END OF prisondb.sql
-- ============================================================
