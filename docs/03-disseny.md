# 03. Disseny de PawCare

## 1. Introducció

PawCare és una aplicació web desenvolupada amb Laravel que permet gestionar informació relacionada amb els gossos, les adopcions, els esdeveniments, els parcs i els centres veterinaris.

L'aplicació segueix una arquitectura basada en el patró MVC (Model-View-Controller), que separa les dades, la lògica de negoci i la presentació de la informació.

## 2. Arquitectura de l'aplicació

L'aplicació està desenvolupada seguint l'arquitectura MVC de Laravel.

Els principals components són:

- **Models:** representen les entitats de l'aplicació i gestionen la interacció amb la base de dades.
- **Views:** són les plantilles Blade encarregades de mostrar la informació a l'usuari.
- **Controllers:** gestionen les peticions, executen la lògica corresponent i retornen les vistes o respostes.
- **Routes:** defineixen les URL disponibles i connecten les peticions amb els controladors.
- **Middleware:** controla l'accés a les funcionalitats segons l'estat d'autenticació i els permisos de l'usuari.
- **Migrations:** defineixen l'estructura de les taules de la base de dades.
- **Seeders:** permeten inserir dades inicials i dades de demostració.

### Esquema general

```mermaid
flowchart TD
    A[Usuari / Navegador] --> B[Rutes web]
    B --> C[Middleware]
    C --> D[Controladors]
    D --> E[Models]
    E --> F[(Base de dades MySQL)]
    D --> G[Vistes Blade]
    G --> A
```

## 3. Tecnologies utilitzades

| Tecnologia | Funció |
|---|---|
| PHP | Llenguatge del backend |
| Laravel | Framework principal |
| MySQL | Gestió de la base de dades |
| Blade | Motor de plantilles |
| HTML5 | Estructura de les pàgines |
| CSS3 | Estils de la interfície |
| Bootstrap | Disseny responsive i components visuals |
| JavaScript | Funcionalitats del frontend |
| Git | Control de versions |
| GitHub | Repositori i treball col·laboratiu |

## 4. Organització del projecte

L'estructura principal del projecte segueix l'organització estàndard de Laravel.

| Directori | Contingut |
|---|---|
| `app/Models/` | Models de les entitats |
| `app/Http/Controllers/` | Controladors de l'aplicació |
| `app/Policies/` | Polítiques d'autorització |
| `database/migrations/` | Migracions de la base de dades |
| `database/seeders/` | Seeders amb dades inicials |
| `resources/views/` | Vistes Blade |
| `public/` | Fitxers públics, CSS i recursos |
| `routes/web.php` | Definició de les rutes web |

## 5. Mòduls funcionals

PawCare està dividida en diferents mòduls:

### 5.1. Usuaris i autenticació

Permet registrar-se, iniciar i tancar sessió i gestionar el perfil personal.

Les funcionalitats privades estan protegides mitjançant el middleware d'autenticació.

### 5.2. Gestió de gossos

Permet als usuaris gestionar els seus gossos mitjançant les operacions CRUD:

- Crear gossos.
- Consultar gossos.
- Modificar-ne la informació.
- Eliminar gossos.

Els gossos estan associats als seus propietaris.

### 5.3. Adopcions

Permet consultar els gossos disponibles per adoptar i visualitzar-ne la informació.

Els usuaris autenticats poden gestionar les publicacions d'adopció segons els permisos establerts.

### 5.4. Esdeveniments

Permet consultar els esdeveniments disponibles i accedir a les seves fitxes informatives.

Els usuaris autenticats poden gestionar esdeveniments.

### 5.5. Parcs

Permet consultar informació sobre els parcs disponibles.

La gestió administrativa dels parcs està restringida als usuaris amb permisos d'administració.

### 5.6. Centres veterinaris

Permet consultar informació sobre centres veterinaris.

La gestió administrativa dels centres veterinaris està restringida als administradors.

### 5.7. Interaccions socials

L'aplicació incorpora diferents funcionalitats d'interacció:

