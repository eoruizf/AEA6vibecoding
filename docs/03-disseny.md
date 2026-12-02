# 03. Disseny de PawCare

## Arquitectura

PawCare és una aplicació Laravel MVC que respon a peticions web. Les rutes connecten els controladors amb models Eloquent i vistes Blade. El navegador carrega CSS i JavaScript compilats per Vite. El projecte no és una API REST ni una SPA.

```mermaid
flowchart LR
    Browser[Navegador] --> Routes[Rutes web]
    Routes --> Middleware[auth i admin]
    Middleware --> Controllers[Controladors]
    Controllers --> Policies[Policies]
    Controllers --> Models[Models Eloquent]
    Models --> DB[(SQLite per defecte)]
    Controllers --> Views[Vistes Blade]
    Views --> Browser
    Browser --> Vite[CSS i JavaScript de Vite]
    Vite --> Browser
    Browser --> OSM[Teseles d'OpenStreetMap]
```

### Organització del codi

| Carpeta | Responsabilitat |
|---|---|
| `app/Models` | Models, relacions i accessors Eloquent. |
| `app/Http/Controllers` | Peticions, validació, persistència i respostes. |
| `app/Policies` i `app/Http/Middleware` | Comprovacions d'autorització i accés d'administració. |
| `routes/web.php` | Rutes públiques, autenticades i d'administració. |
| `resources/views` | Pàgines i components Blade. |
| `resources/css`, `resources/js` | Estils i interaccions del navegador. |
| `database/migrations` | Esquema de dades. |
| `database/seeders`, `database/factories` | Dades de demostració i dades de proves. |
| `tests/Feature`, `tests/Unit` | Proves automatitzades. |

## Diagrama entitat-relació

El diagrama resumeix les entitats pròpies del projecte a partir de les migracions. Les taules de Laravel per a sessions, contrasenyes, cache i cues s'han omès per fer-lo més llegible.

```mermaid
erDiagram
    USERS ||--o{ DOGS : te
    USERS ||--o{ ADOPTION_DOGS : publica
    USERS ||--o{ EVENTS : organitza
    USERS ||--o{ ADOPTION_REQUESTS : envia
    ADOPTION_DOGS ||--o{ ADOPTION_REQUESTS : rep
    USERS ||--o{ COMMENTS : escriu
    USERS ||--o{ LIKES : crea
    USERS ||--o{ FAVORITES : desa
    USERS ||--o{ RATINGS : autor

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

    USERS ||--o{ RATINGS : objectiu
    EVENTS ||--o{ RATINGS : rep
    PARKS ||--o{ RATINGS : rep
    VETERINARY_CENTERS ||--o{ RATINGS : rep

    USERS {
        bigint id PK
        string name
        string email UK
        string role
        string photo
        string contact_phone
        string contact_email
    }
    DOGS {
        bigint id PK
        bigint user_id FK
        string name
        string breed
        string sex
        date date_of_birth
        json photos
    }
    ADOPTION_DOGS {
        bigint id PK
        bigint user_id FK
        string name
        string city
        string status
        json photos
    }
    ADOPTION_REQUESTS {
        bigint id PK
        bigint user_id FK
        bigint adoption_dog_id FK
        string status
        text message
        timestamp owner_confirmed_at
        timestamp applicant_confirmed_at
        timestamp completed_at
    }
    EVENTS {
        bigint id PK
        bigint user_id FK
        string title
        datetime starts_at
        datetime ends_at
        string status
    }
    PARKS {
        bigint id PK
        string name
        string city
        decimal latitude
        decimal longitude
    }
    VETERINARY_CENTERS {
        bigint id PK
        string name
        string city
        decimal latitude
        decimal longitude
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
    RATINGS {
        bigint id PK
        bigint rater_id FK
        string rateable_type
        bigint rateable_id
        unsignedTinyInteger score
        enum verification_type
    }
```

Les interaccions i les valoracions fan servir relacions polimòrfiques: el parell `*_type`/`*_id` identifica el contingut. Per això, les connexions dibuixades a `COMMENTS`, `LIKES`, `FAVORITES` i `RATINGS` són conceptuals i no són claus foranes convencionals cap a totes les taules. Les dues connexions entre `USERS` i `RATINGS` representen rols diferents, no camps duplicats: `autor` correspon a `rater_id` i `objectiu` és la relació polimòrfica quan la valoració es fa a un usuari. Les migracions creen claus foranes dels comentaris, likes i favorits al seu autor mitjançant `user_id`, i de les valoracions mitjançant `rater_id`. La valoració també té una restricció única per persona i element valorat.

Els comentaris, likes i favorits s'apliquen a `Dog`, `AdoptionDog`, `Event`, `Park` i `VeterinaryCenter`. Les valoracions s'apliquen a usuaris, esdeveniments, parcs i centres veterinaris. El valor `verification_type` s'estableix al servidor: `community` o `completed_adoption`.

