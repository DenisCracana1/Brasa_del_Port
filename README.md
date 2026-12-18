# La Brasa del Port — Sistema de reserves de restaurant

Projecte final del mòdul 0613 · Desenvolupament web en entorn servidor · 2n DAW · Curs 2026-2027
Autor: Denis Cristian Cracana Cracana

> Versió actual: **1.0** — web pública, usuaris i carta del restaurant.

---

## 1. Descripció del projecte

Aplicació web desenvolupada amb **Laravel 12** per al restaurant fictici **La Brasa del Port**
(cuina mediterrània a la brasa). Actualment l'aplicació permet:

- Consultar la informació del restaurant i la carta (visitants).
- Registrar-se, iniciar sessió i gestionar el perfil propi (clients).
- Gestionar la carta (categories i plats) i els clients registrats (administrador).

Properes versions: gestió de taules i torns, reserves en línia i una API per a plataformes externes de reserva.

## 2. Tecnologies

| Part | Tecnologia |
|---|---|
| Backend | PHP 8.2 · Laravel 12 |
| Autenticació | Laravel Breeze (Blade) |
| Base de dades | MySQL / MariaDB (XAMPP) |
| Frontend | Blade · Tailwind CSS · Vite |
| Control de versions | Git + GitHub |

## 3. Requisits d'instal·lació

- PHP ≥ 8.2 amb les extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` i `zip`
- Composer 2
- Node.js ≥ 20 i npm
- MySQL o MariaDB (XAMPP)

## 4. Instal·lació

```bash
# 0. Descarregar el codi
git clone https://github.com/el-teu-usuari/Brasa_del_Port.git
cd Brasa_del_Port

# 1. Dependències PHP
composer install

# 2. Fitxer de configuració
cp .env.example .env            # PowerShell: copy .env.example .env
php artisan key:generate

# 3. Base de dades: crea la BD "restaurant" (utf8mb4_unicode_ci) i després
#    Opció A: importa database/sql/restaurant.sql des de phpMyAdmin
#    Opció B: php artisan migrate --seed

# 4. Enllaç per a les fotos dels plats
php artisan storage:link

# 5. Estils i JavaScript
npm install
npm run build

# 6. Servidor accessible des de la xarxa
php artisan serve --host=0.0.0.0 --port=8000
```

## 5. Configuració

**Fitxer `.env`** (variables principals):

| Variable | Valor |
|---|---|
| `APP_URL` | `http://192.168.10.175:8000` |
| `DB_CONNECTION` | `mysql` |
| `DB_DATABASE` | `restaurant` |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / *(buit)* |

**Identitat del restaurant:** nom, tipus de cuina, descripció, adreça, contacte, horari i dia de tancament
es defineixen a `config/restaurant.php`.

**Màquina Isard:** escriptori «Windows 11 - laravel - esc» amb dues xarxes. La interfície
`campalans1` té l'IP fixa `192.168.10.175/24`; la xarxa `default` es manté per DHCP.
S'ha obert el port TCP 8000 al tallafoc de Windows.

## 6. Accés a l'aplicació

| | |
|---|---|
| URL (xarxa campalans1) | http://192.168.10.175:8000 |
| Administrador de prova | `admin@labrasa.test` / `Admin1234!` |
| Client de prova | `client@labrasa.test` / `Client1234!` |

Totes les dades i credencials són fictícies.

## 7. Base de dades

| Taula | Camps principals | Relacions |
|---|---|---|
| `users` | name, surname, email, phone, password, role (`client` / `admin`) | — |
| `categories` | name (únic), description, position | 1 categoria → N plats |
| `dishes` | category_id, name, description, price, allergens, photo | N plats → 1 categoria |

- `dishes.category_id` és clau forana amb `restrictOnDelete`: no es pot eliminar una categoria amb plats.
- Les fotos es desen a `storage/app/public/dishes` i es mostren gràcies a `php artisan storage:link`.

## 8. Rols i permisos

