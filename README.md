# Nova Generacija — sajt udruženja

Sajt udruženja mladih iz Niša sa admin panelom (Filament v4). Napravljen na
**site-core** osnovi, kao i FK Železničar: Laravel monolit, SQLite, sav sadržaj
se uređuje kroz admin, frontend je Blade + Tailwind.

Sajt je dvojezičan: **srpski (latinica) i engleski**, sa adresama `/sr/…` i
`/en/…`. Glavni poziv na akciju je **„Pridruži se“**. Donacija nema, ni
podataka za uplatu.

Specifikacija je u [docs/SPEC.md](docs/SPEC.md), sa odlukama donetim posle nje.
Sadržaj preuzet sa starog sajta je u [docs/CONTENT.md](docs/CONTENT.md).

## Brzi start

```bash
./start.sh              # http://127.0.0.1:8000  (prvi put: install + build + migrate + seed)
PORT=8080 ./start.sh    # na drugom portu
```

Ako nešto od sledećeg nedostaje, skripta to sama uradi: `composer install`,
`npm run build`, migracije, seed i `storage:link`.

## Provera

```bash
./check-backend.sh          # preduslovi, baza, sve javne rute na oba jezika
./check-backend.sh --full   # isto, plus kompletan test suite
php artisan test            # feature testovi (SQLite u memoriji)
```

## Admin panel

| | |
|---|---|
| URL | `http://127.0.0.1:8000/admin` (menja se preko `ADMIN_PATH` u `.env`) |
| Imejl | iz `SEED_ADMIN_EMAIL` |
| Lozinka | iz `SEED_ADMIN_PASSWORD` |

> ⚠ **Odmah promeni lozinku** (klik na inicijal gore desno → Profil).

**Uputstvo za korišćenje** je u samom adminu (stavka **Uputstvo** u meniju), a isti tekst je u
[`docs/UPUTSTVO.md`](docs/UPUTSTVO.md). Kad se admin promeni, dopuni i uputstvo.

### Uloge

| Uloga | Šta može |
|---|---|
| **Administrator** | sve, uključujući korisnike i podešavanja sajta |
| **Urednik** | sav sadržaj i prijave, objavljuje tekstove; ne vidi Korisnike ni Podešavanja |
| **Autor** | piše tekstove i izveštaje sa aktivnosti i šalje ih „na odobrenje“; vidi samo svoje; **ne može da objavi** |

Kada autor pošalje tekst na odobrenje, on se pojavljuje u kartici „Čeka
odobrenje“. Urednik ga pregleda, po potrebi ostavi napomenu i objavi ga.

### Dvojezični unos

Svako polje koje posetilac vidi ima kartice **Srpski** i **English**. Ako
engleski prevod nije unet, na engleskom sajtu se prikazuje srpski tekst, sa
napomenom da prevod još ne postoji. Na kartici English tada stoji oznaka
„nije prevedeno“.

### Šta se uređuje u adminu

| Grupa | Resurs | Šta radi |
|---|---|---|
| Sadržaj | **Tekstovi** | blog; „Analize“ i „Javne politike“ su kategorije i prikazuju se i u posebnom odeljku na početnoj; urednik teksta, naslovna slika sa alt tekstom, PDF prilog, YouTube/Vimeo, oblast (program), kategorija, nacrt / čeka odobrenje / objavljeno, zakazivanje, SEO, **Pregled** pre objave (potpisan link, važi 24 h) |
| | **Aktivnosti** | izveštaji sa radionica, predavanja, akcija i posmatranja izbora; datum, mesto, galerija |
| | **Programi** | osam oblasti rada (ikonica, opis, ciljna grupa, fotografija, redosled) |
| | **Forum (konferencije)** | trenutno isključen i sakriven (vidi ispod „Forum“) |
| | **Kampanje** | peticije i akcije; prikupljanje potpisa se uključuje i isključuje, a cilj u broju potpisa je opcion |
| | **Kategorije**, **Fotografije (početna)** | kategorije bloga; fotografije Niša za traku na početnoj |
| O nama | **Tim**, **Partneri**, **U medijima** | upravni odbor / tim / volonteri; partneri i donatori sa logom; linkovi na tekstove o udruženju |
| | **Stranice** | politika privatnosti i politika kolačića (ne mogu se obrisati jer na njih vode sve forme) i druge statične strane na `/sr/stranica/{adresa}` |
| Prijave | **Pridruži se** | prijave sa forme: status (nova / kontaktiran / uključen / arhivirana), interna beleška, izvoz u CSV |
| | **Potpisi peticija**, **Newsletter**, **Poruke sa sajta** | pregled i izvoz u CSV (Excel otvara UTF-8 ispravno) |
| Sistem | **Korisnici**, **Podešavanja sajta** | logo i boje, hero i brojke na početnoj, tekstovi „O nama“ i „Pridruži se“, kontakt i mreže, analitika, SEO |

