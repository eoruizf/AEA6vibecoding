# 06. Proves

## Estratègia

El projecte utilitza PHPUnit. La major part de la cobertura és de tipus feature: envia peticions HTTP a les rutes i comprova respostes, permisos i canvis de dades. També hi ha una prova unitària d'exemple.

`phpunit.xml` configura SQLite en memòria per a les proves (`DB_DATABASE=:memory:`). Per tant, les proves no necessiten fer servir la base local `database/database.sqlite`. No s'han executat migracions ni Seeders contra la base local per preparar aquest document.

## Tipus de proves existents

- **Feature:** autenticació de rutes, perfils, gestió d'adopcions, interaccions, valoracions, esdeveniments, mapa, càrrega d'imatges i navegació per visitant, usuari i administrador.
- **Unit:** prova d'exemple de PHPUnit.
- **Compilació frontend:** `npm run build` comprova que Vite compila els CSS i JavaScript.
- **Prova manual de navegador:** no hi ha proves automatitzades amb navegador instal·lades al projecte. El 2 de desembre de 2026 es va comprovar manualment la navegació responsive a 1440, 768 i 390 píxels: el menú s'obre i es tanca, i no hi ha desbordament horitzontal. Les proves feature cobreixen la visibilitat dels menús per rol. Les captures a [images/screenshots/](images/screenshots/) són material il·lustratiu, no proves funcionals per si soles.

## Casos importants coberts

| Àrea | Casos |
|---|---|
| Adopció | Sol·licitud vàlida, usuari no autenticat, petició pròpia o duplicada, permisos del propietari i confirmació bilateral. |
| Valoracions | Esdeveniments passats, futurs, en curs o cancel·lats; propietari; edició i esborrat; parc, centre veterinari i adopció completada. |
| Interaccions asíncrones | Respostes JSON d'estat i comptadors per likes i favorits; comentaris escapats; validació i errors d'autenticació. |
| Seguretat | Injecció SQL en la cerca d'anuncis, cerca normal, escapament XSS en comentaris de valoracions i validació JSON dels límits del score i del comentari. |
| Imatges | Pujada en sis contextos, rutes relatives i URL pública, reemplaçament, extensió invàlida, fitxer massa gran i fallback. |
| Mapa | Accés públic, filtres i escapament del contingut abans d'inserir les dades del mapa en JSON. |
| Perfil i navegació | Visibilitat de dades públiques, historial d'adopció, menú de compte i navegació separada per a visitants, usuaris i admins; les sol·licituds rebudes només apareixen quan hi ha anuncis propis. |

## Proves de regressió de seguretat

- `SearchQuerySecurityTest`: comprova que una cerca amb una cadena d'injecció SQL no retorna els gossos disponibles i que una cerca normal continua mostrant el resultat coincident.
- `AsyncInteractionResponseTest`: comprova que el comentari d'una valoració es desa sense alterar i que el seu HTML s'escapa; també comprova el rebuig de `score` 0 i de comentaris de més de 2.000 caràcters. El rebuig de `score` 6 ja es comprovava anteriorment.

Són proves automatitzades de regressió; no constitueixen un pentest professional ni una auditoria de seguretat completa.

## Executar les proves

Des de l'arrel del repositori:

```powershell
php artisan test --compact
```

Per executar una prova concreta:

```powershell
php artisan test --compact tests\Feature\AdoptionRequestTest.php
```

També es poden executar les comprovacions complementàries:

```powershell
vendor/bin/pint --test
npm run build
php artisan route:list --except-vendor
```

## Darrera execució registrada

El 9 de desembre de 2026 s'ha registrat l'última execució completa de `php artisan test`:

- 68 proves superades.
- 381 assercions.
- 0 proves fallides.

Aquests resultats no equivalen a una prova manual de tots els fluxos de l'aplicació ni a una auditoria professional.
