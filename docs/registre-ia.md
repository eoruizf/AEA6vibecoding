# Registro verificable de prompts de IA

## Alcance y método

Este registro conserva las fichas históricas con fecha y los mensajes completos que pueden verificarse en el historial consultado. No se inventan fechas, resultados, commits ni mensajes ausentes.

**Fichas históricas con fecha verificable: 4.** **Prompts completos verificables en el historial consultado: 4 de 15.** Las fichas históricas resumen prompts anteriores y no sustituyen mensajes completos. Las plantillas vacías del final no cuentan como prompts utilizados.

Hay una referencia a un adjunto (`Pasted text #1`) cuyo contenido no está disponible en el historial inspeccionable. No se transcribe ni se cuenta como entrada.

---

## Fichas históricas con fecha conocida

### 9/11/26 — Yassine

| Campo | Información |
|---|---|
| Herramienta | Claude |
| Objetivo | Redactar una propuesta de manera más profesional |
| Prompt registrado | `dgd` |
| Resultado registrado | Correcto, bien redactado y tiene sentido |
| Commit / PR | `5b640ea4f50db92c1c0c6aeb635107c279cf39fe` |

### 16/11/26 — Oscar

| Campo | Información |
|---|---|
| Herramienta | ChatGPT |
| Objetivo | Comenzar con la parte de frontend |
| Prompt registrado | Vull començar el frontend de PawCare. Primera tasca: layout. Editor: phpstorm. Guia'm pas a pas i dona'm el codi complet dels fitxers que necessiti. |
| Resultado registrado | M'ha compartit les vistes blade de manera correcta i explicant-m'hi una mica de teoria |
| Commit / PR | `fecb6f1fa9cb36d98da93c55e54aad6b0149f947` |

### 23/11/26 — Oscar

| Campo | Información |
|---|---|
| Herramienta | ChatGPT |
| Objetivo | Afegir de manera correcta la part Backend del meu company amb el que tenia de frontend |
| Prompt registrado | El company ha acavat la seva part de backend, i tenim això al main ara. Com ho podem fer per ajuntar el que ha fet amb el que hem fet nosaltres i encara queda per fer? |
| Resultado registrado | Evidentnment, he hagut de fer més prompts apart d'aquest per acabar-ho de arreglar, però al final vaig poder arribar a un resultat que complia amb l'objectiu bàsic. Després falta acavar-ho de fer i millorar |
| Commit / PR | `8f97fc097c4f25b9330aaab827e7d83c83a97f32` |

### 30/11/26 — Oscar

| Campo | Información |
|---|---|
| Herramienta | ChatGPT |
| Objetivo | Començar amb la documentació |
| Prompt registrado | Hi ha alguna part de la documentació on ens podries ajudar ara? De moment tenim la proposta, requisits , i el changelog |
| Resultado registrado | Un Readme amb totes les parts (que acavarem més tard) i un disseny ben redactat |
| Commit / PR | `0626c05ab2c0eb3ece85fa24c198e65974a2a95b` |

## Prompts completos disponibles sin fecha verificable

## 01 — Preparación y evaluación de Seeders

**Fuente:** mensaje completo del usuario en el historial.
**Fecha:** no disponible.
**Estado verificable:** el historial de trabajo indica que se modificaron Seeders y `DatabaseSeeder`; no se ejecutaron `migrate:fresh` ni Seeders.

**Prompt literal:**

