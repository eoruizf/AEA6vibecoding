# PawCare — arquitectura y evaluación técnica

Este documento describe el código revisado en el repositorio. La revisión es estática salvo por las verificaciones indicadas al final: no se ejecutaron migraciones ni Seeders y no se modificó la base de datos de desarrollo.

## Arquitectura

Aplicación Laravel MVC servida por rutas web. Las vistas Blade reciben datos de controladores; Eloquent administra las entidades y relaciones; las policies y el middleware de autenticación/administración controlan las operaciones. Vite compila los recursos frontend. El mapa se renderiza con Leaflet y consume teselas de OpenStreetMap.

```mermaid
flowchart LR
    Browser[Navegador] --> Routes[Rutas web]
    Routes --> Middleware[auth / admin]
    Middleware --> Controllers[Controladores]
    Controllers --> Policies[Policies y Gate]
    Controllers --> Models[Modelos Eloquent]
    Models --> Database[(SQLite local u otro motor configurado)]
    Controllers --> Views[Blade]
    Views --> Browser
    Views --> Vite[CSS y JavaScript compilados por Vite]
    Vite --> Browser
    Browser --> OSM[Teselas de OpenStreetMap]
```

### Capas y responsabilidades

- `routes/web.php`: rutas públicas, autenticadas y del área administrativa.
- `app/Http/Controllers`: validación de formularios, consultas, persistencia y respuestas.
- `app/Models` y `app/Models/Concerns`: entidades, relaciones Eloquent, interacciones y ratings.
- `app/Policies`: autorización de acciones sobre perros, eventos, solicitudes, comentarios y valoraciones.
- `resources/views`: páginas Blade y componentes compartidos.
- `resources/js/app.js`: navegación adaptable, marcadores Leaflet, filtros y popups creados con `textContent`.
- `database/migrations`, `database/seeders`, `database/factories`: esquema, datos de demostración y datos de pruebas.

## Entidades y relaciones

```mermaid
erDiagram
    USER ||--o{ DOG : owns
    USER ||--o{ ADOPTION_DOG : publishes
    USER ||--o{ EVENT : organizes
    USER ||--o{ ADOPTION_REQUEST : submits
    ADOPTION_DOG ||--o{ ADOPTION_REQUEST : receives
    USER ||--o{ RATING : writes
    USER ||--o{ RATING : receives_polymorphically
    PARK ||--o{ RATING : receives_polymorphically
    VETERINARY_CENTER ||--o{ RATING : receives_polymorphically
    EVENT ||--o{ RATING : receives_polymorphically
    USER ||--o{ LIKE : creates
    USER ||--o{ FAVORITE : creates
    USER ||--o{ COMMENT : writes
    DOG ||--o{ LIKE : receives_polymorphically
    ADOPTION_DOG ||--o{ COMMENT : receives_polymorphically
    EVENT ||--o{ FAVORITE : receives_polymorphically
```

La relación entre `Rating` y el elemento valorado es polimórfica (`rateable_type`, `rateable_id`); un mapa de morphs explícito evita almacenar nombres de clases PHP. `rater_id` tiene clave foránea a `users`; la relación polimórfica no puede tener una FK convencional al conjunto de tablas destino. Una restricción única impide más de una valoración por autor y elemento. Likes y favoritos también tienen restricciones únicas por usuario y destino. Comentarios, likes y favoritos se admiten en perros, anuncios de adopción, eventos, parques y centros veterinarios; ratings se admiten solo en usuarios, parques, centros veterinarios y eventos.

