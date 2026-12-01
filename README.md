# PawCare

PawCare es una aplicación web para el cuidado de perros y la adopción responsable. Reúne perfiles de perros, anuncios de adopción, solicitudes con confirmación mutua, eventos, parques, centros veterinarios, valoraciones e interacciones comunitarias.

## Funcionalidades

- Registro, inicio/cierre de sesión y edición del perfil.
- Gestión de los perros de una cuenta y consulta de perros publicados para adopción.
- Solicitudes de adopción entre usuarios, aceptación por el propietario y finalización únicamente tras la confirmación de ambas partes.
- Gestión de eventos por su organizador y consulta pública de eventos.
- Directorio de parques y centros veterinarios, con filtros, valoraciones y mapa interactivo.
- Valoraciones de 1 a 5 estrellas: comunitarias para parques, centros veterinarios y eventos pasados no cancelados; vinculadas a una adopción completada para valorar a otro usuario.
- Comentarios, “Me gusta” y favoritos en perros, anuncios de adopción, eventos, parques y centros veterinarios.
- Administración de cuentas, parques y centros veterinarios.

## Tecnologías

| Área | Tecnología |
|---|---|
| Backend | PHP 8.3+ y Laravel 13 |
| Vistas | Blade |
| Base de datos local | SQLite por defecto; configuración Laravel compatible con otros motores soportados |
| Frontend | JavaScript, Vite 8 y Tailwind CSS 4 |
| Mapa | Leaflet 1.9 y teselas de OpenStreetMap |
| Pruebas | PHPUnit 12 |

Versiones observadas en el entorno de auditoría: PHP 8.5.11, Laravel 13.43.0, Node 24.21.0, npm 11.19.0, Tailwind 4.3.5, Vite 8.3.8 y Leaflet 1.9.4. Las restricciones reproducibles están en `composer.json`/`composer.lock` y `package.json`/`package-lock.json`.

## Requisitos

- PHP 8.3 o posterior y las extensiones requeridas por Laravel.
- Composer.
- Node.js y npm.
- SQLite para la configuración local predeterminada, o un motor configurado en `.env`.

## Instalación local

Los siguientes pasos son para una instalación local nueva. Comprueba `DB_CONNECTION` y `DB_DATABASE` antes de migrar: `migrate --seed` escribe en la base de datos configurada.

En PowerShell:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite | Out-Null }
composer install
php artisan key:generate
npm ci
php artisan migrate --seed
php artisan storage:link
npm run build
```

Configura `.env` antes de ejecutar migraciones. El ejemplo usa SQLite, sesiones y caché en base de datos, idioma español y el disco público para las imágenes. No reemplaces un `.env` existente ni apuntes estos pasos a una base de datos que contenga información que quieras conservar.

`composer.json` define un script `composer setup` que ejecuta migraciones con `--force`; no lo ejecutes sin comprobar previamente la conexión y la base de datos de destino.

## Ejecutar la aplicación

Abre dos terminales desde la raíz del proyecto:

```powershell
php artisan serve
```

```powershell
npm run dev
```

La aplicación estará disponible normalmente en `http://127.0.0.1:8000`. Para revisar la ruta pública y el mapa, el navegador necesita conexión a Internet para cargar las teselas de OpenStreetMap.

## Capturas de pantalla y despliegue

Las capturas recomendadas para la presentación incluyen la página principal, el registro y el inicio de sesión, el panel de usuario, la gestión de perros, las adopciones, los eventos, los parques, los centros veterinarios y el panel de administración.

La aplicación todavía no tiene una URL de despliegue publicada.

## Autores

- Oscar
- Yassine

## Cuentas demo

Las cuentas se crean mediante los Seeders. Son credenciales públicas de demostración, no credenciales de producción:

| Perfil | Correo | Contraseña |
|---|---|---|
| Admin | `admin@pawcare.demo` | `PawCareAdmin123!` |
| Usuario | `user@pawcare.demo` | `PawCareUser123!` |
| Usuarios secundarios de demostración | `laia.martinez@example.com` y otras cuentas del `UserSeeder` | `PawCareDemo123!` |

No uses las cuentas ni contraseñas demo en una instalación pública. No hay imágenes remotas en los Seeders; los registros usan valores de imagen nulos para evitar URLs rotas y depender de servicios externos.

## Base de datos y Seeders

`DatabaseSeeder` ejecuta, en orden, `UserSeeder`, `DogSeeder`, `ParkSeeder`, `VeterinaryCenterSeeder`, `EventSeeder`, `AdoptionDogSeeder`, `AdoptionRequestSeeder`, `InteractionSeeder` y `RatingSeeder`. Los datos relacionados requieren que los usuarios y entidades base existan primero. Los Seeders usan claves de búsqueda estables y `updateOrCreate` para permitir repetir la carga de demostración.

No ejecutes `migrate:fresh`, `migrate:refresh`, `db:wipe` ni otros comandos destructivos sobre una base de datos con datos que deban conservarse. Para los pasos de instalación de esta guía, utiliza una base nueva o una copia desechable.

## Pruebas y verificaciones

```powershell
php artisan test
vendor/bin/pint --test
npm run build
php artisan route:list
git diff --check
```

Las pruebas usan SQLite en memoria mediante la configuración de PHPUnit; no necesitan inicializar ni limpiar la base de desarrollo.

## Estructura principal

- `app/Models`, `app/Policies`: entidades, relaciones y autorización.
- `app/Http/Controllers`: endpoints web y reglas de aplicación.
- `routes/web.php`: rutas públicas, autenticadas y de administración.
- `database/migrations`, `database/seeders`, `database/factories`: esquema y datos de prueba/demostración.
- `resources/views`: páginas y componentes Blade.
- `resources/js`, `resources/css`: mapa y estilos compilados con Vite.
- `tests/Feature`: pruebas de flujos HTTP y autorización.
- `docs/`: guía técnica, guion de presentación, checklist y registro verificable de prompts.

## Documentación

- [Arquitectura, datos, permisos y límites conocidos](docs/arquitectura-tecnica.md)
- [Guion de presentación y capturas recomendadas](docs/guion-presentacion.md)
- [Checklist de entrega académica](docs/checklist-entrega.md)
- [Registro verificable de prompts IA](docs/registre-ia.md)

Los documentos `docs/01-proposta.md` y `docs/02-requisits.md` se conservan como borradores de planificación inicial y no como especificaciones del estado actual.
