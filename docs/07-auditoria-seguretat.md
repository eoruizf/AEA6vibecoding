# 07. Auditoria de seguretat

**Data:** 09/12/2026.

Aquest document recull l'actualització de dependències i les comprovacions de seguretat documentades per a PawCare. Les proves descrites són comprovacions automatitzades bàsiques; no constitueixen una auditoria professional.

## A. Actualització de dependències

- **Laravel Framework:** actualitzat de `13.43.0` a `13.46.0`.
- **PHP:** `8.5.11`.
- **Composer audit:** no s'han trobat avisos de vulnerabilitats de seguretat (`No security vulnerability advisories found`).
- **npm audit:** 0 vulnerabilitats.
- **Dependències de Laravel Lang retirades:** el 09/12/2026 s'ha eliminat `laravel-lang/lang` de `require-dev`, perquè no s'han trobat usos de les seves eines a les ordres, els scripts o la documentació del projecte. El proveïdor es descobria automàticament i oferia ordres `lang:*`; aquestes eines ja no estan disponibles.
- La retirada ha eliminat 11 paquets del lock: `laravel-lang/lang`, `laravel-lang/publisher`, `laravel-lang/config`, `laravel-lang/locales`, `laravel-lang/locale-list`, `laravel-lang/native-country-names`, `laravel-lang/native-currency-names`, `laravel-lang/native-locale-names`, `dragon-code/support`, `dragon-code/contracts` i `archtechx/enums`.
- Les traduccions locals de PawCare a `lang/es` i `lang/es.json` s'han conservat. No s'han actualitzat Laravel ni altres dependències.

La retirada elimina els paquets Dragon Code de l'arbre de dependències actual; no demostra que altres equips o entorns no n'haguessin instal·lat una versió anterior.

## B. Protecció de secrets

Les comprovacions del 09/12/2026 han indicat que:

- `.env` està exclòs de Git.
- `git ls-files` només ha mostrat `.env.example`.
- `git check-ignore` ha confirmat que `.env` és ignorat.
- `git log --all -- .env` no ha retornat resultats.

La comprovació de l'historial només s'ha fet pel nom `.env`. No és una auditoria exhaustiva de secrets: no descarta secrets en altres fitxers, noms, formats o revisions.

## C. Proves de seguretat

S'han afegit proves de regressió per a:

- **SQL Injection:** `SearchQuerySecurityTest` comprova que una cerca amb una cadena d'injecció no retorna els gossos disponibles; també comprova el comportament d'una cerca normal.
- **XSS en valoracions:** `AsyncInteractionResponseTest` comprova que el comentari es desa originalment i que el contingut HTML es mostra escapçat.
- **Validació JSON:** es comprova el rebuig de `score` 0 i de comentaris de més de 2.000 caràcters. El cas de `score` 6 ja existia anteriorment.

L'última execució completa registrada de la suite, el 09/12/2026, ha obtingut:

- **68 proves superades.**
- **381 assercions.**
- **0 fallades.**

## D. Limitacions

- Aquestes són proves de regressió bàsiques, no una auditoria de seguretat exhaustiva.
- No substitueixen una auditoria professional ni una prova de penetració completa.
- No s'han revisat registres, artefactes ni màquines externes de desenvolupament o CI; l'exposició històrica d'aquests entorns és desconeguda.
- No s'ha implementat una API REST independent ni l'endpoint `/api/categories`.