| Entidad | Relaciones y observaciones |
|---|---|
| `User` | Rol `user` o `admin`; tiene perros, anuncios, eventos organizados, solicitudes enviadas, ratings y acciones comunitarias. |
| `Dog` | Pertenece a un usuario; las fotos se guardan en el disco público. |
| `AdoptionDog` | Anuncio publicado por un usuario; estados disponibles, reservado y adoptado; recibe solicitudes. |
| `AdoptionRequest` | Une al solicitante con un anuncio; incluye mensaje, estado y marcas de confirmación de ambas partes. |
| `Park`, `VeterinaryCenter` | Directorios administrados por Admin; ubicación opcional, datos de contacto y ratings comunitarios. |
| `Event` | Pertenece a un organizador; tiene fechas de inicio/fin, ubicación y estado publicado/cancelado. `max_attendees` es informativo, no reserva plazas. |
| `Rating` | Autor, destino polimórfico, puntuación, comentario opcional y tipo de verificación calculado por el servidor. |
| `Comment`, `Like`, `Favorite` | Interacciones polimórficas con su autor; el esquema evita likes/favoritos duplicados. |

## Autenticación y permisos

- El registro asigna el rol `user` en el servidor; el rol no se toma del formulario.
- El inicio de sesión usa la sesión Laravel y la regenera al autenticar; el cierre de sesión invalida la sesión y renueva el token CSRF.
- Las operaciones autenticadas usan el middleware `auth`; las rutas `/admin/*` usan además middleware `admin`.
- Las policies autorizan la propiedad de perros, anuncios y eventos, la gestión de solicitudes y las acciones sobre comentarios y ratings.
- Las lecturas de directorios, eventos, anuncios de adopción, perfiles públicos y mapa son públicas.
- Los formularios Blade utilizan CSRF y la salida Blade habitual `{{ }}` escapa HTML. El JSON del mapa se emite con flags `JSON_HEX_*` antes de incluirse en un elemento `<script type="application/json">`.
- No se encontraron rutas ni configuración de limitación explícita de intentos de inicio de sesión, verificación de correo o restablecimiento de contraseña. Son mejoras recomendadas antes de exposición pública, no funcionalidades que esta revisión haya añadido.

## Flujo de adopción

```mermaid
stateDiagram-v2
    [*] --> Pending: solicitante envía solicitud
    Pending --> Rejected: propietario rechaza
    Pending --> Accepted: propietario acepta
    Accepted --> Accepted: primera confirmación
    Accepted --> Completed: ambas partes confirman
    Completed --> [*]
```

1. Un usuario autenticado solicita un anuncio disponible; no puede solicitar su propio anuncio ni duplicar solicitud.
2. Solo el propietario acepta o rechaza. Al aceptar, el anuncio pasa a `reserved` y las otras solicitudes pendientes del mismo perro se rechazan.
3. La adopción no finaliza con una única confirmación. Se guardan `owner_confirmed_at` y `applicant_confirmed_at`; al existir ambas, la solicitud pasa a `completed`, se rellena `completed_at` y el anuncio pasa a `adopted`.
4. Solo una adopción con estado completado y las dos confirmaciones permite valoraciones entre las dos partes.

La confirmación se procesa dentro de una transacción con bloqueo de las filas relevantes. Esto protege el cambio de estado frente a confirmaciones concurrentes.

## Ratings

- Puntuación de 1 a 5 y comentario opcional.
- Un rating por usuario y destino; volver a enviar la valoración actualiza la existente. El autor puede editarla o eliminarla.
- Tipo asignado en el servidor; no se confía en un campo de formulario:
  - Park, Veterinary Center y Event: `community`.
  - User: `completed_adoption`.
- Usuario: únicamente una de las dos partes de una adopción completada puede valorar a la otra. Se prohíbe la autoevaluación.
- Evento: debe estar publicado, haber terminado (`ends_at`, o `starts_at` si no tiene fin) y no ser del organizador que lo valora. No hay inscripciones, check-in ni verificación de asistencia; el rótulo es `Community Review`.
- Las fichas calculan media y cantidad; muestran hasta diez reviews recientes.

## Likes, comentarios y favoritos

Las rutas POST exigen autenticación. Likes y favoritos alternan entre crear y retirar; la base de datos refuerza la unicidad. Los comentarios tienen límite de 1.000 caracteres y se pueden borrar mediante autorización. Se muestran escapados por Blade.

Los listados principales usan paginación y `withInteractions` calcula contadores/estado del usuario en la consulta. En cambio, la vista de comentarios carga todos los comentarios del elemento y la página de favoritos carga todos los favoritos; revisar paginación si estos conjuntos crecen.