> Quiero preparar la base de datos de PawCare para reconstruirla desde cero mediante `php artisan migrate:fresh --seed`.
>
> Revisa todos los Seeders y la configuración de DatabaseSeeder, y realiza una evaluación completa de su calidad.
>
> **Objetivos:**
>
> 1. Usuarios demo:
> - Crear cuentas Admin y User claramente identificadas.
> - Credenciales conocidas y fáciles de utilizar durante la presentación.
> - Datos de perfil realistas.
>
> 2. Datos de demostración:
> - Dogs, Adoption Dogs, Events, Parks y Veterinary Centers.
> - Datos realistas, variados, coherentes y suficientes para probar todas las funcionalidades.
> - Nombres, descripciones, ciudades, direcciones y coordenadas coherentes.
> - Estados variados cuando sea apropiado, sin generar datos contradictorios.
>
> 3. Relaciones:
> - Verificar correctamente todas las foreign keys y relaciones entre modelos.
> - Evitar datos huérfanos o inconsistentes.
> - Respetar el orden de ejecución de los Seeders.
>
> 4. Calidad:
> - Evaluar si los datos actuales son suficientes y de calidad para una presentación profesional.
> - Identificar datos repetidos, poco realistas, incompletos o innecesarios.
> - Comprobar que los Seeders funcionan con una base de datos completamente vacía.
> - Comprobar que las imágenes utilizadas son adecuadas para PawCare y que no generan errores.
>
> 5. Mejoras:
> - Si detectas problemas, corrige y mejora los Seeders y DatabaseSeeder.
> - Mantén los datos de demostración realistas y orientados a mostrar las funcionalidades de PawCare.
> - Evita introducir dependencias innecesarias.
>
> **Importante:**
> - Puedes modificar los Seeders necesarios para mejorar su calidad.
> - NO ejecutes `migrate:fresh`.
> - NO ejecutes migraciones ni Seeders.
> - NO elimines ni modifiques la base de datos actual.
> - NO modifiques funcionalidades de la aplicación fuera del sistema de Seeders.
> - Al finalizar, presenta un informe con los archivos modificados, las mejoras realizadas, los usuarios demo y sus credenciales, y confirma si ya estamos preparados para ejecutar `php artisan migrate:fresh --seed`.

---

## 02 — Diseño inicial del Rating System

**Fuente:** mensaje completo del usuario en el historial.
**Fecha:** no disponible.
**Estado verificable:** se solicitó análisis y propuesta sin modificar archivos en esa fase; posteriormente se pidió implementar el sistema con reglas corregidas.

**Prompt literal:**

> Quiero incorporar a PawCare un sistema global de valoraciones (Rating System), inspirado en marketplaces como AliExpress, pero adaptado a una aplicación de cuidado de perros y adopciones.
>
> El objetivo es permitir valorar:
> 1. Users: valoraciones entre usuarios después de una experiencia real, especialmente una adopción completada.
> 2. Parks: valoraciones de parques para perros.
> 3. Veterinary Centers: valoraciones de centros veterinarios.
> 4. Events: valoraciones de eventos después de su celebración y participación.
>
> Antes de implementar nada, analiza la arquitectura actual del proyecto y las funcionalidades existentes.
>
> ### Analiza:
> - Los modelos, migraciones, relaciones, controllers, policies y vistas existentes.
> - El sistema actual de Likes, Comments y Favorites.
> - Adoption Requests y cómo podemos determinar si una adopción realmente se ha completado.
> - El funcionamiento actual de Events y si existe algún sistema de inscripción o asistencia.
> - Parks y Veterinary Centers.
> - La autenticación y permisos actuales.
>
> ### Diseña la mejor solución:
> Evalúa si conviene implementar un sistema de Ratings utilizando relaciones polymorphic en Laravel, para centralizar las valoraciones de Users, Parks, Veterinary Centers y Events en una única estructura.
>
> Cada valoración debería contemplar:
> - Puntuación de 1 a 5 estrellas.
> - Comentario opcional.
> - Usuario que realiza la valoración.
> - Elemento valorado (User, Park, Veterinary Center o Event).
> - Fecha de creación y actualización.
> - Una valoración por usuario y elemento, permitiendo editarla.
> - Average Rating y número total de valoraciones.
> - Protección contra autoevaluaciones.
> - Policies y validación de permisos.
> - Prevención de valoraciones duplicadas.
> - UX/UI profesional para mostrar estrellas, medias y reviews.
>
> ### Reglas de confianza:
> - Parks: determinar la mejor opción para permitir reviews de la comunidad y evitar abuso.
> - Veterinary Centers: analizar cómo diferenciar reviews verificadas de reviews de la comunidad, teniendo en cuenta que actualmente no existe necesariamente un sistema de citas.
> - Events: proponer cómo verificar que un usuario realmente ha participado y solo pueda valorar después de la fecha del evento.
> - Users: las valoraciones deben estar vinculadas a una interacción real, especialmente adopciones. No permitir valorar a cualquier usuario sin motivo.
> - Analizar si necesitamos un sistema de confirmación de adopción completada por ambas partes o algún mecanismo equivalente.
>
> ### Demo y Seeders:
> Proponer cómo generar valoraciones demo realistas, variadas y coherentes, sin violar las reglas de elegibilidad del sistema.
>
> ### Restricciones:
> - NO modifiques ningún archivo.
> - NO ejecutes migraciones ni Seeders.
> - NO cambies la base de datos.
> - NO implementes todavía el Rating System.
>
> Devuélveme una propuesta técnica detallada, con la arquitectura recomendada, las reglas de negocio para cada tipo de Rating, los archivos que necesitaríamos crear o modificar, los riesgos y una estrategia de implementación dividida en fases.
>
> La solución debe seguir las convenciones actuales del proyecto PawCare y evitar funcionalidades innecesarias.

