# Checklist de lliurament

Estats basats en el codi i les comprovacions fetes el 2 de desembre de 2026. «Implementat» no vol dir que s'hagi provat manualment en tots els dispositius.

| Àrea | Estat | Evidència o tasca pendent |
|---|---|---|
| Autenticació i rols | Implementat i verificat amb proves | Rols `user`/`admin`, middleware i policies; la navegació diferencia visitants, usuaris i admins. |
| Gossos personals | Implementat | CRUD i relació amb el propietari; la suite actual ha passat. |
| Anuncis i sol·licituds d'adopció | Implementat i verificat amb proves | Inclou permisos i confirmació bilateral. |
| Esdeveniments | Implementat | Consulta pública i gestió per qui els crea. No hi ha inscripcions o control d'assistència. |
| Parcs i centres veterinaris | Implementat | Consulta pública i manteniment d'administració. |
| Comentaris, likes i favorits | Implementat i verificat amb proves | Respostes asíncrones i comprovacions d'accés cobertes per tests. |
| Valoracions | Implementat i verificat amb proves | Regles comunitàries i adopció completada. |
| Mapa | Implementat i verificat amb proves | La càrrega de teseles depèn d'Internet. |
| Pujada i visualització d'imatges | Implementat i verificat amb proves | Pujades, URLs, fitxers massa grans, extensió invàlida i fallbacks. |
| Proves PHPUnit | Superat | 63 proves, 364 assercions, 0 fallides; `php artisan test` (02/12/2026). |
| Estil PHP | Superat | `vendor/bin/pint --test` ha acabat correctament. |
| Build frontend | Superat amb avís no bloquejant | `npm.cmd run build` ha acabat correctament; Vite avisa que falta el paquet opcional `fontaine`. |
| Rutes | Superat | `php artisan route:list --except-vendor`: 66 rutes. |
| Migracions en base de dades buida | Pendent de prova aïllada | No s'han executat migracions ni Seeders durant aquesta revisió documental. |
| Captures reals | Disponibles, amb una limitació documentada | Hi ha 35 captures a `docs/images/screenshots/` i les referències Markdown actuals existeixen. Inclouen administració, sol·licituds rebudes, favorits, perfil, detalls i mòbil. Algunes mostren la capçalera anterior; `mobile-navigation.png` no representa el menú actual. No s'han modificat ni sol·licitat captures noves. |
| Desplegament públic | Pendent | No s'ha confirmat cap URL ni entorn. |
| Autors | Confirmats | Oscar Ruiz Fernández (`e.oruizf@ies-sabadell.cat`) i Yassine Khabar (`e.ykhabar@ies-sabadell.cat`), dades confirmades per l'equip. |
| Versions `v0.1` i `v1.0` | Pendent d'aprovació | Les fites del changelog es basen en commits; no hi ha tags o releases amb aquests noms. |
| Registre d'IA | Requisit de 15 peticions verificades pendent | Hi ha 16 entrades numerades i 15 peticions diferents si es compten les entrades 11–13, que encara estan pendents de verificar. Les entrades 08 i 15 descriuen la mateixa petició; per tant, no es marca com a complet el requisit de 15 peticions verificades. |
| Navegació responsive | Verificada manualment | Comprovada a 1440, 768 i 390 px: obrir/tancar el menú, Escape, clic exterior i absència de desbordament. La captura `mobile-navigation.png` encara mostra el menú anterior. |
| Seguretat per a producció | Pendent de validació específica | Revisar secrets de desplegament, HTTPS, permisos, còpies de seguretat i entorn final abans de publicar. |
