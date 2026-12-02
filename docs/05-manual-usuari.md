# 05. Manual d'usuari

La interfície de PawCare es mostra en castellà d'Espanya. En aquesta guia s'indiquen els noms de les pàgines en català i, quan pot ajudar a trobar un botó, el text que apareix a l'aplicació entre cometes.

## Navegació segons el rol

La barra principal manté «Inicio», «Adopciones», «Eventos», «Parques», «Veterinarios» i «Mapa».

- **Visitants:** poden consultar aquestes seccions i veuen «Iniciar sesión» i «Crear cuenta».
- **Persones autenticades:** el desplegable «Mi PawCare» conté «Mi espacio» (el dashboard), «Mis perros», «Solicitudes enviadas» i «Favoritos». «Solicitudes recibidas» només apareix si la persona té almenys un anunci d'adopció.
- **Administradors:** a més de les opcions d'usuari, tenen el desplegable «Administración», amb accessos per gestionar usuaris, parcs i centres veterinaris. Les rutes d'administració continuen protegides pel servidor.

El menú del compte és la icona d'usuari. En obrir-lo es mostren el nom, l'avatar, el perfil públic, l'edició del perfil i el tancament de sessió. Les dades personals no apareixen al costat de la icona quan el menú està tancat.

## Abans d'entrar

Un visitant pot consultar la portada, els anuncis d'adopció, els esdeveniments, els parcs, els centres veterinaris, els perfils públics i el mapa. Per enviar sol·licituds o fer interaccions cal iniciar sessió.

Per crear un compte, obre «Crear cuenta» i omple el formulari. Per entrar, fes servir «Iniciar sesión». Per sortir, obre el menú de compte i selecciona «Cerrar sesión».

## Perfil personal

Quan has iniciat sessió, el menú superior mostra una icona d'usuari. En obrir-la, hi trobaràs el teu nom, l'avatar, «Mi perfil público», «Editar perfil» i «Cerrar sesión». La gestió d'administració apareix en un desplegable separat i només per als administradors.

Des de l'edició del perfil pots actualitzar les dades de contacte i la fotografia. La pàgina pública mostra la informació que l'aplicació presenta com a pública; no hi publiquis dades que no vulguis compartir.

## Els meus gossos

1. Obre «Mi PawCare» i selecciona «Mis perros».
2. Fes servir «Añadir perro» per crear una fitxa.
3. Omple les dades i, si vols, selecciona una fotografia.
4. Desa els canvis. A la fitxa pots consultar, editar o eliminar el gos.

Els usuaris només poden gestionar els seus propis gossos. L'administrador també té permisos segons les policies.

## Adopcions i sol·licituds

### Publicar un gos

1. Inicia sessió i obre la zona d'adopcions.
2. Tria «Publicar para adopción».
3. Afegeix les dades del gos i les condicions d'adopció.
4. Desa l'anunci. Es mostrarà a la consulta pública.

### Enviar una sol·licitud

1. Obre la fitxa d'un gos amb estat disponible.
2. Envia la sol·licitud amb el formulari de la fitxa.
3. Consulta el seu estat a «Mi PawCare» > «Solicitudes enviadas».

No es pot sol·licitar el propi anunci ni duplicar una sol·licitud per al mateix anunci. El propietari consulta les sol·licituds rebudes i pot acceptar-ne o rebutjar-ne una.

Si has publicat almenys un anunci, trobaràs les sol·licituds que t'han enviat a «Mi PawCare» > «Solicitudes recibidas».

### Completar l'adopció

Després que el propietari accepti la sol·licitud, tant el propietari com la persona sol·licitant han de confirmar que l'adopció s'ha fet. La primera confirmació no la completa. Quan confirma també l'altra part, l'estat passa a completat i s'habilita la valoració entre aquestes dues persones.

## Esdeveniments

Obre «Eventos» per consultar el llistat i les fitxes. Una persona autenticada pot crear, editar o esborrar els seus esdeveniments. No hi ha inscripcions ni check-in d'assistència: `max_attendees`, si s'ha informat, és només una dada descriptiva.

Un esdeveniment es pot valorar quan ja ha acabat i no està cancel·lat. L'organitzador no pot valorar el seu propi esdeveniment. La valoració s'etiqueta com a comunitària, no com a assistència verificada.

## Parcs i centres veterinaris

Els directoris de «Parques» i «Veterinarios» es poden consultar sense compte. Cada fitxa pot mostrar adreça, dades de contacte, horari, serveis, ubicació i valoracions.

Les operacions de crear, editar i eliminar parcs o centres veterinaris estan reservades al rol d'administrador.

## Comentaris, «M'agrada» i favorits

En una fitxa de gos, anunci, esdeveniment, parc o centre veterinari, les persones autenticades poden:

- Escriure un comentari.
- Activar o desactivar «Me gusta».
- Afegir o treure el contingut de «Favoritos».

Quan JavaScript està disponible, aquestes accions actualitzen el component sense recarregar tota la pàgina. El servidor continua aplicant l'autenticació, la validació i els permisos.

## Valoracions

- **Parcs i centres veterinaris:** les valoracions són comunitàries.
- **Esdeveniments:** es poden valorar quan han acabat i no estan cancel·lats; qui l'ha organitzat no el pot valorar.
- **Persones usuàries:** només poden valorar-se mútuament després d'una adopció completada i confirmada per totes dues parts.