---

## 03 — Corrección de reglas e implementación de ratings

**Fuente:** mensaje completo del usuario en el historial.
**Fecha:** no disponible.
**Estado verificable:** el código actual incluye ratings comunitarios para Events, Parks y Veterinary Centers, ratings de usuarios sujetos a adopción completada y pruebas de elegibilidad. No se ejecutaron migraciones ni Seeders durante esta auditoría.

**Prompt literal:**

> # IMPORTANTE — CORRECCIÓN DE LAS REGLAS DE NEGOCIO DEL RATING SYSTEM
>
> Antes de empezar la implementación del Rating System de PawCare, modifica el diseño técnico anterior siguiendo estas decisiones definitivas.
>
> ## 1. Events: NO implementar verificación de asistencia en esta versión
> He decidido simplificar el sistema de valoraciones de Events.
>
> Quiero que los Events funcionen con el mismo modelo de valoraciones comunitarias que Parks y Veterinary Centers.
>
> Reglas:
> - Cualquier usuario autenticado puede valorar un Event.
> - Solo podrá hacerlo cuando el evento haya terminado.
> - No se permiten valoraciones de eventos futuros.
> - No se permiten valoraciones de eventos cancelados.
> - El organizador no puede valorar su propio evento.
> - Una valoración por usuario y evento.
> - El usuario puede editar o eliminar su propia valoración.
> - La valoración tendrá puntuación de 1 a 5 y comentario opcional.
> - Se mostrará claramente como `Community Review`.
> - NO debe presentarse como una experiencia o asistencia verificada.
>
> ## 2. Eliminar funcionalidades innecesarias de asistencia
> NO implementar en esta versión:
> - EventRegistration model.
> - Sistema de inscripciones a eventos.
> - Sistema de check-in.
> - Confirmación manual de asistencia por Admin.
> - Confirmación de asistencia por Organizer.
> - Campos checked_in_by y checked_in_at.
> - Restricciones de Rating basadas en la asistencia confirmada.
> - Seeders de asistencia verificada.
> - Tests relacionados con la verificación de asistencia.
>
> No quiero introducir una funcionalidad completa de gestión de asistentes únicamente para permitir valorar eventos.
>
> El campo actual `max_attendees` puede seguir utilizándose como información del evento, sin implementar ahora un sistema de reservas de plazas.
>
> ## 3. Tipos de verificación
> Mantén una distinción clara entre:
> - Parks: `community`
> - Veterinary Centers: `community`
> - Events: `community`
> - Users después de una adopción completada: `completed_adoption`
>
> El tipo de verificación debe establecerse desde el servidor según las reglas de negocio. Nunca debe confiarse en un valor enviado desde el formulario.
>
> ## 4. Users: mantener la verificación mediante adopción
> No cambies esta decisión:
> - Las valoraciones entre usuarios solo están permitidas después de una adopción completada.
> - La adopción debe confirmarse por ambas partes.
> - Una sola confirmación no completa la adopción.
> - El solicitante puede valorar al propietario del anuncio y viceversa.
> - No se permiten autoevaluaciones ni valoraciones entre usuarios sin una adopción completada.
>
> ## 5. Tests actualizados
> Los tests de Events deben comprobar:
> - Usuario autenticado puede valorar un evento pasado y no cancelado.
> - Usuario no autenticado no puede valorar.
> - No se puede valorar un evento futuro.
> - No se puede valorar un evento cancelado.
> - El organizador no puede valorar su propio evento.
> - No se permiten valoraciones duplicadas.
> - Se puede editar o eliminar la propia valoración.
> - Las valoraciones se clasifican como `community`.
>
> Elimina del plan los tests de inscripción, plazas reservadas y asistencia verificada.
>
> ## 6. Instrucciones de implementación
> Revisa el prompt de implementación anterior y actualiza TODOS los apartados afectados para mantener coherencia entre arquitectura, modelos, servicios, controllers, policies, vistas, Seeders y tests.
>
> No dejes referencias a EventRegistration ni a verificación de asistencia en la implementación.
>
> Mantén el resto de requisitos del Rating System y del flujo de adopción sin cambios.
>
> Antes de comenzar, presenta brevemente el alcance corregido y después continúa con la implementación.
>
> No ejecutes migraciones, Seeders ni operaciones destructivas contra la base de datos de desarrollo.

