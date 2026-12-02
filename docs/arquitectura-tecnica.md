# Arquitectura tècnica

Aquest resum descriu el codi revisat del repositori. L'aplicació està preparada per a una demostració local; no hi ha cap desplegament públic confirmat.

## Arquitectura i eines

PawCare és una aplicació Laravel MVC. Les rutes web reben peticions del navegador, passen pels middleware, arriben als controladors i consulten els models Eloquent. Els controladors retornen vistes Blade o respostes JSON per a les interaccions asíncrones. Vite compila el CSS i JavaScript. No hi ha una API REST pròpia ni una SPA.

| Component | Ús |
|---|---|
| `routes/web.php` | Defineix les 66 rutes de l'aplicació (sortida de `route:list --except-vendor`). |
| `app/Http/Controllers` | Gestiona les peticions, validació i respostes. |
| `app/Models` | Representa les dades i relacions amb Eloquent. |
| `app/Policies` | Aplica permisos de propietat i de valoració. |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Protegeix les rutes d'administració. |
| `resources/views` | Pàgines i components Blade. |
| `resources/js` | Navegació, mapa i actualitzacions asíncrones amb Fetch API. |
| `resources/css` | Estils de la interfície i ajustos responsive. |
| `database/migrations` | Esquema de les taules. |
| `tests` | Proves PHPUnit. |

## Model de dades

Les taules de domini són `users`, `dogs`, `adoption_dogs`, `adoption_requests`, `events`, `parks`, `veterinary_centers`, `comments`, `likes`, `favorites` i `ratings`. Laravel també crea taules per a sessions, contrasenyes, cache i cues.

- Un usuari pot tenir gossos, anuncis d'adopció, esdeveniments i sol·licituds.
- Una sol·licitud connecta l'usuari que la presenta amb un anunci d'adopció. Conté estat i marques de confirmació del propietari i de la persona sol·licitant.
- Comentaris, likes i favorits tenen una relació polimòrfica amb gossos, anuncis, esdeveniments, parcs o centres veterinaris.
- Les valoracions són polimòrfiques i poden tenir com a objectiu un usuari, un esdeveniment, un parc o un centre veterinari.
- Les relacions polimòrfiques usen parelles de tipus i identificador; no tenen una clau forana convencional cap a totes les taules de contingut.

El diagrama ER complet i basat en migracions és a [03-disseny.md](03-disseny.md).

## Autenticació i autorització

- Els rols del model `User` són `user` i `admin`.
- Les rutes privades utilitzen el middleware `auth`.
- Les rutes `/admin` afegeixen el middleware `admin`.
- Les policies controlen qui pot modificar gossos, anuncis, esdeveniments, comentaris i valoracions.
- Les sol·licituds són visibles per qui les envia i per la persona propietària de l'anunci.
- Les operacions amb formularis web utilitzen protecció CSRF i els controladors validen les dades rebudes.
- No s'han confirmat al codi rutes o proteccions per verificar el correu, recuperar contrasenyes o limitar els intents d'accés. No es consideren funcions implementades; cal confirmar aquests límits abans d'un desplegament públic.

## Adopcions i valoracions

La sol·licitud comença en estat `pending`. El propietari pot acceptar-la o rebutjar-la. Una adopció acceptada només passa a `completed` quan confirmen tant el propietari com la persona sol·licitant. Les proves de `AdoptionRequestTest` cobreixen aquest comportament.

Les valoracions de parcs i centres veterinaris són comunitàries. Els esdeveniments només es poden valorar quan han acabat i no estan cancel·lats; qui els organitza no els pot valorar. Les valoracions d'usuaris requereixen una adopció completada entre les dues persones. El projecte no implementa inscripcions, check-in ni verificació d'assistència a esdeveniments. `max_attendees` és una dada informativa.

## Interaccions asíncrones

Likes, favorits, comentaris i valoracions poden utilitzar Fetch API per actualitzar les parts afectades sense recarregar la pàgina. Les rutes continuen sent les mateixes i conserven autenticació i autorització. Els formularis HTML mantenen el flux amb redirecció si JavaScript no està actiu. Les respostes JSON i els errors tenen proves a `AsyncInteractionResponseTest`.

## Imatges

El disc `public` apunta a `storage/app/public`; les rutes guardades a la base de dades són relatives. Els models generen la URL amb `Storage::disk('public')->url(...)`. `public/storage` és l'enllaç que exposa els fitxers. Al checkout revisat és una junction de Windows que apunta a `storage/app/public`; en una altra màquina, cal executar `php artisan storage:link` si falta.

Les pujades es validen als formularis i els fitxers es guarden amb noms generats per Laravel. Hi ha fallbacks SVG per gossos, adopcions, esdeveniments, parcs, centres veterinaris i avatars. `ImageLifecycleTest` comprova pujades, rutes, URLs, substitucions, fitxers no vàlids i fallbacks.

## Mapa

La ruta `GET /mapa` és pública. Laravel lliura les dades de parcs i centres amb coordenades i Leaflet les mostra sobre teseles d'OpenStreetMap. Les teseles necessiten connexió a Internet. Les proves cobreixen l'accés públic i l'escapament del JSON del mapa.

## Configuració i límits coneguts

- SQLite és la base de dades local per defecte a `.env.example`; `config/database.php` defineix també altres connexions Laravel.
- `DatabaseSeeder` crida Seeders en ordre perquè els registres relacionats ja existeixin. En aquesta revisió no s'han executat migracions ni Seeders contra la base local.
- Hi ha una migració addicional per a `adoption_requests` que no modifica l'esquema. Es conserva perquè forma part de l'historial.
- Hi ha captures reals de diverses pantalles a [images/screenshots/](images/screenshots/); no cobreixen tots els rols ni la vista mòbil. No s'ha confirmat cap URL de desplegament.
- La darrera execució completa confirmada de la suite PHPUnit, el 2 de desembre de 2026, va finalitzar amb 63 proves i 364 assercions. Això no substitueix una prova en tots els navegadors ni una validació en producció.
