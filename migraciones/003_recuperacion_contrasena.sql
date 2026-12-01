-- Issue #13 (RF-03): tokens de un solo uso para recuperar contraseñas.
-- Ejecutar una vez en db_9eleven si la base ya estaba creada.

CREATE TABLE IF NOT EXISTS `recuperaciones_contrasena` (
  `ID_Recuperacion` int(11) NOT NULL AUTO_INCREMENT,
  `ID_Administrador` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expira_en` datetime NOT NULL,
  `usado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`ID_Recuperacion`),
  UNIQUE KEY `uq_recuperacion_token_hash` (`token_hash`),
  KEY `idx_recuperacion_admin` (`ID_Administrador`),
  CONSTRAINT `fk_recuperacion_admin` FOREIGN KEY (`ID_Administrador`)
    REFERENCES `administrador` (`ID_Administrador`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