### Relacions principals

- `User` té gossos, anuncis d'adopció, esdeveniments, sol·licituds, comentaris, likes, favorits i valoracions.
- `Dog`, `AdoptionDog` i `Event` pertanyen a un usuari.
- `AdoptionRequest` pertany a la persona sol·licitant i a l'anunci.
- `AdoptionDog` pot rebre diverses sol·licituds; una restricció evita repetir una sol·licitud de la mateixa persona al mateix anunci.
- `Comment`, `Like`, `Favorite` i `Rating` pertanyen a un autor i a un contingut polimòrfic.
- Les valoracions tenen com a objectiu `User`, `Event`, `Park` o `VeterinaryCenter`; els comentaris, likes i favorits també poden tenir com a objectiu `Dog` i `AdoptionDog`.

## Flux de sol·licitud d'adopció

```mermaid
stateDiagram-v2
    [*] --> pending: s'envia la sol·licitud
    pending --> accepted: el propietari accepta
    pending --> rejected: el propietari rebutja
    accepted --> accepted: confirma una part
    accepted --> completed: confirmen les dues parts
    completed --> [*]
```

Una sol·licitud només la poden veure les dues parts. El propietari de l'anunci la pot acceptar o rebutjar. L'adopció no es completa amb una sola confirmació; quan confirmen el propietari i la persona sol·licitant, s'actualitzen l'estat i la data de finalització. Aquesta relació és també el requisit per valorar l'altra persona.

## Rutes i operacions

Les 66 rutes de l'aplicació es troben a `routes/web.php`. El recompte s'ha obtingut amb `php artisan route:list --except-vendor`. Són rutes web de Laravel; no hi ha una API REST pròpia.

| Operació | Rutes principals | Accés |
|---|---|---|
| Portada | `GET /` | Públic |
| Autenticació | `GET/POST /login`, `GET/POST /register`, `POST /logout` | Visitant / autenticat per sortir |
| Panell i perfil | `GET /dashboard`, `GET/PUT /profile`, `GET /users/{user}` | Panell i edició autenticats; perfil públic |
| Gossos personals | `GET/POST /dogs`, `GET/PUT/PATCH/DELETE /dogs/{dog}` i formularis | Autenticat; les policies controlen la propietat |
| Anuncis d'adopció | `GET /adoption-dogs`, `GET /adoption-dogs/{adoption_dog}`; operacions de gestió i formularis | Consulta pública; canvis autenticats i autoritzats |
| Sol·licituds | `POST /adoption-dogs/{id}/requests`, `GET /adoption-requests/sent`, `GET /adoption-requests/received`, accions `accept`, `reject` i `confirm-completion` | Autenticat i limitat a les parts |
| Esdeveniments | `GET /events`, `GET /events/{event}`; operacions de gestió i formularis | Consulta pública; gestió autenticada i autoritzada |
| Parcs i centres | `GET /parks`, `GET /veterinary-centers` i les fitxes; CRUD sota `/admin` | Consulta pública; canvis d'admin |
| Interaccions | `POST /interact/{type}/{id}/like`, `/favorite`, `/comments`; `DELETE /comments/{comment}` | Autenticat |
| Valoracions | `POST /ratings/{type}/{id}`, `PATCH/DELETE /ratings/{rating}` | Autenticat i subjecte a política |
| Favorits | `GET /favorites` | Autenticat |
| Mapa | `GET /mapa` | Públic |
| Administració | CRUD d'usuaris, parcs i centres veterinari sota `/admin` | Només admin |

Per veure noms i mètodes exactes de cada ruta, executa `php artisan route:list --except-vendor`.

## Emmagatzematge d'imatges

Les imatges es guarden amb el disc `public`, a `storage/app/public`, i la base de dades desa rutes relatives. La URL pública es genera amb `Storage::disk('public')->url(...)`. A l'entorn local, `public/storage` apunta a `storage/app/public`; si no existeix, es crea amb `php artisan storage:link`. Els components Blade tenen fallbacks SVG per gossos, adopcions, esdeveniments, parcs, centres veterinaris i avatars.

## Notes de l'esquema

- SQLite és la connexió per defecte de l'exemple `.env`; el fitxer de base de dades és `database/database.sqlite`.
- La taula `adoption_requests` es crea a `2026_11_30_173725_create_adoption_requests_table.php`. La migració següent, `2026_11_30_173726_create_adoption_requests_table.php`, no modifica l'esquema; les marques de confirmació s'afegeixen a `2026_11_30_224216_add_completion_confirmations_to_adoption_requests_table.php`.
- Aquest diagrama mostra les entitats de PawCare i no pretén ser una còpia literal de totes les taules internes de Laravel.
