# PawCare — guion de presentación

Guion pensado para una base local ya migrada y sembrada. No ejecutar comandos de migración o Seeders durante la presentación si la base contiene información que se quiera conservar.

## Preparación antes de presentar

1. Confirmar que `.env` apunta a la base de demostración correcta, `APP_ENV=local` y `APP_DEBUG=true`.
2. Comprobar que la aplicación responde en `http://127.0.0.1:8000` y que `npm run build` finalizó correctamente.
3. Si se mostrarán imágenes cargadas, comprobar `public/storage`; si falta, ejecutar `php artisan storage:link` en este entorno.
4. Probar el acceso a la red para las teselas de OpenStreetMap.
5. Iniciar sesión con las cuentas demo de [README](../README.md#cuentas-demo). No usar esas credenciales en producción.
6. Abrir previamente pestañas o ventanas privadas para cambiar entre propietario y solicitante durante el flujo de adopción.

## Recorrido recomendado

| Orden | Acción | Resultado esperado | Ruta/página | Dependencia o fallo que comprobar |
|---|---|---|---|---|
| 1. Visitante | Abrir la portada y explicar el objetivo. | Presentación pública y navegación principal sin iniciar sesión. | `/` | Compilación Vite; estilos cargados. |
| 2. Visitante | Abrir anuncios y fichas de adopción. | Listado paginado, datos del perro, estado y contacto disponible. | `/adoption-dogs`, `/adoption-dogs/{id}` | Debe haber anuncios `available`; las imágenes de demo son nulas y pueden mostrar placeholders. |
| 3. Visitante | Explorar parques y centros veterinarios; probar búsqueda/filtros y abrir una ficha. | Directorios paginados con ubicación, contacto y resúmenes de ratings. | `/parks`, `/veterinary-centers` | Comprueba que existen registros y que los datos no tienen campos requeridos vacíos. |
| 4. Visitante | Abrir el mapa, alternar “Todos”, “Parques” y “Centros veterinarios”. | Marcadores, popups y enlaces a fichas; ubicaciones incompletas se indican aparte. | `/mapa` | Requiere Internet para OpenStreetMap. Si faltan fotos, comprobar que no haya errores 404 del almacenamiento. |
| 5. Visitante | Consultar eventos próximos y pasados, y abrir uno. | Fechas, organizador, precio, localización y valoraciones cuando existan. | `/events?when=upcoming`, `/events?when=past` | El evento pasado demo se calcula relativo al día de siembra; un evento cancelado no acepta reviews. |
| 6. Usuario | Iniciar sesión como `user@pawcare.demo` y visitar el panel. | Dashboard y navegación autenticada; favoritos y solicitudes accesibles. | `/login`, `/dashboard` | Usar la contraseña demo indicada en README; no repetir contraseñas en una instancia pública. |
| 7. Usuario | Consultar, crear o editar un perro propio. | El perro queda asociado a la cuenta actual; las operaciones sobre registros ajenos se deniegan. | `/dogs`, `/dogs/create`, `/dogs/{id}` | Verificar validación de foto, tamaño y formato si se sube una. |
| 8. Adopción | Crear un anuncio disponible con la cuenta User demo. Cerrar sesión e iniciar como `laia.martinez@example.com`; solicitar ese nuevo anuncio. | La solicitud queda pendiente y aparece al solicitante y al propietario en sus listados privados. | `/adoption-dogs/create`, ficha del anuncio, `/adoption-requests/sent`, `/adoption-requests/received` | Crear un anuncio nuevo evita colisiones con solicitudes ya presentes en el dataset. |
| 9. Adopción | Volver a User demo, aceptar la solicitud y confirmar la entrega una vez. | El anuncio pasa a reservado; una confirmación no completa la adopción y se informa que falta la otra parte. | Solicitudes recibidas | Solo el propietario acepta; el primer confirmante no debe poder completar unilateralmente. |
| 10. Adopción | Cerrar sesión, entrar como Laia y confirmar la misma entrega. | Se completan solicitud y anuncio; quedan las dos marcas de confirmación. | Solicitudes enviadas/recibidas | Deben confirmarse ambas cuentas; una cuenta no puede confirmar por la otra. |
| 11. Ratings | Abrir la ficha de Toby, la adopción demo ya completada, y mostrar los perfiles/reviews de las dos partes. | Rating de usuario identificado como `completed_adoption`; la pareja de usuarios deriva de la adopción confirmada. | `/adoption-dogs/{id}` y perfiles `/users/{id}` | No se puede valorar a uno mismo ni a un usuario sin una adopción completada. |
| 12. Ratings | Con una cuenta autenticada, valorar el evento demo que ya terminó; editar y borrar la review propia. | Review visible como `Community Review`; no se presenta como asistencia verificada. | Ficha del evento pasado y formularios de rating | No valorar eventos futuros, cancelados o propios. No existe registro ni check-in de asistencia. |
| 13. Ratings | Valorar un parque y un centro veterinario. | La categoría es `community`; se actualizan media y cantidad. | Fichas `/parks/{id}`, `/veterinary-centers/{id}` | Asegurarse de usar usuario autenticado y no interpretar la review veterinaria como cita verificada. |
| 14. Comunidad | Añadir comentario, pulsar “Me gusta” y guardar un elemento en favoritos; retirar una interacción. | Los contadores y estados cambian; el favorito aparece en la lista personal. | Ficha de perro, anuncio, evento, parque o centro; `/favorites` | Requiere sesión; comentario máximo 1.000 caracteres. |
| 15. Admin | Cerrar sesión y entrar como `admin@pawcare.demo`; consultar usuarios y crear/editar un parque o centro veterinario. | Rutas administrativas disponibles solo con rol Admin; la ficha pública refleja los cambios. | `/admin/users`, `/admin/parks`, `/admin/veterinary-centers` | Verificar que se usa el usuario Admin, no solo una cuenta autenticada normal. |

### Cuentas demo

| Perfil | Correo | Contraseña | Uso recomendado |
|---|---|---|---|
| Admin | `admin@pawcare.demo` | `PawCareAdmin123!` | Administración de usuarios, parques y centros veterinarios. |
| User | `user@pawcare.demo` | `PawCareUser123!` | Perfil, perros, anuncio y solicitudes como propietario. |
| Usuario secundario | `laia.martinez@example.com` | `PawCareDemo123!` | Solicitante en una adopción de demostración. |
| Otros usuarios demo | Correos del `UserSeeder` | `PawCareDemo123!` | Reviews y datos comunitarios sembrados. |

Estas credenciales proceden del `UserSeeder` y solo son adecuadas para una instalación de demostración aislada.

## Capturas recomendadas

1. Portada y navegación responsive en escritorio.
2. Portada o navegación en móvil (sin solapamientos ni scroll horizontal).
3. Listado de perros/adopciones con filtros, estados y tarjetas.
4. Ficha de adopción mostrando datos del perro, propietario y solicitud.
5. Solicitud pendiente y controles disponibles para propietario/solicitante.
6. Confirmación unilateral aún pendiente y, después, adopción completada por ambas partes.
7. Ficha de usuario con rating `completed_adoption` y puntuación media.
8. Ficha de evento pasado con `Community Review` (no “verified”).
9. Parques y centros veterinarios mostrando promedio, conteo y reviews.
10. Mapa con filtros y popups de ambas categorías.
11. Interacciones: comentarios, likes y favoritos.
12. Panel Admin de usuarios y formulario/resultado de gestión de un directorio.

Antes de entregar capturas, oculta direcciones personales reales si se introdujeran datos manuales y evita mostrar `.env`, claves de sesión o logs con información sensible.