| Rol | Què pot fer |
|---|---|
| Visitant (sense sessió) | Veure la informació del restaurant i la carta. Registrar-se. |
| Client | El mateix + iniciar/tancar sessió, consultar i modificar les seves dades. |
| Administrador | Zona privada `/admin`: CRUD de categories i plats; consultar, modificar i eliminar clients. |

La protecció es fa amb el middleware `auth` i el middleware propi `admin`
(`app/Http/Middleware/EnsureUserIsAdmin.php`). Un client que entra a `/admin` rep un error 403.

## 9. Funcionalitats implementades

- [x] Configuració de la màquina Isard amb l'IP assignada a campalans1
- [x] Projecte Laravel 12 amb base de dades MySQL, migracions, models i relacions
- [x] Identitat i informació general del restaurant (inici, carta i reserves a la navegació)
- [x] Registre amb nom, cognoms, correu, telèfon i contrasenya; login i logout (Breeze)
- [x] Perfil del client: consulta i modificació de les seves dades
- [x] Rols client / administrador i zona d'administració protegida
- [x] Administració de clients: llistat amb cercador, edició i eliminació
- [x] CRUD de categories (no es poden eliminar si tenen plats)
- [x] CRUD de plats amb preu, al·lèrgens i fotografia opcional
- [x] Carta pública organitzada per categories, amb al·lèrgens
- [x] Seeders amb dades de prova (administrador, clients i carta)

## 10. Rutes principals

| Mètode | URL | Accés | Descripció |
|---|---|---|---|
| GET | `/` | Tothom | Inici i informació del restaurant |
| GET | `/carta` | Tothom | Carta pública |
| GET | `/reserves` | Tothom | Reserves (pròximament) |
| GET/POST | `/register`, `/login` | Visitants | Registre i inici de sessió |
| GET/PATCH | `/profile` | Usuaris | Perfil propi |
| GET | `/admin` | Admin | Panell d'administració |
| CRUD | `/admin/categories` | Admin | Categories |
| CRUD | `/admin/dishes` | Admin | Plats |
| GET/PUT/DELETE | `/admin/clients` | Admin | Gestió de clients |

## 11. Proves de funcionament

| # | Prova | Resultat esperat | Resultat |
|---|---|---|---|
| 1 | Obrir `http://192.168.10.175:8000` des d'una altra màquina de campalans1 | Es veu la pàgina d'inici | OK |
| 2 | Registre amb totes les dades | Es crea l'usuari amb rol `client` i entra al perfil | OK |
| 3 | Registre amb un correu ja existent | Error de validació | OK |
| 4 | Login i logout | Entra i surt correctament | OK |
| 5 | Modificar cognoms i telèfon al perfil | Es desen els canvis | OK |
| 6 | Visitant entra a `/admin` | Redirigeix al login | OK |
| 7 | Client entra a `/admin` | Error 403 | OK |
| 8 | Admin crea, edita i elimina una categoria | Funciona i mostra missatge | OK |
| 9 | Eliminar una categoria amb plats | No s'elimina i mostra un avís | OK |
| 10 | Crear un plat amb foto | Es desa i la foto surt a la carta | OK |
| 11 | Crear un plat amb preu negatiu | Error de validació | OK |
| 12 | Canviar i treure la foto d'un plat | La foto antiga s'esborra | OK |
| 13 | Carta pública | Plats agrupats per categoria amb preu i al·lèrgens | OK |
| 14 | Admin cerca, edita i elimina un client | Funciona; els administradors no surten a la llista | OK |
| 15 | `php artisan test` (BD `restaurant_test`) | Tots els tests en verd | OK |

*(Revisa i adapta aquesta taula amb les proves que hagis fet realment.)*

## 12. Funcionalitats pendents i errors coneguts

- Sistema de reserves (taules, torns, disponibilitat): **pròxima versió**. La pàgina `/reserves` de moment és informativa.
- Administració de reserves, històric i API per a plataformes externes: **versions posteriors**.
- *(Afegeix aquí qualsevol error que hagis detectat i no hagis pogut resoldre.)*

## 13. Ús d'eines d'IA

*(Explica breument per a què has fet servir la IA: per exemple, generar part de les vistes
i com a guia, i quines parts del backend has escrit i revisat tu.)*
