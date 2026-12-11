# FreshCart

Jednoduchá webová aplikace pro prohlížení nabídky potravin. FreshCart vzniká jako školní projekt po jednotlivých fázích.

> **Stav projektu:** Aplikace je stále ve vývoji a slouží pouze jako školní simulace určená pro spuštění na `localhost`. Není připravená ani přizpůsobená pro reálné nasazení nebo veřejný produkční provoz.

## Funkce

- Přehled dostupných produktů a jejich cen
- Dodavatelé mohou k produktům přidat obrázek (miniaturu) ve formátu JPG, PNG nebo WebP (max. 2 MB)
- Registrace a přihlášení uživatelů
- Registrace dodavatelů s následným schválením administrátorem
- Administrace uživatelů a správa schválení dodavatelů
- Superadmin: vytváření a odebírání účtů, změna rolí a reset hesel

## Požadavky

- Lokální webový server s PHP a rozšířeními **PDO MySQL** a **mbstring** (například Apache)
- Lokální MySQL nebo MariaDB server

## Lokální instalace a spuštění

1. Spusťte lokální webový server a MySQL nebo MariaDB.
2. Umístěte soubory projektu do kořenové složky webového serveru.
3. Zajistěte, aby složka `uploads/` byla zapisovatelná pro uživatele webového serveru. Na systémech s uživatelem `www-data` spusťte z kořenové složky projektu:

   ```bash
   sudo chgrp www-data uploads && sudo chmod 775 uploads
   ```

4. Naimportujte `database/install.sql` do databáze. Například z příkazové řádky:

   ```bash
   mysql -u root -p < database/install.sql
   ```

   Skript vytvoří databázi, databázového uživatele, tabulky a ukázkové uživatele a produkty.
5. Pokud vaše lokální databáze používá jiné přihlašovací údaje, upravte je v `src/Core/Database.php`.
6. Otevřete aplikaci na lokální adrese nakonfigurované ve vašem webovém serveru, obvykle `http://localhost`.

> **Upozornění:** `database/install.sql` před vytvořením tabulek maže stávající tabulky `products` a `users` ve vybrané databázi. Opětovný import proto odstraní jejich dosavadní obsah.

Instalační skript vytvoří samostatné ukázkové účty administrátora a superadministrátora. Superadmin může spravovat všechny role, ale nelze odebrat poslední účet superadmina ani změnit vlastní roli. Odebrání uživatele odstraní také související objednávky a produkty. Reset hesla zneplatní jeho ostatní přihlášení.

### Spuštění na Ubuntu wsl

Skript předpokládá, že jsou v Ubuntu/WSL již nainstalované Apache 2 a MariaDB a že jsou dostupné služby `apache2` a `mariadb`. Samotné balíčky neinstaluje; pouze spustí služby a naimportuje databázi.

Z kořenové složky projektu spusťte:

```bash
bash start-server.sh
```

Skript spustí Apache a MariaDB, vypíše adresy serverů a naimportuje `database/install.sql`. Aplikace bude dostupná na `http://localhost/freshcart/` a databáze na `localhost:3306`. Import SQL při každém spuštění znovu vytvoří tabulky a smaže jejich dosavadní obsah.

## Ukázkové účty

| Role | E-mail | Heslo |
|---|---|---|
| Administrátor | `admin@freshcart.test` | `admin123` |
| Superadmin | `superadmin@freshcart.test` | `admin123` |
| Dodavatel | `dodavatel@freshcart.test` | `dodavatel123` |
| Konzument | `konzument@freshcart.test` | `konzument123` |

Hesla jsou v databázi uložená jako bcrypt hashe. Jde o ukázkové účty; před zveřejněním aplikace změňte nebo odstraňte jejich hesla.

## Struktura projektu

```text
database/   instalační SQL skript
src/
  Controllers/  obsluha stránek a akcí
  Core/         směrování, přihlášení, databáze a vykreslování
  Models/       práce s uživateli a produkty
views/      šablony stránek
assets/     statické soubory
index.php   vstupní bod aplikace
```

## Dostupné stránky

| Stránka | Adresa | Přístup |
|---|---|---|
| Produkty | `?page=home` | Veřejná |
| O nás | `?page=about` | Veřejná |
| Registrace | `?page=register` | Nepřihlášení |
| Přihlášení | `?page=login` | Nepřihlášení |
| Správa uživatelů | `?page=admin` | Administrátor |
| Správa superadmina | `?page=superadmin` | Superadmin |
