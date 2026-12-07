# PsicoData — Sistema de Gestión Psicopedagógica y Seguimiento Clínico (v1.1.0)
**Colegio Paidos Campeche — Departamento de Psicopedagogía (Nivel Primaria)**

[![Laravel 12](https://img.shields.io/badge/Laravel-12.69.3-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php)](https://php.net)
[![MariaDB](https://img.shields.io/badge/MariaDB-10.4%2B-003545?style=flat&logo=mariadb)](https://mariadb.org)
[![Tailwind CSS 4 Local](https://img.shields.io/badge/TailwindCSS-4.3.5%20Local-38B2AC?style=flat&logo=tailwind-css)](https://tailwindcss.com)
[![Offline LAN](https://img.shields.io/badge/Operaci%C3%B3n-100%25%20Offline%20LAN-1E3A8A)](docs/Rodrigo/DEPENDENCIAS.md)
[![Tests Passing](https://img.shields.io/badge/Tests-16%20Passed%20(138%20Assertions)-success)](tests/Feature/ExampleTest.php)

PsicoData es una plataforma web MVC monolítica desarrollada a la medida para centralizar, digitalizar y automatizar la gestión de expedientes psicopedagógicos, el registro táctil de intervenciones en aula y el cómputo mensual de métricas SEP. Opera **100% en intranet local (LAN)** sin depender de internet ni CDNs externos.

---

## 📋 Requisitos del Servidor

* **Sistema Operativo:** Windows 10/11 Pro o Windows Server (con IP fija en LAN, ej. `192.168.1.150`)
* **XAMPP:** Apache 2.4+, PHP 8.2+ y MariaDB 10.4+ (configurados como servicios automáticos de Windows)
* **Gestor PHP:** Composer 2.7+
* **Compilación Frontend:** Node.js 20+ y npm (para generar el paquete local `public/build/`)
* **Control de Versiones:** Git 2.40+

---

## 🚀 Guía de Despliegue en Producción (Apache VirtualHost + XAMPP)

### 1. Clonar el Repositorio e Instalar Dependencias PHP
```bash
git clone https://github.com/RodriArturiy0/Psicodata.git C:\psicodata
cd C:\psicodata
composer install --no-dev --optimize-autoloader
```

### 2. Compilar Activos Locales (Tailwind CSS, FontAwesome y Fuentes — Cero CDNs)
```bash
npm ci
npm run build
```
> Todos los estilos, iconos y fuentes quedan compilados en `public/build/`. Una vez ejecutado este paso, el sistema opera al 100% incluso con el cable de internet desconectado (**RN-05**).

### 3. Configurar el Archivo de Entorno Endurecido (`.env`)
```powershell
copy .env.example .env
php artisan key:generate
```
Verifica en `.env` los parámetros obligatorios de producción:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://192.168.1.150
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=psicodata_db
DB_USERNAME=psicodata_user
DB_PASSWORD=TU_CONTRASENA_SEGURA
```

### 4. Crear la Base de Datos y Usuario MariaDB Dedicado
Ejecuta el script incluido en [`deploy/init_mariadb_produccion.sql`](deploy/init_mariadb_produccion.sql) (reemplazando antes la contraseña) para evitar operar con la cuenta `root`:
```sql
CREATE DATABASE IF NOT EXISTS `psicodata_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'psicodata_user'@'127.0.0.1' IDENTIFIED BY 'Reemplazar_Por_Contrasena_Segura_2026!';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES, TRIGGER, LOCK TABLES, SHOW VIEW
    ON `psicodata_db`.* TO 'psicodata_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

### 5. Ejecutar Migraciones, Seeders y Optimizar Cachés
```bash
php artisan migrate --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 6. Configurar VirtualHost en Apache (XAMPP)
Copia la configuración de [`deploy/httpd-vhosts-psicodata.conf`](deploy/httpd-vhosts-psicodata.conf) al final de `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, asegurando que `DocumentRoot` apunte exclusivamente a `C:/psicodata/public`. Activa la casilla **Svc** de Apache y MySQL en XAMPP Control Panel para arranque automático con Windows.

> **Nota sobre Desarrollo Local:** El comando `php artisan serve` está reservado exclusivamente para pruebas locales en máquina de desarrollo y **no debe utilizarse en producción**.

---

## 🔐 Matriz de Roles y Control RBAC Granular

El enrutador (`routes/web.php`) protege cada módulo mediante middleware granulares registrados en `bootstrap/app.php` (`can.expedientes`, `can.editar.expedientes`, `can.registrar.atenciones`, `can.gestionar.ciclos`, `can.respaldos`):

| Rol | Expedientes (Lectura) | Crear/Editar/Baja | Notas Clínicas y Modo Aula | Transición Ciclo y Respaldos |
| :--- | :---: | :---: | :---: | :---: |
| **`PSICOPEDAGOGIA`** | ✅ Sí | ✅ Sí | ✅ Sí | ✅ Sí |
| **`DIRECCION`** | ✅ Sí *(Solo Lectura)* | ❌ 403 | ❌ 403 | ❌ 403 |
| **`ADMIN`** | ✅ Sí | ✅ Sí | ❌ 403 | ✅ Sí |
| **`DOCENTE`** | ❌ 403 *(RN-01)* | ❌ 403 | ❌ 403 | ❌ 403 |

---

## 🛠️ Respaldos Seguros y Automatización en Windows

* **Respaldo manual seguro (lee credenciales de `.env` vía `MYSQL_PWD` sin exponer contraseñas en CLI):**
  ```bash
  php artisan db:backup
  ```
* **Programar respaldo diario automático (23:00 h definido en `routes/console.php`) en Windows Task Scheduler (PowerShell Administrador):**
  ```powershell
  schtasks /Create /TN "PsicoData_Laravel_Scheduler" /SC MINUTE /MO 1 /TR "C:\xampp\php\php.exe C:\psicodata\artisan schedule:run" /RU SYSTEM /RL HIGHEST /F
  ```
* **Ejecutar Suite de Pruebas Automatizadas (16 pruebas, 138 aserciones):**
  ```bash
  php artisan test
  ```

---

## 📚 Documentación y Archivos de Despliegue

1. **[Documentación Técnica Integral v1.1.0 — Rodrigo (Word)](docs/Rodrigo/Documentacion_Tecnica_PsicoData_v1.1.0.docx)**
2. **[Gestión de Dependencias y Versiones Exactas — Rodrigo](docs/Rodrigo/DEPENDENCIAS.md)**
3. **[Configuración VirtualHost Apache (XAMPP)](deploy/httpd-vhosts-psicodata.conf)**
4. **[Script SQL de Usuario Dedicado MariaDB](deploy/init_mariadb_produccion.sql)**
5. **[Catálogo de Credenciales de Acceso (General)](docs/CREDENCIALES_ACCESO.md)**
