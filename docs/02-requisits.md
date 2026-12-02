# 02. Requisits actuals

Aquest document descriu el comportament que es pot comprovar al codi i a les rutes actuals. Els rols són els valors `user` i `admin` del model `User`; no hi ha un rol separat de refugis, veterinari o organitzador.

## Tipus d'usuari, rols i permisos

| Tipus | Permisos principals |
|---|---|
| Visitant | Veure la portada, anuncis i detalls públics, esdeveniments, parcs, centres veterinaris, perfils públics i mapa. Pot registrar-se o iniciar sessió. No pot enviar interaccions. |
| Usuari autenticat (`user`) | Editar el seu perfil; gestionar els seus gossos, anuncis d'adopció i esdeveniments; enviar i gestionar les sol·licituds que li corresponen; comentar, donar «M'agrada», guardar favorits i valorar quan compleix les condicions. |
| Administrador (`admin`) | Fer les accions d'un usuari i accedir a les operacions d'administració de comptes, parcs i centres veterinaris. Les policies també permeten a l'administrador gestionar gossos, anuncis i esdeveniments. |

Les rutes d'administració passen pel middleware `admin`. Les accions sobre gossos, anuncis, esdeveniments, comentaris i valoracions també tenen comprovacions d'autorització. Les lectures públiques de directoris no donen permís per modificar-los.

## Requisits funcionals

| ID | Requisit |
|---|---|
| RF-01 | El sistema ha de permetre registrar un compte, iniciar sessió i tancar-la. El rol d'un compte nou s'assigna al servidor com a `user`. |
| RF-02 | Una persona autenticada ha de poder editar el seu perfil i la seva fotografia. |
| RF-03 | Una persona autenticada ha de poder crear, veure, editar i eliminar els seus gossos. |
| RF-04 | Els anuncis d'adopció han de ser visibles públicament i els seus propietaris han de poder gestionar-los. |
| RF-05 | Una persona autenticada no pot demanar l'adopció del seu propi anunci ni enviar dues sol·licituds al mateix anunci. |
| RF-06 | Només el propietari de l'anunci pot acceptar o rebutjar les sol·licituds rebudes. Només les parts de la sol·licitud poden veure-la. |
| RF-07 | Una adopció només queda completada quan tant el propietari com la persona sol·licitant l'han confirmada. |
| RF-08 | Els esdeveniments són públics per consultar. Una persona autenticada pot gestionar els que ha creat. |
| RF-09 | Els parcs i centres veterinaris es poden consultar públicament; només un administrador els pot crear, editar o eliminar. |
| RF-10 | El mapa ha de mostrar parcs i centres veterinaris que tinguin coordenades. |
| RF-11 | Els usuaris autenticats poden comentar, donar «M'agrada» i afegir o treure favorits dels cinc tipus de contingut compatibles. |
| RF-12 | Es pot valorar un parc o centre veterinari de manera comunitària. Un esdeveniment només es pot valorar quan ha acabat, no està cancel·lat i no és de l'organitzador. |
| RF-13 | Només es pot valorar un altre usuari si hi ha una adopció completada i confirmada per totes dues parts. |
| RF-14 | Una persona pot crear i eliminar comentaris, però no editar-los; també pot gestionar les seves valoracions d'acord amb les polítiques d'autorització. |
| RF-15 | Les imatges carregades es guarden al disc públic amb una ruta relativa; les vistes disposen d'imatges de substitució contextuals. |

## Requisits no funcionals

- **Interfície:** la interfície visible és en castellà d'Espanya (`es`), mentre que aquests documents són en català.
- **Arquitectura:** aplicació Laravel MVC amb rutes web i vistes Blade. No s'ha trobat una API REST pròpia ni és una SPA.
- **Persistència:** SQLite és el valor per defecte de l'entorn local; `config/database.php` també defineix connexions per a altres motors.
- **Seguretat:** les rutes privades requereixen autenticació, les d'administració també requereixen el rol admin, i els formularis web utilitzen CSRF. Les dades dels formularis es validen als controladors.
- **Fitxers:** les càrregues passen per validació d'imatges i es guarden al disc `public`. Per servir-les localment cal `public/storage`.
- **Compatibilitat:** els recursos frontend es compilen amb Vite. El CSS inclou ajustos responsive, però no s'ha executat una prova completa en tots els navegadors i dispositius.
- **Manteniment:** les proves automatitzades s'executen amb PHPUnit i utilitzen SQLite en memòria.

## Històries d'usuari

1. **Com a visitant**, vull veure els anuncis i serveis abans de crear un compte, per decidir si PawCare em pot ajudar.
2. **Com a persona usuària**, vull guardar les dades del meu gos, per tenir-les en una fitxa.
3. **Com a persona interessada en una adopció**, vull enviar una sol·licitud i consultar-ne l'estat.
4. **Com a propietari d'un anunci**, vull revisar les sol·licituds i confirmar l'adopció quan s'hagi fet.
5. **Com a part d'una adopció**, vull confirmar el lliurament perquè el sistema no la marqui com a completada abans que l'altra part.
6. **Com a membre de la comunitat**, vull comentar, donar «M'agrada», guardar favorits i publicar valoracions quan compleixi les condicions.
7. **Com a administrador**, vull mantenir els comptes, parcs i centres veterinaris perquè la informació pública es pugui actualitzar.

## Criteris d'acceptació verificables

| Criteri | Comprovació |
|---|---|
| Una persona no autenticada no envia una sol·licitud d'adopció. | Prova `test_guest_cannot_send_request`. |
| No es permet una sol·licitud duplicada ni una petició al propi anunci. | `test_duplicate_request_is_blocked` i `test_owner_cannot_request_own_dog`. |
| Una sola confirmació no completa l'adopció; dues confirmacions sí. | `test_adoption_is_completed_only_after_both_parties_confirm`. |
| Un esdeveniment en curs, futur o cancel·lat no admet valoració. | Proves corresponents de `RatingControllerTest`. |
| Les valoracions d'usuari requereixen una adopció completada entre les dues persones. | `test_users_can_review_each_other_only_after_a_fully_confirmed_adoption`. |
| La resposta asíncrona de likes i favorits reflecteix l'estat i el recompte persistits. | Proves JSON de `AsyncInteractionResponseTest`. |
| Una imatge invàlida o massa gran no es desa; les imatges i els valors de substitució es renderitzen amb una URL pública. | Proves de `ImageLifecycleTest`. |
| Una persona no autenticada pot consultar el mapa i el contingut del mapa s'escapa abans d'inserir-se en JSON. | Proves de `MapPageTest`. |

Les proves citades són proves del codi, no una prova manual completa de totes les pàgines.
