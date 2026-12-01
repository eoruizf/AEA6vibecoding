# PawCare — checklist de entrega académica

Estados basados en el código inspeccionado y en las comprobaciones ejecutadas para esta entrega. “Implementado” no implica que se haya hecho una prueba manual de navegador o un despliegue. No se ejecutaron migraciones ni Seeders.

| Área | Comprobación | Estado | Evidencia / pendiente |
|---|---|---|---|
| Funcional | Perros, anuncios de adopción, eventos, parques, veterinarios, perfiles e interacciones están implementados. | Implementado pero no totalmente verificado | Rutas y código revisados; cobertura funcional automatizada no recorre todas las pantallas con navegador. |
| Funcional | La adopción solo se completa con confirmación del propietario y solicitante. | Completado y verificado | `AdoptionRequestTest` comprueba primera y segunda confirmación; suite completa aprobada. |
| Funcional | Ratings comunitarios y ratings de usuarios tras adopción completada. | Implementado pero no totalmente verificado | Reglas/policies y tests revisados; falta ensayo manual de presentación con datos seeded. |
| Funcional | Eventos no implementan registro ni verificación de asistencia. | No aplicable | Decisión explícita del alcance; reviews de eventos son `community`. |
| Base de datos | Migraciones, claves foráneas, restricciones únicas y morph map revisados estáticamente. | Implementado pero no totalmente verificado | No se ejecutó ninguna migración según la restricción de esta auditoría. |
| Base de datos | `migrate:fresh --seed` funciona desde una base completamente vacía. | Pendiente | Solo se puede confirmar en una base desechable; no se ejecutó migrate ni Seeders. |
| Base de datos | No se modificó ni reinició la base de desarrollo. | Completado y verificado | No se ejecutaron comandos de migración/Seeders; PHPUnit usa SQLite en memoria; el archivo SQLite no está versionado. |
| Seeders | Orden, dependencias, cuentas demo y registros de rating/adopción revisados. | Implementado pero no totalmente verificado | Inspección estática de `DatabaseSeeder` y Seeders; la ejecución queda pendiente. |
| Seeders | Fotos locales de demostración disponibles. | Pendiente | Los Seeders fijan las imágenes a `null`; usar activos con licencia si se requieren capturas con fotos. |
| Autenticación | Roles, sesión, CSRF, permisos de Admin y políticas revisados. | Implementado pero no totalmente verificado | Sin prueba completa de navegador o revisión de todos los roles en producción. |
| Seguridad | `.env` ignorado y no versionado; escaneo de patrones comunes de claves/tokens. | Completado y verificado | `git check-ignore` confirma `.env`; `git ls-files` no lo encuentra; no se hallaron patrones privados comunes en archivos versionados. No equivale a una certificación exhaustiva. |
| Seguridad | CVE conocidos de Composer corregidos. | Completado y verificado | `composer audit` final: ningún aviso CVE. Composer todavía reporta dos paquetes abandonados de desarrollo. |
| Seguridad | Dependencias npm sin CVE conocidos. | Completado y verificado | `npm audit`: 0 vulnerabilidades; escaneo adicional npm: sin CVE conocidos. |
| Seguridad | Limitación de intentos de login. | Pendiente | No se encontró un throttle explícito en las rutas de autenticación. |
| Seguridad | Almacenamiento y sustitución de imágenes ante fallos de escritura. | Pendiente | Algunas actualizaciones borran la imagen anterior antes de confirmar la nueva escritura; verificar/fortalecer antes de producción. |
| Frontend | Compilación de assets. | Completado y verificado | `npm.cmd run build` finalizó correctamente; advertencia no bloqueante por el paquete opcional `fontaine`. |
| Frontend | Diseño responsive. | Implementado pero no totalmente verificado | El rediseño está en el código; esta auditoría no repitió una matriz de dispositivos/navegadores completa. |
| Mapa | Leaflet, filtros y salida segura de datos del mapa. | Completado y verificado | Prueba de mapa pasa y cubre escape de contenido peligroso antes de insertar JSON en `<script>`. |
| Mapa | Tiles de OpenStreetMap disponibles durante presentación. | Pendiente de entorno | Requiere Internet; comprobar atribución y conectividad en el lugar de exposición. |
| Archivos | Symlink `public/storage` creado y probado. | Pendiente | No existe en el checkout auditado; ejecutar `php artisan storage:link` en el entorno de demo y probar imágenes. |
| QA | Suite PHPUnit completa. | Completado y verificado | 35 tests, 112 assertions, 0 fallos. |
| QA | Estilo PHP. | Completado y verificado | `vendor/bin/pint --test` correcto. |
| QA | Rutas y formato del diff. | Completado y verificado | `php artisan route:list` mostró 70 rutas; `git diff --check` terminó con código 0. |
| Documentación | README, arquitectura, runbook, capturas y checklist. | Completado y verificado | Documentos enlazados desde README y contrastados con rutas/código. |
| IA | Registro con mínimo 15 prompts reales. | Pendiente | Solo 4 prompts completos verificables; 11 plantillas vacías preparadas, no contabilizadas. Se necesita el historial real que falta. |
| Demo | Cuentas Admin/User y guion de adopción bilateral. | Implementado pero no totalmente verificado | Credenciales contrastadas con `UserSeeder`; el login y el flujo no se reprodujeron con Seeders porque está prohibido ejecutarlos aquí. |
| Despliegue | Configuración de producción aplicada, HTTPS y permisos del servidor verificados. | Pendiente | Hay instrucciones genéricas, no existe proveedor/entorno desplegado verificado. |
| Despliegue | `APP_DEBUG=false`, clave y secretos gestionados fuera del repositorio. | Pendiente | Documentado como requisito de producción; no se ha configurado un entorno productivo. |
| Mantenimiento | Paquetes Composer abandonados sustituidos. | Pendiente | `dragon-code/contracts` y `dragon-code/support` llegan transitivamente desde `laravel-lang/lang` de desarrollo; revisar una actualización compatible del paquete padre. |
