# Proposta inicial de PawCare

> Aquest document recull la proposta inicial del projecte, no una descripció de totes les funcions actuals. Durant el desenvolupament van canviar algunes tecnologies i es van afegir o concretar funcionalitats. Les idees de millora que apareixen més avall no formaven part de l'MVP inicial.

## 1. Presentació del projecte

PawCare es va plantejar com una aplicació web per a les persones que tenen gossos o que estan interessades en el seu benestar.

La idea era reunir en una mateixa plataforma informació sobre els gossos propis, els parcs per a gossos, els centres veterinaris i els gossos disponibles per adoptar. També es preveia una zona d'administració per mantenir la informació dels serveis i els anuncis d'adopció.

## 2. Justificació

Les persones que tenen gossos sovint han de consultar diferents pàgines per trobar llocs i serveis adequats per als seus animals. Poden necessitar informació sobre un parc, una clínica veterinària o un gos que busqui una nova família.

La proposta de PawCare volia agrupar aquesta informació en un mateix lloc i facilitar-ne la consulta i la gestió.

## 3. Objectius inicials

L'objectiu principal era desenvolupar una aplicació web senzilla per gestionar informació dels gossos i consultar serveis relacionats amb el seu benestar.

Els objectius concrets eren:

- Permetre el registre i l'inici de sessió.
- Permetre que cada persona gestioni el seu perfil.
- Permetre afegir, consultar, modificar i eliminar els gossos propis.
- Consultar parcs per a gossos i centres veterinaris.
- Consultar gossos disponibles per a l'adopció.
- Cercar parcs i centres per nom o localitat.
- Oferir una zona d'administració per mantenir la informació pública.
- Fer una aplicació intuïtiva i adaptable a mòbil i ordinador.

## 4. Funcionalitats previstes inicialment

Aquestes eren les funcions descrites per a la primera proposta:

### Registre i perfil

Les persones podrien crear un compte, iniciar sessió i tancar la sessió. Cada usuari tindria un perfil amb dades bàsiques, com ara el nom i el correu electrònic, que podria consultar i modificar.

### Gestió dels gossos propis

Les persones registrades podrien afegir un o més gossos al seu perfil i consultar-ne, modificar-ne o eliminar-ne les dades. Cada fitxa podria contenir:

- Nom, raça, edat i sexe.
- Pes.
- Fotografia.

Cada usuari només podria gestionar els seus propis gossos.

### Consulta de parcs

Els visitants i els usuaris podrien consultar parcs i cercar-los per nom o localitat. La fitxa prevista inclouria el nom, l'adreça o localitat, una descripció i, si n'hi hagués, una fotografia. L'administrador mantindria aquesta informació.

### Consulta de centres veterinaris

Els visitants i els usuaris podrien consultar centres veterinaris i cercar-los per nom o localitat. La fitxa podria incloure el nom, l'adreça o localitat, els serveis, el telèfon i, si estava disponible, el correu electrònic. L'administrador gestionaria les dades dels centres.

### Anuncis de gossos en adopció

Els visitants i els usuaris podrien consultar els gossos publicats i veure'n els detalls. Els anuncis previstos inclourien el nom, la raça, l'edat, el sexe, una fotografia, una descripció, l'estat de l'adopció i les dades de contacte de la persona o entitat responsable.

La proposta inicial preveia que les persones interessades contactessin directament amb la persona o entitat mitjançant el telèfon o el correu publicat. L'administrador crearia i mantindria els anuncis i n'actualitzaria l'estat.

En aquesta primera versió no es preveien sol·licituds d'adopció ni missatgeria interna.

### Zona d'administració

L'administrador podria consultar els usuaris registrats i gestionar els parcs, els centres veterinaris i els anuncis d'adopció. També podria afegir, modificar o eliminar informació i actualitzar l'estat dels gossos anunciats. L'accés a aquesta zona estaria restringit als administradors.

## 5. Tipus d'usuaris

La proposta distingia aquests perfils:

| Tipus | Ús previst |
|---|---|
| Visitant | Consultar la informació pública dels parcs, els centres veterinaris i els gossos en adopció. |
| Usuari registrat | Gestionar el perfil i els gossos propis, i consultar la informació pública. |
| Administrador | Consultar els usuaris i mantenir els directoris de serveis i els anuncis d'adopció. |

## 6. Tecnologies planificades

Les tecnologies plantejades inicialment eren:

| Tecnologia | Ús previst |
|---|---|
| Laravel i PHP | Desenvolupar la part del servidor i l'aplicació. |
| MySQL | Emmagatzemar les dades. |
| Blade | Crear les vistes. |
| HTML i CSS | Definir l'estructura i l'estil de les pàgines. |
| JavaScript | Afegir interaccions a la interfície. |
| Bootstrap | Adaptar el disseny a diferents dispositius. |
| Git i GitHub | Controlar els canvis i treballar en equip. |

Aquest era el pla inicial: no s'ha de confondre amb la configuració final. Per exemple, el projecte actual utilitza SQLite per defecte i ha incorporat altres tecnologies. Consulteu el [README](../README.md) i el [disseny actual](03-disseny.md) per veure la informació vigent.

## 7. Abast de la primera versió (MVP)

Per ajustar el projecte al temps disponible, l'MVP inicial se centraria en:

1. Registrar-se i iniciar sessió.
2. Gestionar el perfil d'usuari.
3. Crear, consultar, modificar i eliminar els gossos propis.
4. Consultar parcs per a gossos.
5. Consultar centres veterinaris.
6. Cercar parcs i centres per nom o localitat.
7. Consultar gossos disponibles per a l'adopció.
8. Gestionar els anuncis d'adopció des de l'administració.
9. Mantenir la informació dels serveis des de l'administració.

La proposta no incloïa en aquest MVP ni sol·licituds d'adopció ni missatgeria interna.

## 8. Possibles millores futures

La proposta original esmentava aquestes idees per a futures versions, segons el temps i les necessitats:

- Permetre als usuaris proposar nous parcs i centres veterinaris.
- Afegir un sistema de sol·licituds d'adopció.
- Permetre als usuaris proposar gossos per a l'adopció.
- Crear perfils per a criadors i ensinistradors.
- Crear una comunitat per compartir publicacions i fotografies.
- Afegir comentaris i «M'agrada» a les publicacions.
- Afegir un mapa interactiu amb la ubicació dels parcs.
- Calcular la distància entre l'usuari i els serveis.

Aquestes idees eren possibilitats, no compromisos de l'MVP. Algunes es van incorporar més endavant, com les sol·licituds d'adopció, els comentaris i «M'agrada» i el mapa. La proposta no descrivia el sistema actual de confirmació mútua de les adopcions. Tampoc esmentava els favorits, les valoracions ni els esdeveniments; aquestes funcions es van afegir durant el desenvolupament.

## 9. Resultat esperat

Al final del projecte s'esperava tenir una aplicació web funcional, intuïtiva i accessible des d'Internet, on es pogués gestionar la informació dels gossos i consultar parcs, centres veterinaris i gossos que necessitessin una nova llar.

El projecte també havia de servir per practicar Laravel, PHP, MySQL i el desenvolupament web, i per treballar de manera col·laborativa amb GitHub. Aquest resultat era l'objectiu de la proposta, no una afirmació sobre l'estat actual del desplegament.

## Autoria de la proposta

- **Oscar Ruiz Fernández** — `e.oruizf@ies-sabadell.cat`
- **Yassine Khabar** — `e.ykhabar@ies-sabadell.cat`