- Likes.
- Comentaris.
- Favorits.

Els usuaris autenticats poden interactuar amb els continguts disponibles.

### 5.8. Administració

Els administradors disposen de funcionalitats específiques per gestionar usuaris i determinats continguts de l'aplicació.

## 6. Control d'accés i permisos

L'accés a les funcionalitats es controla mitjançant middleware i polítiques d'autorització.

Els principals tipus d'accés són:

- **Visitants:** poden consultar les seccions públiques i registrar-se o iniciar sessió.
- **Usuaris autenticats:** poden gestionar el seu perfil, els seus gossos i les funcionalitats privades.
- **Administradors:** poden accedir a les funcionalitats específiques d'administració.

## 7. Rutes principals

Les rutes web es defineixen al fitxer `routes/web.php`.

| Mòdul | Ruta | Accés |
|---|---|---|
| Inici | `/` | Públic |
| Inici de sessió | `/login` | Visitants |
| Registre | `/register` | Visitants |
| Dashboard | `/dashboard` | Autenticat |
| Perfil | `/profile` | Autenticat |
| Gossos | `/dogs` | Autenticat |
| Adopcions | `/adoption-dogs` | Públic (consulta) |
| Esdeveniments | `/events` | Públic (consulta) |
| Parcs | `/parks` | Públic (consulta) |
| Centres veterinaris | `/veterinary-centers` | Públic (consulta) |
| Favorits | `/favorites` | Autenticat |
| Administració d'usuaris | `/admin/users` | Administrador |
| Administració de parcs | `/admin/parks` | Administrador |
| Administració de centres veterinaris | `/admin/veterinary-centers` | Administrador |

Les operacions de creació, modificació i eliminació de determinats recursos estan restringides als usuaris autenticats o administradors, segons el mòdul.

## 8. Base de dades i diagrama entitat-relació

PawCare utilitza MySQL com a sistema gestor de bases de dades. L'estructura s'organitza en diferents taules que emmagatzemen la informació dels usuaris, els gossos, les adopcions, els esdeveniments i les interaccions socials.

Les taules es creen i s'actualitzen mitjançant les migracions de Laravel.

### 8.1. Taules principals

| Taula | Descripció |
|---|---|
| `users` | Emmagatzema els usuaris registrats i les seves dades de perfil. |
| `dogs` | Emmagatzema els gossos associats als usuaris. |
| `adoption_dogs` | Conté les publicacions de gossos disponibles per adoptar. |
| `events` | Emmagatzema els esdeveniments i la informació dels seus organitzadors. |
| `parks` | Conté informació dels parcs per a gossos. |
| `veterinary_centers` | Emmagatzema informació dels centres veterinaris. |
| `comments` | Emmagatzema els comentaris dels usuaris. |
| `likes` | Registra els likes dels usuaris sobre diferents continguts. |
| `favorites` | Registra els continguts marcats com a favorits pels usuaris. |

### 8.2. Relacions entre les taules

Les relacions entre els models de PawCare es gestionen mitjançant Eloquent ORM de Laravel.

Les principals relacions són:

**Relacions dels usuaris:**
- Un usuari pot tenir diversos gossos (`User` → `Dog`).
- Un usuari pot publicar diverses fitxes d'adopció (`User` → `AdoptionDog`).
- Un usuari pot organitzar diversos esdeveniments (`User` → `Event`).
- Un usuari pot escriure diversos comentaris (`User` → `Comment`).
- Un usuari pot donar diversos likes (`User` → `Like`).
- Un usuari pot guardar diversos favorits (`User` → `Favorite`).

**Relacions polimòrfiques:**

Els models `Dog`, `AdoptionDog`, `Event`, `Park` i `VeterinaryCenter` utilitzen el trait `HasInteractions`, que proporciona tres relacions polimòrfiques:

- `likes()`: permet associar likes a diferents tipus de contingut.
- `comments()`: permet associar comentaris a diferents tipus de contingut.
- `favorites()`: permet associar favorits a diferents tipus de contingut.

