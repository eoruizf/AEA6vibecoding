
> **Nota de vigència:** esborrany inicial del model de dades, no esquema actual de producció. El codi i les migracions són la font de veritat; consulteu [`arquitectura-tecnica.md`](./arquitectura-tecnica.md).

user laravel table
profiel	id, name,phone, email, password, role,contact_phone, contact_email
dogs	id, user_id, name, breed, age, sex, weight, list_url_photos
parks	id, name,City, address, description, list_url_photos,locality, XGPS ,YGPS
veterinary_centers	id, name, address, services, phone, email, locality, XGPS ,YGPS
adoption_dogs	id, owner_id, profiel_id, description, status
reactions ( id + table + Like + Comments + vu)
post  (id + description + title + list_url_photos)
