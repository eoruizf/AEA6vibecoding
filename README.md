# PawCare

PawCare és una aplicació web per a persones que conviuen amb gossos o volen ajudar-ne un a trobar una família. Reuneix fitxes de gossos, anuncis d'adopció, sol·licituds, esdeveniments, parcs, centres veterinaris i eines per compartir opinions.

## Problema i objectiu

La informació sobre gossos, adopcions i serveis sovint està repartida en diferents llocs. PawCare vol oferir un punt de consulta comú i permetre que les persones usuàries gestionin els seus gossos i contactin amb qui publica una adopció.

## Funcionalitats implementades

- Registre, inici i tancament de sessió, perfil privat i perfil públic.
- Gestió dels gossos propis.
- Publicació i consulta d'anuncis d'adopció, amb sol·licituds i confirmació final per les dues parts.
- Consulta d'esdeveniments; les persones usuàries autenticades poden crear i gestionar els seus.
- Consulta pública de parcs i centres veterinaris; l'administració en gestiona les fitxes.
- Mapa amb Leaflet i dades de parcs i centres veterinaris.
- Comentaris, «M'agrada» i favorits en gossos, anuncis, esdeveniments, parcs i centres veterinaris.
- Valoracions comunitàries de parcs, centres veterinaris i esdeveniments acabats. Les valoracions entre persones només es permeten després d'una adopció confirmada per les dues parts.
- Panell d'administració per gestionar comptes, parcs i centres veterinaris.
- Navegació adaptada al rol: serveis públics per a tothom, espai personal per a persones autenticades i eines d'administració només per a admins. Les sol·licituds rebudes apareixen si la persona té anuncis d'adopció.
- Càrrega d'imatges al disc públic i imatges de substitució quan una imatge no està disponible.

La interfície de l'aplicació és en castellà d'Espanya (`es`). Aquesta documentació és en català.

## Tecnologies

| Àrea | Tecnologia |
|---|---|
| Servidor | PHP 8.3–8.x compatible amb les dependències del projecte, Laravel 13 |
| Plantilles | Blade |
| Base de dades local | SQLite |
| Estils i recursos web | CSS, Tailwind CSS 4, Bootstrap 5 i Vite 8 |
| JavaScript | JavaScript amb Fetch API |
| Mapa | Leaflet i teseles d'OpenStreetMap |
| Proves | PHPUnit 12 |

Les versions concretes i les dependències estan definides a `composer.json`, `composer.lock`, `package.json` i `package-lock.json`. En l'entorn revisat s'han observat PHP 8.5.11, Laravel 13.46.0, Node.js 24.21.0 i npm 11.19.0.

## Ús d'eines d'IA

La feina documentada en les converses locals s'ha fet amb GitHub Copilot a VS Code. S'ha utilitzat per revisar i completar funcionalitats, preparar canvis de codi i executar comprovacions. El detall de les peticions i de les evidències és a [docs/registre-ia.md](docs/registre-ia.md).

Un registre anterior esmenta ChatGPT i Claude, però no s'han pogut consultar les converses originals. Aquestes atribucions queden pendents de confirmar i no es compten com a evidència verificada.

## Autors

- **Oscar Ruiz Fernández** — `e.oruizf@ies-sabadell.cat`
- **Yassine Khabar** — `e.ykhabar@ies-sabadell.cat`

## Captures i desplegament

El repositori conté 35 captures reals de pantalles d'usuari, administració, adopció i mòbil. El [manual d'usuari](docs/05-manual-usuari.md) les relaciona amb les funcionalitats. Algunes captures mostren la capçalera anterior a l'última reorganització del menú; el manual descriu la navegació actual i no presenta aquestes imatges com a prova del menú nou.

![Portada de PawCare](docs/images/screenshots/home.png)

![Llistat d'anuncis d'adopció](docs/images/screenshots/adoption-list.png)

![Mapa de parcs i centres veterinaris](docs/images/screenshots/map.png)

![Portada en mòbil amb el menú tancat](docs/images/screenshots/mobile-home.png)

**URL de desplegament: pendent.** No hi ha cap desplegament públic confirmat.

## Requisits previs

- PHP 8.3–8.x compatible amb les dependències del projecte, Composer i les extensions que demana Laravel.
- SQLite amb el controlador PDO activat (`pdo_sqlite`).
- Node.js i npm per instal·lar i compilar els recursos del navegador.
- Git per clonar el repositori.

## Instal·lació ràpida

Els passos següents són per a una còpia local nova. Si ja tens una base de dades amb informació, fes-ne una còpia abans d'executar migracions.

```powershell
git clone https://github.com/eoruizf/AEA6vibecoding.git
Set-Location AEA6vibecoding
Copy-Item .env.example .env
if (!(Test-Path 'database\database.sqlite')) { New-Item -ItemType File 'database\database.sqlite' | Out-Null }
composer install
php artisan key:generate
npm ci
php artisan migrate
if (!(Test-Path 'public\storage')) { php artisan storage:link }
npm run build
```

La configuració d'exemple ja fa servir SQLite i el disc públic. No substitueixis un `.env` existent. La guia amb els passos detallats i els problemes habituals és a [docs/04-installacio.md](docs/04-installacio.md).

## Executar l'aplicació

Des de la carpeta del projecte, en una terminal:

```powershell
php artisan serve
```

En una segona terminal, si vols recompilar automàticament els recursos mentre treballes:

```powershell
npm run dev
```

Normalment podràs obrir `http://127.0.0.1:8000`. El mapa necessita connexió a Internet per carregar les teseles d'OpenStreetMap.

## Proves

La suite utilitza SQLite en memòria segons `phpunit.xml`:

```powershell
php artisan test --compact
```

En la darrera execució completa registrada, el 9 de desembre de 2026, van passar les 68 proves de la suite i les 381 assercions, sense cap fallada. El detall és a [docs/06-proves.md](docs/06-proves.md).

## Documentació

- [Proposta inicial](docs/01-proposta.md)
- [Requisits i criteris d'acceptació](docs/02-requisits.md)
- [Disseny, dades i rutes](docs/03-disseny.md)
- [Instal·lació local](docs/04-installacio.md)
- [Manual d'ús](docs/05-manual-usuari.md)
- [Proves](docs/06-proves.md)
- [Auditoria de seguretat](docs/07-auditoria-seguretat.md)
- [Registre de prompts d'IA](docs/registre-ia.md)
- [Arquitectura tècnica i límits coneguts](docs/arquitectura-tecnica.md)
- [Guió de presentació](docs/guion-presentacion.md)
- [Checklist de lliurament](docs/checklist-entrega.md)
- [Canvis per fites](CHANGELOG.md)