La puntuació és d'1 a 5 estrelles, amb un comentari opcional. Cada persona pot editar o eliminar la seva valoració. No hi ha un sistema de verificació de visites a centres ni d'assistència a esdeveniments.

## Mapa

Obre «Mapa». Pots filtrar els marcadors per veure parcs o centres veterinaris. En seleccionar un marcador, el popup mostra dades i un enllaç a la fitxa quan n'hi ha. El mapa necessita Internet per carregar les teseles d'OpenStreetMap.

## Funcions d'administració

Amb una sessió d'administrador, obre el desplegable separat «Administración». Permet arribar a la gestió de comptes, parcs i centres veterinaris. El menú del compte continua reservat al perfil, l'edició i el tancament de sessió. Si una persona amb rol normal prova d'obrir les rutes protegides, l'aplicació denega l'accés.

## Comptes de demostració

Les credencials següents es defineixen a `database/seeders/UserSeeder.php`. Només s'han d'utilitzar en una base local amb dades de demostració.

| Rol | Correu |
|---|---|
| Administrador | `admin@pawcare.demo` |
| Usuari | `user@pawcare.demo` |
| Usuaris secundaris | `laia.martinez@example.com` i les altres adreces de `UserSeeder` |

Les contrasenyes de demostració es defineixen a `database/seeders/UserSeeder.php`. No les copiem en aquesta documentació; feu servir aquests comptes només en una base local i no reutilitzeu les credencials en cap servei real.

## Captures de pantalla existents

Les captures reals estan desades a `docs/images/screenshots/`. Les rutes següents són relatives a aquest document i fan servir els noms exactes dels fitxers.

### Accés i portada

![Portada i navegació principal](images/screenshots/home.png)

![Formulari d'inici de sessió](images/screenshots/login.png)

![Formulari de registre](images/screenshots/register.png)

### Gossos propis i perfil públic

![Llistat de gossos de l'usuari](images/screenshots/my-dogs.png)

![Perfil públic amb les dades resumides i l'estat sense gossos registrats](images/screenshots/user-profile.png)

![Perfil públic de Laia Martínez amb dos gossos registrats; tot i el nom, aquest fitxer no mostra una pantalla d'administració](images/screenshots/admin-users.png)

![Historial d'adopcions del perfil públic](images/screenshots/user-profile-2.png)

![Secció de valoracions del perfil públic](images/screenshots/user-profile-3.png)

`user-profile-1.png` és idèntic a `user-profile.png`, per això no es duplica aquí.

### Adopcions i sol·licituds

![Llistat d'anuncis d'adopció amb filtres i targetes de gossos](images/screenshots/adoption-list.png)

![Fitxa d'adopció: capçalera, nom, estat i fotografia del gos](images/screenshots/adoption-detail-1.png)

![Fitxa d'adopció: descripció i taula de característiques, requisits i contacte](images/screenshots/adoption-detail-2.png)

![Fitxa d'adopció: formulari per enviar una sol·licitud i zona de comentaris](images/screenshots/adoption-detail-3.png)

![Llistat de sol·licituds d'adopció enviades i els seus estats](images/screenshots/adoption-request-1.png)

![Llistat de sol·licituds d'adopció rebudes](images/screenshots/adoption-requests-received.png)

### Esdeveniments i serveis

![Llistat d'esdeveniments, filtres i targetes](images/screenshots/events.png)

![Llistat de parcs amb filtres i serveis](images/screenshots/parks.png)

![Llistat de centres veterinaris amb filtres i serveis](images/screenshots/veterinary-centers.png)

![Detall d'un parc](images/screenshots/park-detail.png)

![Detall d'un centre veterinari](images/screenshots/veterinary-center-detail.png)

![Mapa amb filtres i un popup d'un centre veterinari](images/screenshots/map.png)

### Espai personal i administració

![Llista de favorits](images/screenshots/favorites.png)

![Formulari d'edició del perfil](images/screenshots/profile-edi.png)

![Llistat de comptes de la pantalla d'administració](images/screenshots/admin-users-list.png)

![Gestió de parcs: llistat](images/screenshots/admin-parks-management-1.png)

![Gestió de parcs: detall amb accions d'administració](images/screenshots/admin-parks-management-2.png)

![Gestió de centres veterinaris: llistat](images/screenshots/admin-veterinary-managemen.png)

![Gestió de centres veterinaris: detall](images/screenshots/admin-veterinary-managemen-2.png)

### Vista mòbil

![Portada en mòbil](images/screenshots/mobile-home.png)

`mobile-navigation.png` és una captura existent del menú mòbil anterior, amb els enllaços personals en una fila plana. No representa l'agrupació actual per rols. No s'ha modificat ni substituït cap imatge i no cal fer captures addicionals per aquesta actualització documental.

## Nota sobre les captures

Les captures són reals i els enllaços d'aquest manual fan servir els noms dels fitxers existents a `docs/images/screenshots/`. Algunes imatges encara mostren la capçalera anterior; el text d'aquesta guia descriu la navegació actual. La navegació responsive actual s'ha comprovat manualment en escriptori, tauleta i mòbil.
