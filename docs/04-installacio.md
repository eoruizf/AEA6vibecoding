# 04. Instal·lació local

Aquesta guia és per preparar una còpia local nova de PawCare. Les ordres són per a PowerShell a Windows. No executis migracions sobre una base de dades amb informació important sense fer-ne una còpia.

## Requisits

- PHP 8.3–8.x compatible amb les dependències del projecte.
- Composer.
- Extensió PDO SQLite (`pdo_sqlite`) habilitada.
- Node.js i npm.
- Git.

Composer comprova les extensions PHP necessàries quan instal·la les dependències.

## 1. Clonar el repositori

```powershell
git clone https://github.com/eoruizf/AEA6vibecoding.git
Set-Location AEA6vibecoding
```

## 2. Preparar `.env` i SQLite

No sobrescriguis un `.env` que ja tinguis configurat. Per a una còpia nova:

```powershell
if (!(Test-Path '.env')) { Copy-Item '.env.example' '.env' }
if (!(Test-Path 'database\database.sqlite')) {
    New-Item -ItemType File 'database\database.sqlite' | Out-Null
}
```

La configuració d'exemple fa servir `DB_CONNECTION=sqlite`, `APP_URL=http://localhost:8000` i `FILESYSTEM_DISK=public`. El fitxer `config/database.php` utilitza `database/database.sqlite` si no s'indica un altre camí.

## 3. Instal·lar dependències i generar la clau

```powershell
composer install
php artisan key:generate
npm ci
```

`npm ci` instal·la les versions guardades al `package-lock.json`.

## 4. Crear les taules

En una instal·lació nova, executa:

```powershell
php artisan migrate
```

Aquest pas modifica la base de dades configurada. Comprova `DB_CONNECTION` i `DB_DATABASE` abans de continuar si no és una instal·lació nova. La guia no recomana `migrate:fresh` ni cap ordre que esborri dades.

Per omplir una base de demostració, les dades dels Seeders es poden carregar expressament amb:

```powershell
php artisan db:seed
```

Els Seeders creen comptes i dades d'exemple; executa'ls només en una base local de demostració, no en producció.

## 5. Preparar les imatges i compilar

El disc públic desa fitxers a `storage/app/public`. Si `public/storage` encara no existeix, crea l'enllaç:

```powershell
if (!(Test-Path 'public\storage')) { php artisan storage:link }
```

Si ja existeix una carpeta o un enllaç amb aquest nom i no saps a què apunta, no l'esborris ni el substitueixis sense revisar-lo.

Compila els recursos per a una execució normal:

```powershell
npm run build
```

## 6. Iniciar l'aplicació

En una terminal:

```powershell
php artisan serve
```

Obre l'adreça que mostra Artisan; normalment és `http://127.0.0.1:8000`.

Durant el desenvolupament pots obrir una segona terminal i executar:

```powershell
npm run dev
```

## Seeders i comptes de demostració

`DatabaseSeeder` crida els Seeders d'usuaris, gossos, parcs, centres veterinaris, esdeveniments, anuncis, sol·licituds, interaccions i valoracions, en aquest ordre. Els comptes de demostració i les seves contrasenyes són a `database/seeders/UserSeeder.php`; consulta la secció de comptes del [manual d'usuari](05-manual-usuari.md). Aquestes dades només s'han d'utilitzar en una instal·lació local de demostració.

## Problemes habituals

| Problema | Què revisar |
|---|---|
| Laravel diu que falta `APP_KEY`. | Executa `php artisan key:generate` després de preparar `.env`. |
| SQLite no pot obrir la base de dades. | Comprova que existeix `database/database.sqlite`, que `DB_CONNECTION=sqlite` i que PHP té `pdo_sqlite`. |
| Les migracions van a una base de dades inesperada. | Revisa `.env` i `config/database.php` abans d'executar `php artisan migrate`. |
| Les imatges retornen 404. | Comprova que `FILESYSTEM_DISK=public`, que el fitxer existeix a `storage/app/public` i que `public/storage` apunta a aquesta carpeta. |
| Els canvis CSS/JS no apareixen o falta el manifest. | Executa `npm ci` si falten dependències i després `npm run build`, o deixa `npm run dev` actiu. |
| El mapa no carrega el fons. | Comprova la connexió a Internet; les teseles són de OpenStreetMap. |
| Composer informa de requisits PHP. | Revisa la versió de PHP i les extensions que indica Composer. |

No facis servir `migrate:fresh`, `migrate:refresh` ni `db:wipe` sobre una base de dades que vulguis conservar.