Aquest sistema permet reutilitzar la mateixa estructura d'interaccions per a diferents models sense haver de crear taules independents per a cada tipus de contingut.

### 8.3. Diagrama entitat-relació

El diagrama següent representa les relacions entre els usuaris, els continguts i les interaccions socials de PawCare.

```mermaid
erDiagram
    USERS ||--o{ DOGS : te
    USERS ||--o{ ADOPTION_DOGS : publica
    USERS ||--o{ EVENTS : organitza

    USERS ||--o{ COMMENTS : escriu
    USERS ||--o{ LIKES : dona
    USERS ||--o{ FAVORITES : guarda

    DOGS ||--o{ COMMENTS : rep
    DOGS ||--o{ LIKES : rep
    DOGS ||--o{ FAVORITES : rep

    ADOPTION_DOGS ||--o{ COMMENTS : rep
    ADOPTION_DOGS ||--o{ LIKES : rep
    ADOPTION_DOGS ||--o{ FAVORITES : rep

    EVENTS ||--o{ COMMENTS : rep
    EVENTS ||--o{ LIKES : rep
    EVENTS ||--o{ FAVORITES : rep

    PARKS ||--o{ COMMENTS : rep
    PARKS ||--o{ LIKES : rep
    PARKS ||--o{ FAVORITES : rep

    VETERINARY_CENTERS ||--o{ COMMENTS : rep
    VETERINARY_CENTERS ||--o{ LIKES : rep
    VETERINARY_CENTERS ||--o{ FAVORITES : rep

    USERS {
        bigint id PK
        string name
        string email
        string role
    }

    DOGS {
        bigint id PK
        bigint user_id FK
        string name
        string breed
    }

    ADOPTION_DOGS {
        bigint id PK
        bigint user_id FK
        string name
        string breed
        string status
    }

    EVENTS {
        bigint id PK
        bigint user_id FK
        string title
        datetime starts_at
        string city
    }

    PARKS {
        bigint id PK
        string name
        string address
        string city
    }

    VETERINARY_CENTERS {
        bigint id PK
        string name
        string address
        string city
    }

    COMMENTS {
        bigint id PK
        bigint user_id FK
        string commentable_type
        bigint commentable_id
        text body
    }

    LIKES {
        bigint id PK
        bigint user_id FK
        string likeable_type
        bigint likeable_id
    }

    FAVORITES {
        bigint id PK
        bigint user_id FK
        string favoritable_type
        bigint favoritable_id
    }
```

**Important:** les relacions entre `COMMENTS`, `LIKES`, `FAVORITES` i els diferents continguts són polimòrfiques. Les línies del diagrama són una representació conceptual de les relacions Eloquent i no indiquen claus foranes convencionals cap a cadascuna de les taules de contingut.

### 8.4. Gestió de les interaccions

El trait `HasInteractions` centralitza la gestió de les interaccions socials.

Aquest trait permet:
- Consultar els likes, comentaris i favorits d'un contingut.
- Comprovar si un usuari ha donat like o ha guardat un contingut com a favorit.
- Afegir o retirar likes.
- Afegir o retirar favorits.
- Consultar comptadors d'interaccions.

També incorpora un mecanisme d'eliminació de les interaccions associades quan s'elimina un model que utilitza aquest trait.

D'aquesta manera, PawCare reutilitza la mateixa lògica per a diferents tipus de contingut i evita duplicar codi.


## 9. Documentació de l'API

PawCare utilitza principalment rutes web de Laravel definides a `routes/web.php`, que connecten les peticions del navegador amb els controladors i les vistes Blade.

No es documenta una API REST independent en aquesta versió del projecte.

## 10. Conclusions

L'arquitectura de PawCare permet separar les diferents responsabilitats de l'aplicació i facilita el manteniment i l'ampliació de les funcionalitats.

L'ús de Laravel, MySQL i el patró MVC proporciona una estructura organitzada per gestionar els usuaris, els gossos i la resta de continguts de la plataforma.