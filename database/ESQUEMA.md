# Esquema de dades — RAS Football

**Autor:** Rasen Mediñà i Masdeu

Base MariaDB: `pt05_rasen_medina`. Totes les taules utilitzen InnoDB. Les relacions següents complementen l'SQL d'instal·lació, que conté tots els camps i restriccions.

```mermaid
erDiagram
    EQUIPS ||--o{ JUGADORS : pertany
    EQUIPS ||--o{ ENTRENADORS : dirigeix
    USERS o|--o{ ARTICLES : escriu
    USERS ||--o{ REMEMBER_TOKENS : recorda
    USERS ||--o| USER_SETTINGS : configura
    USERS ||--o{ SEARCH_HISTORY : cerca
    EQUIPS {
        int id PK
        varchar nom
        varchar ciutat
    }
    JUGADORS {
        int id PK
        varchar nom
        varchar cognoms
        varchar dni UK
        int dorsal
        varchar posicio
        int equip_id FK
    }
    ENTRENADORS {
        int id PK
        varchar nom
        varchar cognoms
        varchar dni UK
        int equip_id FK
    }
    USERS {
        int id PK
        varchar nickname UK
        varchar email UK
        text fullname
        varchar password
        mediumblob image_profile
        varchar image_mime
        tinyint admin
        tinyint blocked
        int auth_version
        enum social_provider
        varchar social_id
    }
    ARTICLES {
        int id PK
        varchar titol
        text cos
        int user_id FK
        datetime creat_at
    }
    REMEMBER_TOKENS {
        int id PK
        int user_id FK
        char token_hash UK
        datetime expires_at
        datetime created_at
    }
    USER_SETTINGS {
        int user_id PK,FK
        varchar ordre
        int per_pagina
    }
    SEARCH_HISTORY {
        int id PK
        int user_id FK
        varchar tipus
        varchar terme
        datetime creat_at
    }
    FEATURED_PROFILES {
        int id PK
        enum tipus
        varchar titol
        varchar imatge
        varchar alt_text
        text dades
        text descripcio
        varchar font_url
        varchar font_text
    }
```

- **Nou taules.** El catàleg editorial és independent del CRUD administratiu: no necessitem el DNI real d'una figura històrica per publicar-ne una fitxa.
- **1:N entre equips i esportistes.** Si un equip s'elimina, deixem `equip_id=NULL` a les seves fitxes administratives.
- **1:N entre users i articles.** Si s'elimina un compte, mantenim el text públic amb `user_id=NULL` (ON DELETE SET NULL). El text que contingui dades personals s'hauria de revisar abans de publicar-lo.
- **Tokens, preferències i historial:** ON DELETE CASCADE perquè són dades específiques d'un compte.
- `reset_token`, `reset_token_expiry` i `remember_me_token` són camps heretats conservats per compatibilitat. Els recordatoris actius estan a `remember_tokens`; la recuperació per correu encara no està habilitada.
- `auth_version` permet invalidar sessions existents quan canvia la contrasenya, el rol o l'estat del compte.
- `social_id` identifica un compte al proveïdor extern; l'índex únic combina proveïdor i identificador. Mai fusionem comptes només per correu.

Per veure l'esquema gràfic de la base real a phpMyAdmin, selecciona la BD i entra a **Dissenyador**. Comprova les claus foranes; les línies del diagrama corresponen a l'estructura SQL.
