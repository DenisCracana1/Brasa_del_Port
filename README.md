# La Brasa del Port

Web del restaurant La Brasa del Port (fictici), feta amb Laravel 12 per al projecte final del mòdul 0613 (2n DAW, curs 2026-27).

Autor: Denis Cristian Cracana Cracana

Versió 2.0 (gener 2027): taules, torns i reserves en línia.

## Què fa

Hi ha tres tipus d'usuari:

- **Visitant**: veu la informació del restaurant i la carta, es pot registrar i pot **reservar taula** posant les seves dades (nom, cognoms, correu i telèfon).
- **Client**: a més, inicia i tanca sessió, pot canviar les seves dades i reserva amb les dades del seu perfil. A «Les meves reserves» veu les que ha fet.
- **Administrador**: té una zona privada a `/admin` on gestiona la carta (categories i plats), els clients, les **taules** i els **torns**, i pot consultar les reserves.

Quan algú reserva, l'aplicació comprova si hi ha lloc, tria sola la taula més adequada i confirma la reserva amb un localitzador.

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

Les reserves de prova del seeder es creen per al proper dia d'obertura a partir de demà. Si han passat uns quants dies, val la pena tornar a fer `php artisan migrate:fresh --seed` perquè continuïn sent futures.

Per arrencar-la i que s'hi pugui entrar des d'altres màquines:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Configuració

Al `.env` he canviat el nom de l'aplicació, l'idioma (`APP_LOCALE=ca`) i la connexió a MySQL (`DB_DATABASE=restaurant`, usuari `root` sense contrasenya). A l'Isard, `APP_URL` és `http://192.168.10.175:8000`.

El dia de tancament setmanal es configura amb `RESTAURANT_CLOSED_DAY` al `.env` (0 = diumenge ... 6 = dissabte; per defecte 1, dilluns). La zona horària de l'aplicació és `Europe/Madrid` (a `config/app.php`), perquè l'hora de les reserves sigui la d'aquí.

La resta de dades del restaurant (nom, tipus de cuina, adreça, horari...) són a `config/restaurant.php`.

Màquina Isard: «Windows 11 - laravel - esc». La xarxa `campalans1` té la IP fixa 192.168.10.175 (/24) i `default` es queda per DHCP. He obert el port 8000 al tallafoc de Windows.

## Accés

- URL: http://192.168.10.175:8000
- Administrador: `admin@labrasa.test` / `Admin1234!`
- Client: `client@labrasa.test` / `Client1234!`

Són comptes de prova i totes les dades són inventades. Els seeders creen els usuaris, la carta, 6 taules, 4 torns i unes quantes reserves.

## Base de dades

A més de les taules que porta Laravel:

- `users`: hi he afegit `surname`, `phone` i `role` (`client` o `admin`).
- `categories` i `dishes`: la carta. Una categoria té molts plats; `dishes.category_id` és `restrictOnDelete`, així que no es pot esborrar una categoria amb plats.
- `dining_tables`: `name` (únic, p. ex. T01), `location` (opcional), `min_capacity`, `max_capacity` i `is_enabled`.
- `shifts`: `name` (opcional), `start_time`, `duration_minutes` i `is_enabled`.
- `reservations`: `locator` (únic), `starts_at`, `ends_at`, `party_size`, les dades de contacte, `status` (`confirmed`, `cancelled`, `no_show`) i `source` (de moment sempre `web`).

Una reserva pertany (opcionalment) a un usuari, a una taula i a un torn. Les tres claus foranes són nullables amb `nullOnDelete()`: si s'esborra el client, la taula o el torn, la reserva no es perd. Per això la reserva també guarda una còpia del nom i la capacitat de la taula, del nom del torn i de les dades de contacte.

La capacitat d'una taula i l'horari d'un torn no es poden modificar un cop creats; si cal canviar-los, es deshabilita i se'n crea un de nou. Tampoc es poden esborrar taules ni torns que tinguin reserves confirmades pendents.

## Com funcionen les reserves

