# SAGRILAFT

Aplicación web PHP para el diligenciamiento, almacenamiento y gestión del formulario de conocimiento de contrapartes (SAGRILAFT/PTEE).

## Alcance

El sistema permite:
- Autenticación de contraparte por `usuario + token`.
- Diligenciamiento de formulario por secciones.
- Persistencia en MySQL.
- Carga y gestión de archivos de soporte por FTP.
- Notificaciones por correo.
- Generación de PDF consolidado de respuestas.

## Stack técnico

- PHP (sin framework, estructura por scripts)
- MySQL / MariaDB (PDO)
- HTML + JavaScript + MDB + Bootstrap + DataTables
- TCPDF (PDF)
- PHPMailer (correo)
- FTP nativo de PHP

## Estructura del proyecto

- `index.php`: pantalla de login.
- `lobby.php`: formulario principal multi-sección.
- `BACK/`: lógica backend y persistencia por sección.
- `FRONT/`: recursos de presentación y utilidades frontend.
- `CSS/`, `JS/`, `IMG/`, `RESOURCES/`: assets y librerías.
- `sagrilaft_db.sql`: script de base de datos.
- `generador-token.php`: utilidad para generar token de acceso.

## Flujo funcional

1. Usuario entra por `index.php`.
2. Login en `BACK/procesar_login.php` valida en `SAGCONTRAPT`.
3. Si valida, redirige a `lobby.php`.
4. `lobby.php` precarga datos desde BD y guarda cada sección vía `fetch` a endpoints de `BACK/`.
5. Al completar, puede notificar por correo y dejar trazabilidad documental.

## Endpoints principales (`BACK/`)

Consumidos desde `lobby.php`:
- `informacion_general.php`
- `informacion_servicio.php`
- `informacion_beneficiarios.php`
- `informacion_financiera.php`
- `operaciones_internacionales.php`
- `relacionamiento_pep.php`
- `declaracion_origen_bienes_fondos.php`
- `LAFT_FPADM.php`
- `avisos_privacidad.php`
- `PTEE.php`
- `kill_session.php`

Otros scripts relevantes:
- `con_db.php`: conexión PDO a base de datos.
- `con_ftp.php`: conexión FTP usando parámetros de BD.
- `mailer.php`: envío de notificaciones por SMTP.
- `funciones.php`: utilidades y consultas de autocompletado.

## Requisitos de ejecución

- PHP 7.4+ (recomendado 8.x con compatibilidad validada)
- Extensiones PHP:
  - `pdo`
  - `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `ftp`
- Servidor web (Apache/IIS/Nginx + PHP-FPM)
- Base de datos MySQL/MariaDB accesible
- Servidor SMTP y FTP operativos (según parámetros en BD)

## Puesta en marcha

1. Clonar/copiar el proyecto en el docroot del servidor.
2. Crear base de datos e importar `sagrilaft_db.sql`.
3. Configurar conexión en `BACK/con_db.php`.
4. Verificar registros de parámetros generales en la tabla `SAGPARGEN`.
5. Asegurar permisos de escritura/lectura para rutas de adjuntos y generación de documentos.
6. Ingresar por `index.php`.

## Configuración crítica

La aplicación depende de parámetros de `SAGPARGEN` (consultados por `devolverParametrosGenerales()`), incluyendo:
- URLs de redirección (`SAGINDEX`, `SAGLOBBY`)
- Configuración SMTP (`SAGSMTPHOST`, `SAGSMTPPORT`, etc.)
- Configuración FTP (`SAGFTPSERVER`, `SAGFTPUSR`, `SAGFTPSCRT`, `SAGFTPPORT`)
- Correos de distribución y cumplimiento

Sin estos parámetros, varias funciones (login/redirección, correo, FTP) no operan.

## Base de datos

El script `sagrilaft_db.sql` incluye estructura y datos iniciales. Tablas funcionales esperadas en el flujo:
- `SAGCONTRAPT` (usuarios/contrapartes)
- `SAGFORM` (respuestas del formulario)
- `SAGCONTACT` (contactos)
- `SAGBENEFIN` (beneficiarios finales)
- `SAGOPERINTER` (operaciones internacionales)
- `SAGPARGEN` (parametrización general)

## Seguridad y hardening

Estado actual observado:
- Hay configuración sensible en código (`BACK/con_db.php`).
- Existen utilidades de token en `generador-token.php`.

Recomendaciones:
- Mover credenciales a variables de entorno o archivo fuera del repositorio.
- Restringir acceso público a utilidades administrativas (ej. `generador-token.php`).
- Deshabilitar `display_errors` en producción y centralizar logs.
- Revisar validación/sanitización adicional en entradas `$_POST`.

## Desarrollo y mantenimiento

- No hay gestor de dependencias (Composer) para este proyecto; librerías están versionadas dentro de `RESOURCES/`.
- Cambios backend se realizan por script en `BACK/` según sección funcional.
- Probar integralmente el flujo en `lobby.php` después de cada ajuste, ya que centraliza navegación y envíos.

## Troubleshooting rápido

- Login redirige al inicio:
  - Validar usuario/token en `SAGCONTRAPT` y estado activo.
  - Verificar `SAGINDEX`/`SAGLOBBY` en `SAGPARGEN`.
- No guarda secciones:
  - Revisar conexión en `con_db.php` y estructura de `SAGFORM`.
- No sube adjuntos:
  - Verificar conexión FTP y credenciales en `SAGPARGEN`.
- No envía correo:
  - Validar parámetros SMTP en `SAGPARGEN` y conectividad saliente.

## Notas

Este README describe el estado actual del proyecto en `//192.168.200.165/www/SAGRILAFT` y está orientado a operación y soporte técnico.