## Mapa e imágenes

- `/mapa` recoge todos los parques y centros veterinarios, ordenados por nombre, y envía coordenadas, texto y URLs a Leaflet.
- Las coordenadas se validan en los formularios y el JavaScript descarta coordenadas fuera de rango.
- Los popups de Leaflet construyen nodos DOM y asignan contenido con `textContent`; los datos JSON también se codifican con `JSON_HEX_*`.
- Las teselas se solicitan a `tile.openstreetmap.org`. La presentación del mapa depende de Internet y debe mantener la atribución de OpenStreetMap.
- Las imágenes subidas se validan como imágenes JPG/JPEG/PNG/WebP con límites de tamaño y se guardan en el disco `public`. Es necesario publicar `public/storage` con `php artisan storage:link`. En el checkout auditado ese enlace no existe todavía.
- Los Seeders no cargan imágenes: los campos de fotos/imagen quedan nulos. Esto evita enlaces rotos o dependencias remotas, pero las tarjetas de demostración no muestran fotografías propias.
- Riesgo pendiente: varias actualizaciones borran la imagen anterior antes de almacenar la nueva; los discos no están configurados para lanzar errores de escritura. Si el almacenamiento falla, puede perderse la imagen anterior o persistirse un resultado incompleto. Debe endurecerse antes de depender de uploads en producción.

## Rutas principales

El comando `php artisan route:list` completó correctamente y mostró 70 rutas en este entorno (incluye rutas de framework y herramientas locales).

| Grupo | Rutas representativas | Acceso |
|---|---|---|
| Inicio/autenticación | `/`, `GET/POST /login`, `GET/POST /register`, `POST /logout` | Público/guest; logout autenticado |
| Perros del usuario | `/dogs` y CRUD | Autenticado; política de propiedad (Admin puede consultar todos) |
| Adopción | `/adoption-dogs`, `/adoption-dogs/{id}`, `/adoption-requests/sent`, `/received`, `/{id}/accept`, `/{id}/reject`, `/{id}/confirm-completion` | Lectura pública; acciones autenticadas y autorizadas |
| Eventos | `/events` y fichas; CRUD de propietario | Lectura pública; cambios autenticados/autorizados |
| Directorios | `/parks`, `/veterinary-centers` y fichas | Lectura pública; CRUD bajo `/admin` |
| Comunidad | `/interact/{type}/{id}/like`, `/favorite`, `/comments`; `/ratings/{type}/{id}` | Autenticado |
| Perfil y favoritos | `/profile`, `/favorites`, `/users/{id}` | Edición autenticada; perfil público |
| Mapa | `/mapa` | Público |
| Administración | `/admin/users`, `/admin/parks`, `/admin/veterinary-centers` | Admin |

Consulta la lista completa con `php artisan route:list`; no se mantiene una copia manual exhaustiva de las 70 entradas.

## Seeders de demostración

El orden configurado en `DatabaseSeeder` es: usuarios → perros → parques → centros veterinarios → eventos → anuncios de adopción → solicitudes → interacciones → ratings. Las referencias usadas por Seeders posteriores dependen de filas creadas antes. Los registros de muestra incluyen eventos pasados/futuros y cancelados, anuncios disponibles/reservados/adoptados, solicitudes pendientes/rechazadas/completadas, reviews comunitarias y ratings de adopción completada.

La inspección estática no demuestra que una base vacía migre y se siembre correctamente. Por la restricción de no ejecutar migraciones ni Seeders en la base de desarrollo, ese flujo queda pendiente de una verificación controlada en una base desechable.

## Riesgos y deuda técnica priorizados