## Struktura sajta

| SR | EN | Strana |
|---|---|---|
| `/sr` | `/en` | Početna: hero, brojke, programi, analize i javne politike, aktivnosti, blog, fotografije Niša, mediji, poziv da se pridružiš, partneri |
| `/sr/o-nama` (+ `/tim`, `/partneri`) | `/en/about` (+ `/team`, `/partners`) | Misija, istorijat, vrednosti, nestranačnost, tim, partneri |
| `/sr/programi/{slug}` | `/en/programmes/{slug}` | Program sa povezanim aktivnostima i tekstovima |
| `/sr/blog` | `/en/blog` | Svi tekstovi, sa filterom po kategoriji (`?kategorija=analize`, `javne-politike`…); stare adrese `/sr/analize`, `/sr/javne-politike`, `/en/analysis`, `/en/policy` trajno vode ovde |
| `/sr/aktivnosti` | `/en/activities` | Izveštaji sa filterom po programu |
| `/sr/u-medijima` | `/en/in-the-media` | Tekstovi o udruženju |
| `/sr/kampanje/{slug}` | `/en/campaigns/{slug}` | Kampanja sa formom za potpis (`#potpis`) |
| `/sr/pridruzi-se` | `/en/join` | Načini uključivanja i forma za prijavu (`#prijava`) |
| `/sr/kontakt` | `/en/contact` | Kontakt podaci, mreže, mapa, forma (`#poruka`) |
| `/sitemap.xml` | | Oba jezika, sa `hreflang` vezama |
| `/api/v1/*` | | Read-only JSON (settings, posts, categories) i `POST contact`; `?lang=en` vraća engleski tekst |

Prevodi segmenata adresa su u `resources/lang/{sr,en}/routes.php`, a tekstovi
interfejsa u `resources/lang/{sr,en}/site.php`.

Sve forme (pridruži se, kontakt, potpis peticije, newsletter) imaju honeypot,
rate limit i obavezan pristanak na obradu podataka. Prijava za osobe od 12 do
17 godina traži i saglasnost roditelja. Prijave i poruke se čuvaju u adminu, a
mejl ide timu i potvrda pošiljaocu, na jeziku na kom je forma poslata
(`MAIL_*` u `.env`).

Stare WordPress adrese se trajno (301) preusmeravaju na nove; spisak je u
`config/site.php` → `redirects`.

## Forum

Forum (izdanja konferencije: datum, mesto, satnica, govornici, prijava, video,
galerija) je napravljen, ali je isključen odlukom posle pregleda sajta
(docs/SPEC.md, odluka 8). Dok je isključen, nema ga u meniju, na početnoj, u
sitemap-u ni u adminu, a `/sr/forum` vraća 404. Podaci ostaju u bazi.

Uključuje se sa `FEATURE_FORUM=true` u `.env` (pa `php artisan config:clear`,
na produkciji ide uz deploy).

## Prenos potpisa sa starog sajta

Potpisi peticije sa starog sajta su lični podaci i nalaze se u WordPress
adminu (Fluent Forms → Entries). Pre gašenja starog sajta treba ih izvesti u
CSV i uvesti:

```bash
php artisan campaign:import-signatures potpisi.csv --dry-run   # samo prikaži šta bi bilo uvezeno
php artisan campaign:import-signatures potpisi.csv             # uvezi
```

Kolone se prepoznaju po nazivu zaglavlja (Ime, Prezime, Grad, Država, Imejl,
Broj telefona, Potpisujem zato što…, Entry Date). Imejl koji je već potpisao se
preskače, pa je komandu bezbedno pokrenuti više puta. Podrazumevana kampanja je
`zahtevamo-vanredne-izbore-u-nisu`; druga se bira opcijom `--campaign=`.

## Dizajn

