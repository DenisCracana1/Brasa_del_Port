# La Brasa del Port

Web del restaurant La Brasa del Port (fictici), feta amb Laravel 12 per al projecte final del mòdul 0613 (2n DAW, curs 2026-27).

Autor: Denis Cristian Cracana Cracana

Versió 1.0 (desembre 2026): web pública, usuaris i carta.

## Què fa

De moment hi ha tres tipus d'usuari:

- **Visitant**: veu la informació del restaurant i la carta, i es pot registrar.
- **Client**: a més, inicia i tanca sessió i pot canviar les seves dades (nom, cognoms, correu i telèfon).
- **Administrador**: té una zona privada a `/admin` on gestiona les categories i els plats de la carta, i els clients registrats (els pot consultar, editar i esborrar).

La pàgina de reserves de moment només és informativa. Les reserves en línia arribaran a la pròxima versió.

## Tecnologies

PHP 8.2 amb Laravel 12, Laravel Breeze (Blade) per al registre i el login, MySQL del XAMPP, i Tailwind amb Vite per als estils.

## Instal·lació

Cal tenir PHP 8.2 (amb l'extensió `zip` activada al `php.ini`), Composer, Node.js i XAMPP amb MySQL.

```bash
git clone https://github.com/el-teu-usuari/Brasa_del_Port.git
cd Brasa_del_Port
composer install
cp .env.example .env        # a PowerShell: copy .env.example .env
php artisan key:generate
php artisan storage:link    # perquè es vegin les fotos dels plats
npm install
npm run build
```

Per a la base de dades, cal crear una BD `restaurant` a phpMyAdmin (`utf8mb4_unicode_ci`) i després importar `database/sql/restaurant.sql`, o bé executar `php artisan migrate --seed`.

Per arrencar-la i que s'hi pugui entrar des d'altres màquines:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Configuració

Al `.env` he canviat el nom de l'aplicació, l'idioma (`APP_LOCALE=ca`) i la connexió a MySQL (`DB_DATABASE=restaurant`, usuari `root` sense contrasenya). A l'Isard, `APP_URL` és `http://192.168.10.175:8000`.

Les dades del restaurant (nom, tipus de cuina, adreça, horari, dia de tancament...) no són a la base de dades: són a `config/restaurant.php`, així es canvien des d'un sol lloc.

Màquina Isard: «Windows 11 - laravel - esc». La xarxa `campalans1` té la IP fixa 192.168.10.175 (/24) i `default` es queda per DHCP. He obert el port 8000 al tallafoc de Windows.

## Accés

- URL: http://192.168.10.175:8000
- Administrador: `admin@labrasa.test` / `Admin1234!`
- Client: `client@labrasa.test` / `Client1234!`

Són comptes de prova i totes les dades són inventades. Els usuaris els crea `UserSeeder` i la carta `MenuSeeder`.

## Base de dades

A més de les taules que porta Laravel:

- `users`: hi he afegit `surname`, `phone` i `role` (`client` o `admin`).
- `categories`: `name` (únic), `description` i `position` (l'ordre a la carta).
- `dishes`: `category_id`, `name`, `description`, `price`, `allergens` (text lliure) i `photo` (opcional).

Una categoria té molts plats. La clau forana `dishes.category_id` és `restrictOnDelete`, per tant no es pot esborrar una categoria que encara té plats; el controlador ho comprova abans i mostra un avís. Les fotos es guarden a `storage/app/public/dishes`.

## Permisos

Les rutes de `/admin` fan servir el middleware `auth` i un de propi, `admin` (`app/Http/Middleware/EnsureUserIsAdmin.php`), que retorna un 403 si l'usuari no és administrador. El rol no es pot triar al registre: tots els comptes nous són `client`.

Rutes principals: `/`, `/carta`, `/reserves`, `/register`, `/login` i `/profile`. A l'administració: `/admin`, `/admin/categories`, `/admin/dishes` i `/admin/clients`.

## Proves

Les he fet a mà al navegador i també amb `php artisan test`. Els tests de Breeze els he adaptat als camps nous i s'executen contra una BD a part, `restaurant_test`.

| Prova | Esperat | Resultat |
|---|---|---|
| Entrar a la web des d'una altra màquina de campalans1 | Surt la pàgina d'inici | Pendent |
| Registre amb totes les dades | Crea el client i entra al perfil | OK |
| Registre amb correu repetit o telèfon amb lletres | Errors de validació | OK |
| Login i logout | Funcionen | OK |
| Canviar cognoms i telèfon al perfil | Es guarden | OK |
| Visitant a `/admin` | Va al login | OK |
| Client a `/admin` | Error 403 | OK |
| Crear, editar i esborrar una categoria | Funciona | OK |
| Esborrar una categoria amb plats | No deixa i surt un avís | OK |
| Crear un plat amb foto | La foto surt a la carta | OK |
| Canviar i treure la foto d'un plat | La foto vella s'esborra | OK |
| Plat amb preu negatiu o un PDF com a foto | Error de validació | OK |
| Buscar, editar i esborrar un client | Funciona; l'admin no surt a la llista | OK |
| `php artisan test` | Tot en verd | OK (25 tests) |

## Pendent i errors coneguts

- Els missatges de validació surten en anglès; encara no he posat les traduccions al català.
- Les reserves en línia (taules, torns i disponibilitat) arribaran a la pròxima versió.
- La gestió de reserves per a l'administrador i l'API per a plataformes externes, més endavant.

## Ús de la IA

(Explica aquí, amb les teves paraules, per a què has fet servir la IA i quines parts has revisat o entès tu.)
