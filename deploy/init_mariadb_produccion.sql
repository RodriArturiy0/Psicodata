-- ==============================================================================
-- Script SQL de Aprovisionamiento Seguro en Producción — Sistema PsicoData (v1.1.0)
-- Motor: MariaDB 10.4+ (XAMPP)
-- Propósito: Crear la base de datos y un usuario dedicado con principio de mínimo
--            privilegio (sin operar la aplicación con la cuenta 'root').
-- ==============================================================================

-- 1. Crear la base de datos institucional con soporte completo UTF-8
CREATE DATABASE IF NOT EXISTS `psicodata_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Crear usuario dedicado restringido al host local (reemplazar la contraseña antes de ejecutar)
CREATE USER IF NOT EXISTS 'psicodata_user'@'127.0.0.1'
    IDENTIFIED BY 'Reemplazar_Por_Contrasena_Segura_2026!';

CREATE USER IF NOT EXISTS 'psicodata_user'@'localhost'
    IDENTIFIED BY 'Reemplazar_Por_Contrasena_Segura_2026!';

-- 3. Otorgar únicamente privilegios necesarios sobre psicodata_db (DML, DDL de migraciones y LOCK TABLES para mysqldump)
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES, TRIGGER, LOCK TABLES, SHOW VIEW
    ON `psicodata_db`.*
    TO 'psicodata_user'@'127.0.0.1';

GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES, TRIGGER, LOCK TABLES, SHOW VIEW
    ON `psicodata_db`.*
    TO 'psicodata_user'@'localhost';

-- 4. Aplicar cambios en tabla de privilegios
FLUSH PRIVILEGES;