Tokeni su u `resources/css/app.css` (`@theme` blok) i potiču iz loga: plava
`#022F70`, pastelno crvena `#E8857F` za pozive na akciju, svetla pozadina
`#F5F7FB`, tekst `#1A1F2B`. Fontovi su Montserrat za naslove i Inter za tekst.
Plava i crvena se mogu promeniti u Podešavanjima bez novog build-a.

Prepoznatljiv element je dijagonala strelice iz loga: kosa ivica fotografije
na početnoj, crvena linija uz nju i kosa traka poziva „Pridruži se“. Naslovi
su u rečeničnom obliku, bez velikih slova u oznakama. Na sajtu je samo jedna
animacija, pri učitavanju početne.

## Kolačići i analitika

Sajt koristi samo neophodne kolačiće (sesija, CSRF). Obaveštenje o kolačićima
se pamti u pregledaču (localStorage). Analitika je predviđena bez kolačića
(Plausible ili Umami) i uključuje se u Podešavanjima → Newsletter i analitika.

## Ručno pokretanje

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed       # admin, kategorije, podešavanja, programi, peticija
php artisan storage:link
npm install && npm run build
php artisan serve
```

Sa `SEED_DEMO=true` seed dodaje i primere (tekstovi, aktivnosti, izdanje Foruma, tim,
partneri, mediji), svi sa naslovom koji počinje sa „Primer:“, da ih je lako
naći i obrisati. Pravi sadržaj sa starog sajta (tekst o udruženju, peticija,
programi, fotografije Niša) seed unosi uvek.

## Produkcija i automatski deploy

Svaki push na `main` pokreće GitHub Actions ([.github/workflows/deploy.yml](.github/workflows/deploy.yml)):

1. **Testovi** (`php artisan test`). Ako padnu, deploy se ne radi.
2. **Rsync** koda na server. `.env`, baza, `storage/`, `vendor/` i `public/build`
   žive samo na serveru i ne diraju se.
3. **[bin/deploy-production.sh](bin/deploy-production.sh)** na serveru: sajt ide u
   režim održavanja, `composer install --no-dev`, `npm run build`, **kopija SQLite
   baze** u `storage/backups/` (čuva se poslednjih 10), migracije, keš, reload php-fpm.
4. **Smoke test**: `/up`, `/sr` i `/en` moraju da vrate 200.

Pull requestovi prolaze samo kroz testove. Deploy se može pokrenuti i ručno
(Actions → Test i deploy → Run workflow).

### Jednokratno podešavanje

**GitHub** (Settings → Secrets and variables → Actions). Dok ovo nije podešeno,
deploy se preskače uz upozorenje, a testovi rade:

| Tip | Ime | Vrednost |
|---|---|---|
| Secret | `DEPLOY_HOST` | IP ili host servera |
| Secret | `DEPLOY_USER` | korisnik sa root pravima (skripta radi `chown` i reload php-fpm) |
| Secret | `DEPLOY_SSH_KEY` | privatni ključ čiji je javni par u `~/.ssh/authorized_keys` na serveru |
| Secret | `DEPLOY_KNOWN_HOSTS` | izlaz `ssh-keyscan -H <host>` |
| Variable | `DEPLOY_PATH` | npr. `/var/www/novageneracija.rs` |
| Variable | `DEPLOY_URL` | npr. `https://novageneracija.rs` |

**Server:** PHP 8.2+ (pdo_sqlite, intl, mbstring), php-fpm, Composer, Node 22,
nginx sa document root-om `$DEPLOY_PATH/public` i `client_max_body_size 50M;` (video do 40 MB;
PHP limit podiže `public/.user.ini`, a Livewire `UPLOAD_MAX_KB`). Pre prvog deploya napravi
`$DEPLOY_PATH/.env` iz `.env.example`:

- `APP_ENV=production`, `APP_DEBUG=false`, tačan `APP_URL`, `php artisan key:generate`
- nasumičan `ADMIN_PATH`, pravi `MAIL_*`
- jaka `SEED_ADMIN_PASSWORD` (skripta odbija prazan ili podrazumevan), `SEED_DEMO=false`

Prvi deploy sam pravi bazu i pokreće seed (admin, podešavanja, programi,
peticija). Kasniji deployi samo migriraju.

**Backup:** pre svake migracije baza se kopira u `storage/backups/`. Za pun
backup čuvaj i `database/database.sqlite` i `storage/app/public` (fotografije).
Vraćanje: `php artisan down`, kopiraj željeni fajl preko
`database/database.sqlite`, `php artisan up`.