Tot està a `app/Services/ReservationService.php` (`create()` i `findBestTable()`), així el formulari i els seeders fan servir les mateixes regles (i més endavant també ho farà l'API).

Quan arriba una reserva, el servidor comprova:

1. que el torn existeix i està habilitat;
2. que la data no és el dia de tancament (es mira el dia en què **comença** el torn);
3. que el torn encara no ha començat;
4. que hi ha almenys 1 comensal;
5. les dades de contacte (si l'usuari ha iniciat sessió, es treuen del seu perfil).

L'interval de la reserva es guarda amb data i hora completes: `starts_at` és la data més l'hora del torn, i `ends_at` hi suma la durada. Així un torn de les 22:00 de 150 minuts acaba a les 00:30 de l'endemà, i no hi ha problemes amb els torns que passen de mitjanit.

Una taula és candidata si està habilitada, si hi caben els comensals (`min_capacity ≤ comensals ≤ max_capacity`) i si no té cap reserva confirmada que se solapi. Dues reserves se solapen si `A.inici < B.final` i `B.inici < A.final`; si només es toquen (una acaba a les 22:00 i l'altra comença a les 22:00) no hi ha conflicte.

D'entre les candidates s'agafa la de capacitat màxima més petita, perquè les taules grans quedin lliures per als grups. Si no n'hi ha cap, la reserva no es fa i surt un missatge d'error. Si n'hi ha, es crea amb estat `confirmed` i un localitzador de 8 caràcters que no es repeteix.

Tot això va dins d'una transacció amb `lockForUpdate()`, perquè dues persones que reserven alhora no s'emportin la mateixa taula.

Per als torns, `Shift::overlaps()` passa les hores a minuts des de mitjanit i compara el torn nou amb els altres el mateix dia, el dia abans i el dia després (±1440 minuts). Per exemple, un torn nou a les 00:00 xoca amb «Sopar 2» (22:00–00:30). Només es comparen els torns habilitats, i en reactivar-ne un es torna a comprovar.

Les parts més complicades (`ReservationService` i `Shift`) tenen comentaris al codi que expliquen què fa cada mètode, què rep i què retorna.

## Permisos

Les rutes de `/admin` fan servir el middleware `auth` i un de propi, `admin` (`app/Http/Middleware/EnsureUserIsAdmin.php`), que retorna un 403 si l'usuari no és administrador. El rol no es pot triar al registre: tots els comptes nous són `client`.

La pàgina de confirmació d'una reserva només la pot veure qui l'ha feta (es guarda el localitzador a la sessió), el client propietari o l'administrador.

Rutes principals: `/`, `/carta`, `/reserves`, `/reserves/confirmacio/{localitzador}`, `/les-meves-reserves`, `/register`, `/login` i `/profile`. A l'administració: `/admin`, `/admin/categories`, `/admin/dishes`, `/admin/clients`, `/admin/tables`, `/admin/shifts` i `/admin/reservations`.

## Proves

Les he fet a mà al navegador i també amb `php artisan test`. Els tests de Breeze els he adaptat als camps nous i s'executen contra una BD a part, `restaurant_test`.

| Prova | Esperat | Resultat |
|---|---|---|
| Entrar a la web des d'una altra màquina de campalans1 | Surt la pàgina d'inici | Pendent |
| Registre, login, logout i canvis al perfil | Funcionen | OK |
| Client a `/admin` | Error 403 | OK |
| CRUD de categories, plats (amb foto) i clients | Funciona | OK |
| Crear una taula amb el màxim més petit que el mínim | Error de validació | OK |
| Editar una taula | Només deixa canviar nom, ubicació i estat | OK |
| Esborrar una taula amb reserves pendents | No deixa i surt un avís | OK |
| Torn 21:00 de 120 min amb «Sopar 1» (20:30–22:00) habilitat | Error: se solapa | OK |
| Torn 00:00 de 60 min amb «Sopar 2» (22:00–00:30) habilitat | Error: se solapa amb el del dia abans | OK |
| Torn 00:30 de 60 min | Es crea (només es toquen) | OK |
| Reactivar «Sopar antic» (20:00–22:00) | Error: se solapa amb «Sopar 1» | OK |
| Reservar el dia de tancament | Error | OK |
| Reservar un torn que ja ha començat | Error | OK |
| Visitant que reserva sense telèfon | Error de validació | OK |
| Reserva de 2 persones | S'assigna T01 (la més petita que serveix) | OK |
| Reserves seguides de 2, 2, 4 i 5 persones al mateix torn | T01, T02, T05 i T04; la T03 (deshabilitada) mai | OK |
| Grup de 3 quan les taules de 2–4 ja estan ocupades | No es confirma | OK |
| Reserva a «Sopar 2» a la mateixa taula que una de «Sopar 1» | S'assigna (es toquen) | OK |
| Taula ocupada de 22:00 a 00:30 i reserva l'endemà a les 00:00 | No s'assigna; si es cancel·la la primera, sí | OK |
| Client registrat que reserva | Agafa les dades del perfil i surt a «Les meves reserves» | OK |
| Confirmació | Surt el localitzador; un altre navegador no la pot veure | OK |
| `php artisan test` | Tot en verd | OK |

## Pendent i errors coneguts

- Els missatges de validació surten en anglès; encara no he posat les traduccions al català.
- L'administrador de moment només pot consultar les reserves: cancel·lar-les, canviar-les de taula o marcar un *no-show* encara no està fet.
- El client no pot cancel·lar una reserva des de la web; ha de trucar al restaurant.
- No s'envia cap correu de confirmació.
- L'API per a plataformes externes, més endavant.

## Ús de la IA

(Explica aquí, amb les teves paraules, per a què has fet servir la IA i quines parts has revisat o entès tu.)
