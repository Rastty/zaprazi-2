# Články vydávané bez nasazení šablony

1. Přidejte text jako `nazev.html` a k němu `release.json`:

```json
{"schema": 1, "action": "create_page", "slug": "adresa-clanku", "title": "Titulek článku",
 "file": "nazev.html", "sha256": "SHA-256 souboru", "reviewed_by": "kdo text schválil a kde"}
```

`action` je `create_page`, `update_page` nebo `update_post`. Úprava navíc potřebuje `id` a `current_sha256` současného textu ve WordPressu.

2. Pull request text zkontroluje. Sloučení do `main` ho jednou vydá a ověří na webu. Když kontrola neprojde, nový článek se vrátí mezi koncepty a upravený dostane původní text.

Stránky, které mají v šabloně vlastní soubor `page-adresa.php`, se takto měnit nedají. Partnerské odkazy sem nepatří, mají v šabloně vlastní ověřená místa.
