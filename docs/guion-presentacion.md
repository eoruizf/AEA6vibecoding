# Guió de presentació

Aquest guió és per a una demostració local amb una base ja preparada amb les migracions i, si cal, les dades dels Seeders. No carreguis dades de demostració en una base que contingui informació que vulguis conservar.

## Preparació

1. Segueix [la guia d'instal·lació](04-installacio.md).
2. Comprova que `.env` apunta a la base de demostració adequada.
3. Executa `php artisan serve` i comprova l'adreça que mostra Artisan.
4. Si cal mostrar imatges pujades, comprova `public/storage`; no substitueixis un enllaç existent sense revisar-lo.
5. Comprova la connexió a Internet per al mapa d'OpenStreetMap.
6. Obre una finestra o perfil de navegador diferent per canviar entre el propietari i qui sol·licita una adopció.

## Comptes de demostració

Aquests comptes es creen amb `UserSeeder` i només s'han d'utilitzar en una base local de demostració:

| Perfil | Correu |
|---|---|
| Administrador | `admin@pawcare.demo` |
| Usuari | `user@pawcare.demo` |
| Sol·licitant de prova | `laia.martinez@example.com` |

Les contrasenyes són definides al `UserSeeder` i no es copien en aquest document. Utilitza aquests comptes només en una base local de demostració.

## Recorregut

| Pas | Acció | Resultat esperat | Ruta | Què cal comprovar |
|---|---|---|---|---|
| 1. Visitant | Obrir la portada i explicar el propòsit de PawCare. | Contingut i navegació públics. | `/` | CSS i JavaScript carregats. |
| 2. Visitant | Consultar gossos en adopció i obrir una fitxa. | Dades, estat i opció per iniciar una sol·licitud quan hi ha sessió. | `/adoption-dogs` | Les imatges de dades demo poden mostrar fallbacks. |
| 3. Visitant | Consultar esdeveniments, parcs i centres veterinaris. | Llistats i fitxes públiques. | `/events`, `/parks`, `/veterinary-centers` | Hi ha dades carregades a la base de demo. |
| 4. Visitant | Obrir el mapa i canviar els filtres. | Marcadors de parcs i centres amb coordenades. | `/mapa` | Internet i atribució de les teseles. |
| 5. Usuari | Iniciar sessió i obrir el panell. | Es mostra la navegació autenticada i el menú de compte. | `/login`, `/dashboard` | Fer servir un compte seed només en local. |
| 6. Usuari | Crear o editar un gos propi. | La fitxa queda vinculada al compte. | `/dogs` | Provar una imatge només si hi ha temps i disc disponible. |
| 7. Usuari | Crear un anunci d'adopció i enviar-ne una sol·licitud amb un altre compte. | La sol·licitud apareix al llistat de qui l'ha enviada i del propietari. | `/adoption-dogs/create`, `/adoption-requests/sent`, `/adoption-requests/received` | No es pot sol·licitar el propi anunci. |
| 8. Dues parts | Acceptar la sol·licitud i confirmar-la primer amb un compte i després amb l'altre. | Una confirmació la deixa en curs; dues la completen. | `/adoption-requests/received`, `/adoption-requests/sent` | No es pot confirmar per l'altra persona. |
| 9. Usuari | Afegir un comentari, un like, un favorit i una valoració admissible. | El component mostra l'estat i el recompte actualitzats. | Fitxa de gos, anunci o contingut | Requereix sessió. Valoració d'usuari només després d'adopció completada. |
| 10. Admin | Entrar com a administrador i editar un parc o centre veterinari. | Canvis disponibles a la fitxa pública. | `/admin/parks`, `/admin/veterinary-centers` | Un usuari normal no hi ha de tenir accés. |

Els esdeveniments no tenen inscripció ni comprovació d'assistència. Una valoració d'esdeveniment acabat és comunitària, no verificada.

## Captures per a l'entrega

Ja hi ha captures reals de la [portada](images/screenshots/home.png), el [llistat d'adopcions](images/screenshots/adoption-list.png), els [esdeveniments](images/screenshots/events.png) i el [mapa](images/screenshots/map.png). El [manual d'usuari](05-manual-usuari.md#captures-de-pantalla-existents) conté la resta de captures i indica quins rols i fluxos encara no hi són. Les imatges existents no substitueixen captures de mòbil ni una prova funcional del navegador.