| Hallazgo | Evaluación |
|---|---|
| El filtro de eventos pasados usaba `starts_at`, aunque las reglas de ratings usan el fin del evento. | Corregido; los eventos en curso permanecen en la lista de próximos hasta terminar. Hay prueba de regresión. |
| JSON del mapa podía contener `</script>` sin escape contextual. | Corregido con `JSON_HEX_*`; prueba de regresión incluida. |
| `AdoptionDog` expone `requests()` y `adoptionRequests()` para la misma relación; el código usa `adoptionRequests()`. | Duplicación menor; eliminar el alias requiere confirmar compatibilidad externa. |
| Listado del mapa, comentarios por ficha y favoritos no están paginados. | Riesgo de escala; adecuado solo para volúmenes pequeños/de demostración. |
| Reemplazo de imágenes puede borrar la anterior antes de confirmar la escritura nueva. | Riesgo real de disponibilidad de archivos; corrección pendiente. |
| No hay throttle explícito de login ni verificación/restablecimiento de correo. | Endurecer antes de publicar; no se modificó autenticación en esta auditoría. |
| Existe una segunda migración de creación de `adoption_requests` sin cambios de esquema. | Redundancia histórica; se conserva para no alterar el historial de migraciones. |
| Los Seeders no incluyen fotos locales de muestra. | Sin enlaces rotos, pero resta impacto visual; preparar activos con licencia si se requieren fotos. |
| Falta `public/storage` en el checkout auditado. | Ejecutar `php artisan storage:link` en el entorno de demostración; no se creó durante la auditoría. |

## Estrategia de pruebas

Las pruebas PHPUnit de funcionalidad cubren autenticación de rutas, solicitudes y confirmación bilateral de adopción, autorización, interacciones, ratings, eventos y mapa. La suite no equivale a una prueba completa de navegador ni a una prueba de despliegue. Los resultados ejecutados para esta entrega se registran en el informe final de la auditoría y en la conversación; no se atribuyen a migraciones o Seeders, que no se ejecutaron.

## Despliegue

No se ha elegido ni validado un proveedor concreto. Para producción:

1. Usar `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` HTTPS, una clave `APP_KEY` nueva y secretos configurados en el gestor del proveedor.
2. Usar una base de datos administrada con copias de seguridad; revisar y ejecutar `php artisan migrate --force` como paso de release tras validar el destino.
3. No ejecutar Seeders demo en producción.
4. Instalar dependencias PHP sin dev (`composer install --no-dev --optimize-autoloader`) y compilar assets (`npm ci`, `npm run build`) en CI/build.
5. Configurar sesiones, caché y colas según la infraestructura; asegurar permisos de escritura para `storage/` y `bootstrap/cache/`.
6. Configurar el disco de archivos persistente, el acceso público/symlink y HTTPS; probar carga, reemplazo y eliminación de imágenes.
7. Supervisar logs y evitar exponer trazas, `.env`, credenciales demo o el endpoint de desarrollo de Boost.

La lista es una guía genérica, no evidencia de un despliegue realizado.

## Auditoría de dependencias

- `composer audit` detectó inicialmente cinco avisos: `CVE-2026-133743` en `symfony/http-kernel`, `CVE-2026-133751` y `CVE-2026-133755` en `symfony/mailer`, y `CVE-2026-133746` y `CVE-2026-133754` en `symfony/routing`.
- Se actualizaron los paquetes afectados en `composer.lock`: `http-kernel` 8.1.11 → 8.1.13, `mailer` 8.1.10 → 8.1.12 y `routing` 8.1.11 → 8.1.12. Composer actualizó dependencias transitivas compatibles; no cambió `composer.json`.
- La nueva ejecución de `composer audit` no encontró avisos CVE. Su código de salida sigue siendo 1 porque Composer también reporta los paquetes abandonados `dragon-code/contracts` y `dragon-code/support`, dependencias transitivas de `laravel-lang/lang` de desarrollo. No se encontró una sustitución directa para el primero y se recomienda `illuminate/support` para el segundo; no se cambiaron dependencias de idioma en esta entrega.
- `npm audit --audit-level=moderate` encontró cero vulnerabilidades; el chequeo adicional de npm de GitHub Security Advisories tampoco encontró CVE conocidos en las dependencias directas enviadas. El resultado JSON está en [`cve-report-npm.json`](./cve-report-npm.json).
- El build sigue completando correctamente. Vite muestra una advertencia no bloqueante: falta el paquete opcional `fontaine` para optimizar fallbacks de fuentes.