---

## 04 — Preparación final y auditoría profesional

**Fuente:** mensaje completo del usuario en esta conversación.
**Fecha:** no disponible.
**Estado verificable:** esta auditoría revisó código y documentación, corrigió la codificación de datos del mapa y la clasificación temporal de eventos, y añadió pruebas de regresión. El informe de pruebas final se actualiza al terminar las comprobaciones solicitadas.

**Prompt literal:**

> # PAWCARE — FINAL RELEASE PREPARATION & PROFESSIONAL PROJECT AUDIT
>
> Act as a Senior Laravel Architect, Senior QA Engineer, Technical Documentation Specialist and Software Delivery Consultant.
>
> The PawCare application has already implemented its main features, and the UI/UX redesign has been completed.
>
> Your mission is NOT to add more features or redesign the interface.
>
> Your mission is to prepare the existing application for a professional academic presentation, evaluation and delivery.
>
> ## 1. COMPLETE PROJECT AUDIT
> Review the complete project:
> - Laravel architecture.
> - Models and Eloquent relationships.
> - Controllers and services.
> - Policies and authorization.
> - Routes and middleware.
> - Database migrations.
> - Seeders and factories.
> - Authentication.
> - Dogs management.
> - Adoption Dogs and Adoption Requests.
> - Mutual adoption completion.
> - Parks.
> - Veterinary Centers.
> - Events.
> - Leaflet and OpenStreetMap.
> - Ratings, Comments, Likes and Favorites.
> - User profiles.
> - Admin functionality.
> - Frontend and responsive implementation.
>
> Identify genuine bugs, inconsistencies, unused code, unnecessary duplication and technical debt.
>
> Do not reopen or redesign features that are already working correctly.
>
> ## 2. QUALITY AND PERFORMANCE REVIEW
> Evaluate:
> - Database query efficiency.
> - N+1 queries.
> - Eloquent relationship usage.
> - Validation and authorization consistency.
> - Error handling.
> - File/image upload handling.
> - Pagination and filtering.
> - Performance of listing and detail pages.
> - JavaScript and CSS organization.
> - Dependency management.
>
> Fix concrete problems only when there is a clear technical justification.
>
> Avoid unnecessary refactoring.
>
> ## 3. COMPLETE AUTOMATED VALIDATION
> Run the following checks using the existing project configuration:
> - `php artisan test`
> - `vendor/bin/pint --test`
> - `npm run build`
> - `php artisan route:list`
> - `git diff --check`
>
> If tests fail, investigate the actual cause.
>
> Distinguish between existing failures and regressions introduced by recent work.
>
> Do not claim success for commands that were not executed successfully.
>
> Do not run commands that destroy or reset the development database.
>
> Do not run `migrate:fresh`, `migrate:refresh`, `db:wipe` or similar commands.
>
> Do not execute Seeders against the development database.
>
> ## 4. PROFESSIONAL DOCUMENTATION
> Inspect existing README.md and docs/ before creating anything.
>
> Improve or create the necessary documentation without duplicating existing information.
>
> Ensure documentation covers:
>
> ### README.md
> - Project overview.
> - Purpose and objectives.
> - Main features.
> - Technology stack.
> - Installation instructions.
> - Configuration.
> - Database setup.
> - Running the application.
> - Running tests.
> - Main project structure.
> - Demo account information where appropriate.
>
> ### Technical documentation
> - System architecture.
> - Database entities and relationships.
> - Authentication and authorization.
> - Adoption workflow.
> - Rating System.
> - Comments, Likes and Favorites.
> - Maps integration.
> - Main application routes.
> - Testing strategy.
> - Deployment instructions.
>
> Use Mermaid diagrams where they genuinely help explain architecture, relationships and workflows.
>
> All instructions must match the actual implementation.
>
> Do not document features that do not exist.
>
> ## 5. AI PROMPT LOG REQUIREMENT
> The academic project requires a record of at least 15 AI prompts.
>
> Inspect existing documentation and prompt logs.
>
> Improve the organization and readability of the prompt history.
>
> Only include prompts that can be verified from existing records or conversation artifacts.
>
> Never invent prompts, claim work was performed when it was not, or fabricate AI usage history.
>
> If the history is incomplete, report what is missing and create a clearly identified template for the remaining real entries.
>
> ## 6. DEMO AND PRESENTATION PREPARATION
> Prepare a professional presentation runbook.
>
> It should include:
> - How to start the application.
> - Required environment configuration.
> - Demo accounts and credentials obtained from the actual Seeders.
> - Recommended presentation order.
> - Visitor experience.
> - User experience.
> - Admin experience.
> - Dog management demonstration.
> - Adoption workflow, including both confirmations.
> - Rating System demonstration.
> - Parks and Veterinary Centers.
> - Events.
> - Interactive map.
> - Comments, Likes and Favorites.
>
> For every demonstration step, provide:
> - Action to perform.
> - Expected result.
> - Relevant route or page.
> - Potential failure or dependency to check.
>
> Also provide a list of recommended screenshots for the academic submission.
>
> ## 7. DEPLOYMENT AND SECURITY READINESS
> Check:
> - `.env.example` completeness.
> - No secrets committed.
> - `.env` excluded from Git.
> - SQLite and/or configured database setup.
> - Storage symlink requirements.
> - Production configuration.
> - `APP_DEBUG` recommendations.
> - HTTPS considerations.
> - File permissions.
> - Build requirements.
> - Deployment commands.
>
> Never copy real secrets or private credentials into documentation.
>
> Distinguish clearly between development and production instructions.
>
> ## 8. ACADEMIC DELIVERY CHECKLIST
> Create a final checklist for the project evaluation.
>
> Include:
> - Functional requirements.
> - Technical requirements.
> - Database requirements.
> - Security.
> - Responsive design.
> - Testing.
> - Documentation.
> - AI prompt log.
> - Demo preparation.
> - Deployment readiness.
>
> Mark each item as:
> - Completed and verified.
> - Implemented but not fully verified.
> - Pending.
> - Not applicable.
>
> Do not mark an item completed without evidence.
>
> ## 9. STRICT RULES
> - Do not introduce new application features.
> - Do not redesign UI/UX.
> - Do not change business logic unless an actual bug requires a correction.
> - Do not modify the development database.
> - Do not execute migrations or Seeders.
> - Do not delete user data.
> - Do not overwrite existing documentation without reviewing it.
> - Do not commit or push to GitHub automatically.
> - Preserve all current uncommitted changes.
>
> ## 10. FINAL REPORT
> Provide:
> 1. Overall project quality assessment.
> 2. Genuine issues discovered.
> 3. Fixes performed.
> 4. Files created or modified.
> 5. Full test results.
> 6. Build results.
> 7. Documentation prepared.
> 8. Presentation runbook location.
> 9. Screenshots checklist.
> 10. Deployment readiness.
> 11. Remaining risks and pending tasks.
>
> Be honest and evidence-based.
>
> The final objective is to make PawCare ready for a professional academic presentation and delivery, without adding unnecessary complexity or changing functionality that already works.

---

## 05–15 — Plantillas para prompts reales pendientes

**No son prompts ejecutados y no se contabilizan en las cuatro entradas verificadas.** Completar solo cuando exista el mensaje original o una transcripción verificable.

Para cada plantilla, registrar:

- Fecha o contexto temporal verificable:
- Prompt íntegro (copiar literalmente):
- Resultado observado (sin atribuir trabajo no comprobado):
- Evidencia (archivo, prueba, conversación o enlace):
- Commit/PR (solo si existe):

### 05 — Pendiente

Plantilla vacía; no contabilizada.

### 06 — Pendiente

Plantilla vacía; no contabilizada.

### 07 — Pendiente

Plantilla vacía; no contabilizada.

### 08 — Pendiente

Plantilla vacía; no contabilizada.

### 09 — Pendiente

Plantilla vacía; no contabilizada.

### 10 — Pendiente

Plantilla vacía; no contabilizada.

### 11 — Pendiente

Plantilla vacía; no contabilizada.

### 12 — Pendiente

Plantilla vacía; no contabilizada.

### 13 — Pendiente

Plantilla vacía; no contabilizada.

### 14 — Pendiente

Plantilla vacía; no contabilizada.

### 15 — Pendiente

Plantilla vacía; no contabilizada.
