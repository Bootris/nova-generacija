# Uputstvo za admin panel

Ovo uputstvo objašnjava kako da uređuješ sajt Nove Generacije: tekstove, aktivnosti, kampanje, stranice, prijave i podešavanja. Ne treba ti nikakvo tehničko znanje.

**Sadržaj** (klikni na deo da odeš do njega)

[[_TOC_]]

---

## 1. Za početak: prijava i uloge

### Čemu služi admin panel

Kroz admin panel menjaš sve što posetioci vide na sajtu. Ovde stižu i prijave za članstvo, poruke sa kontakt forme, potpisi peticija i prijave za newsletter.

### Kako da se prijaviš

1. Otvori adresu admin panela koju ti je poslao administrator. Adresa je tajna, nemoj je deliti javno.
2. Upiši svoju imejl adresu i lozinku.
3. Ako si na svom računaru, možeš da štikliraš „Zapamti me“.
4. Klikni „Prijavi se“.

Ako zaboraviš lozinku, klikni „Zaboravili ste lozinku?“ na stranici za prijavu (vidi „Zaboravljena lozinka“ u delu 8).

Kad klikneš na svoj inicijal gore desno, vidiš:

- **Profil**: ovde sam menjaš svoje ime, imejl i lozinku.
- **Odjavi se**.

### Meni

Na vrhu menija su **Nadzorna tabla** i **Uputstvo** (ovo što čitaš). Ostatak je podeljen u četiri grupe:

- **Sadržaj**: Tekstovi, Aktivnosti, Programi, Kampanje, Kategorije bloga
- **O nama**: Tim, Partneri, U medijima, Fotografije (početna), Stranice
- **Prijave**: Pridruži se, Potpisi peticija, Newsletter, Poruke sa sajta
- **Sistem**: Korisnici, Podešavanja sajta

Vidiš samo ono što tvoja uloga dozvoljava. Broj pored stavke u meniju znači da nešto čeka tebe (na primer nove prijave ili tekstovi koji čekaju odobrenje).

### Tri uloge

| | Administrator | Urednik | Autor |
|---|---|---|---|
| Piše tekstove i izveštaje sa aktivnosti | da | da | da, samo svoje |
| Objavljuje na sajtu | da | da | ne, šalje uredniku |
| Programi, Kampanje, Kategorije, O nama | da | da | ne |
| Prijave, potpisi, newsletter, poruke | da | da | ne |
| Korisnici i Podešavanja sajta | da | ne | ne |

Ukratko:

- **Administrator** može sve, uključujući naloge i podešavanja sajta.
- **Urednik** uređuje sav sadržaj, čita prijave i poruke, odobrava i objavljuje tekstove.
- **Autor** piše tekstove i izveštaje i šalje ih uredniku. Vidi samo svoje tekstove i izveštaje. Ne može sam da objavi.

---

## 2. Osnove koje važe svuda

### Kartice Srpski i English

Skoro svako polje koje posetilac vidi ima dve kartice: **Srpski** i **English**.

- Srpski je obavezan. Polja sa zvezdicom moraš da popuniš.
- Engleski nije obavezan. Ako ga ostaviš prazno, na engleskoj verziji sajta prikazuje se srpski tekst.
- Kod tekstova i stranica bez prevoda, engleska verzija prikazuje napomenu „Ovaj tekst za sada postoji samo na srpskom.“
- Dok engleski naslov nije unet, na kartici English stoji oznaka „nije prevedeno“.
- U spiskovima kolona **EN** pokazuje da li zapis ima engleski prevod.

Neki manji zapisi (Tim, Kategorije, Fotografije) nemaju kartice, nego posebna polja sa oznakom „(EN)“.

### Čuvanje

- Kad praviš nešto novo, klikni **Napravi** na dnu forme. Dugme „Napravi i dodaj još jedan“ čuva i odmah otvara praznu formu.
- Kad menjaš postojeće, klikni **Sačuvaj promene**.
- Manji zapisi (Tim, Partneri, U medijima, Fotografije, Kategorije) otvaraju se u prozoru preko spiska. Tu je dugme **Snimi izmene**.
- Ako izađeš bez čuvanja, izmene se gube.

### Brisanje

Dugme **Izbriši** postoji u spisku (u redu zapisa) i na stranici za uređivanje. Panel uvek traži potvrdu. Obrisano se **ne može vratiti**, nema korpe za otpatke. Ako nisi siguran, bolje sakrij zapis (status „Nacrt“ ili isključi „Vidljiv na sajtu“).

Više zapisa odjednom brišeš tako što ih štikliraš u spisku i izabereš „Izbriši izabrano“.

### Status: Nacrt, Čeka odobrenje, Objavljeno

Tekstovi i izveštaji sa aktivnosti imaju status:

| Status | Šta znači na sajtu |
|---|---|
| **Nacrt** | Ne vidi se. Radiš na njemu. |
| **Čeka odobrenje** | Ne vidi se. Autor ga je poslao, urednik treba da ga pregleda. |
| **Objavljeno** | Vidi se na sajtu (kod tekstova tek kad prođe datum objave). |

Kampanje imaju samo Nacrt i Objavljeno. Programi, članovi tima, partneri i fotografije imaju prekidač „Vidljiv na sajtu“ umesto statusa.

**Pažnja:** stranice (Politika privatnosti i druge) nemaju status. Čim sačuvaš stranicu, ona je javna.

### Fotografije

- Fotografije se **automatski smanjuju** pre slanja, najviše na 1920 piksela. Ne moraš ih sam smanjivati. Male fotografije se ne uvećavaju.
- Jedna fotografija može da ima najviše 8 MB.
- Kod većine fotografija možeš da klikneš na olovku i da je isečeš ili okreneš.
- Uz fotografiju upiši **Opis fotografije (alt tekst)**: jednom rečenicom, šta je na slici. Na primer: „Učesnici radionice o medijskoj pismenosti u Domu omladine“.

Zašto je opis važan: čitaju ga čitači ekrana za slepe i slabovide osobe, a Google ga koristi da pronađe sajt. Ne piši „slika“ ili „foto“, nego šta se vidi.

Galerije primaju do 30 fotografija. Prevuci fotografije da promeniš redosled.

### Adresa (slug)

Tekstovi, aktivnosti, programi i kampanje dobijaju adresu na sajtu automatski, iz srpskog naslova, kad ih prvi put sačuvaš. Adresa se **ne menja** kad kasnije promeniš naslov, pa stari linkovi i dalje rade.

Samo kod stranica možeš sam da upišeš adresu (vidi „Stranice“).

### Kako da vidiš kako izgleda na sajtu

- Kod tekstova i aktivnosti postoji dugme u spisku i gore desno na stranici za uređivanje:
  - dok tekst nije javan (nacrt, čeka odobrenje ili zakazan za kasnije), dugme se zove **Pregled**. Otvara stranicu tačno kako će izgledati, sa ružičastom trakom na vrhu „Pregled. Ova stranica još nije javna“. U traci su i linkovi za pregled na srpskom i engleskom.
  - kad je javan, dugme se zove **Pogledaj** (u spisku) ili **Pogledaj na sajtu**.
- Kod stranica dugme **Pogledaj** postoji uvek.
- Za ostalo otvori sajt u novoj kartici pregledača i osveži stranicu.

Pregled prikazuje poslednje **sačuvane** izmene, zato prvo sačuvaj. Link za pregled važi 24 sata i možeš da ga pošalješ nekom iz tima da pročita tekst pre objave. Posle 24 sata link prestaje da radi, a novi dobiješ ponovnim klikom na **Pregled**. Google ne prikazuje stranice za pregled.

### Pretraga, filteri i redosled

- Polje **Pretraži** iznad spiska traži po naslovu ili imenu.
- Ikonica levka otvara **filtere** (status, program, kategorija i slično).
- Klik na naslov kolone sortira spisak.
- Gde postoji polje **Redosled**: manji broj ide pre. U spiskovima Programi, Tim, Partneri i Fotografije možeš i da klikneš dugme za promenu redosleda iznad spiska, pa da prevlačiš redove.

---

## 3. Nadzorna tabla (Pregled)

Kad se prijaviš, prvo vidiš nadzornu tablu sa odeljkom **Pregled**.

Urednik i administrator vide:

- **Nove prijave (Pridruži se)**: koliko prijava ima status „Nova“. Klik vodi na prijave.
- **Čeka odobrenje**: tekstovi i izveštaji koje su poslali autori. Klik vodi na tekstove koji čekaju.
- **Nepročitane poruke**: poruke sa kontakt forme koje niko nije otvorio.
- **Objavljeno ovog meseca**: na primer „3 + 1“, što znači 3 teksta i 1 izveštaj sa aktivnosti ovog meseca. Izveštaji se broje po datumu održavanja aktivnosti. Cilj je 2 + 2 mesečno, i tada kartica postaje zelena.
- **Newsletter**: broj aktivnih pretplatnika.

Autor vidi svoje brojke: **Moji nacrti**, **Poslato uredniku** i **Objavljeno**. Broje se tekstovi i izveštaji zajedno.

---

## 4. Sadržaj

### Tekstovi

Ovde su svi tekstovi bloga. Analize i javne politike su takođe tekstovi bloga, samo u posebnoj kategoriji.

Spisak ima kartice:

- **Svi**
- **Analize i javne politike**: tekstovi iz kategorija „Analize“ i „Javne politike“
- **Ostali tekstovi**: sve ostalo
- **Čeka odobrenje**: samo urednik i administrator, tekstovi koje su autori poslali

Forma ima četiri dela.

**Tekst** (kartice Srpski / English):

- **Naslov**: obavezan na srpskom.
- **Kratak uvod**: dve-tri rečenice. Vidi se na karticama, pri deljenju na mrežama i u Google-u.
- **Tekst**: ceo tekst, obavezan na srpskom. Možeš da praviš podnaslove, liste, linkove i da ubaciš sliku u tekst.

**Objavljivanje**:

- **Status**: Nacrt, Čeka odobrenje ili Objavljeno.
- **Komentar urednika**: urednik ovde piše šta autor treba da ispravi. Autor vidi komentar kad otvori tekst.
- **Datum objave** (samo urednik): prazno znači „sada“. Datum u budućnosti znači da je tekst zakazan i pojaviće se tada.
- **Kategorija**: kategorija bloga.
- **Oblast rada (program)**: tekst se prikazuje i na stranici tog programa.
- **Potpis autora**: ime koje se prikazuje uz tekst. Ako je prazno, koristi se ime iz naloga.
- **Istakni na početnoj** (samo urednik): istaknuti tekstovi dolaze prvi u odeljku sa blogom na početnoj.

**Fotografija, video i prilog**:

- **Naslovna fotografija** i **Opis fotografije (alt tekst)**.

- **Video umesto fotografije (opciono)**: kratak snimak koji se na sajtu prikazuje na mestu fotografije. Vrti se u krug, bez zvuka, a posetilac može da ga zaustavi ili uključi zvuk. MP4 ili WebM, do 40 MB. Najbolje izgleda kratak snimak od 10 do 30 sekundi.
- Fotografiju dodaj i kad imaš video: ona se vidi dok se video učitava, na spiskovima (kartice) i kad neko podeli link na mrežama.

- **PDF prilog (ceo dokument)**: za analize i predloge politika, ceo dokument za preuzimanje. Samo PDF, do 20 MB.
- **YouTube / Vimeo snimak u tekstu**: zalepi link videa sa YouTube-a ili Vimea. Prikazuje se na početku teksta, sa zvukom i kontrolama. Ovo je drugo polje od videa umesto fotografije.

**SEO (Google i mreže)**: ovaj deo je zatvoren, klikni da ga otvoriš. SEO naslov i SEO opis su za Google. Ako ih ostaviš prazne, koriste se naslov i kratak uvod. Uglavnom ih ne moraš dirati.

#### Kako da napišeš i objaviš novi tekst (urednik)

1. Otvori **Tekstovi** i klikni **Novi tekst**.
2. Upiši naslov, kratak uvod i tekst na kartici Srpski.
3. Po želji prebaci se na karticu English i upiši prevod.
4. Izaberi kategoriju i, ako ima smisla, program.
5. Dodaj naslovnu fotografiju i opis fotografije.
6. Status postavi na **Objavljeno**. Datum objave ostavi prazan ako tekst treba odmah.
7. Klikni **Napravi**.
8. Otvori tekst ponovo i klikni **Pogledaj na sajtu** da proveriš kako izgleda.

#### Kako da napišeš tekst i pošalješ ga uredniku (autor)

1. Otvori **Tekstovi** i klikni **Novi tekst**.
2. Popuni naslov, kratak uvod i tekst. Dodaj fotografiju i opis.
3. Dok radiš, ostavi status **Nacrt** i čuvaj često.
4. Kad je tekst gotov, u polju Status izaberi **Pošalji uredniku na odobrenje** i sačuvaj.
5. Urednik dobija tekst u kartici „Čeka odobrenje“. Ako treba nešto da ispraviš, videćeš **Komentar urednika** kad otvoriš tekst.
6. Kad urednik objavi tekst, više ne možeš da ga menjaš. Za ispravke se javi uredniku.

#### Kako da odobriš tekst koji je poslao autor (urednik)

1. Otvori **Tekstovi**, karticu **Čeka odobrenje**.
2. Otvori tekst i pročitaj ga. Ispravi sitnice direktno u tekstu.
3. Ako je spreman: Status **Objavljeno**, pa **Sačuvaj promene**.
4. Ako treba dorada: upiši šta treba u **Komentar urednika**, status vrati na **Nacrt** i sačuvaj. Autor vidi komentar.

#### Kako da zakažeš objavu

1. U tekstu postavi Status na **Objavljeno**.
2. U **Datum objave** izaberi dan i sat u budućnosti.
3. Sačuvaj. Tekst se sam pojavljuje na sajtu u to vreme.

#### Kako da tekst staviš među Analize i javne politike

1. Otvori tekst.
2. U polju **Kategorija** izaberi „Analize“ ili „Javne politike“.
3. Sačuvaj.

Takvi tekstovi se prikazuju na blogu i u odeljku „Analize i javne politike“ na početnoj (tri najnovija). Za ceo dokument dodaj **PDF prilog**.

#### Kako da skloniš tekst sa sajta

Otvori tekst, vrati Status na **Nacrt** i sačuvaj. Tekst ostaje u adminu, ali se ne vidi na sajtu.

### Aktivnosti

Ovde su kratki izveštaji sa radionica, predavanja, akcija i posmatranja izbora. Najnovije četiri aktivnosti (po datumu) prikazuju se na početnoj.

Urednik vidi kartice **Sve** i **Čeka odobrenje**. Autor vidi samo svoje izveštaje.

Forma:

**Izveštaj** (kartice Srpski / English): kratko, šta se desilo, ko je učestvovao, šta je rezultat. Oko 150 reči.

- **Naslov**: obavezan na srpskom.
- **Tekst izveštaja**: obavezan na srpskom.

**Podaci**:

- **Datum**: kada je aktivnost održana (obavezno). Po ovom datumu se aktivnosti ređaju na sajtu.
- **Vrsta**: Radionica, Predavanje, Akcija, Posmatranje izbora, Sastanak i saradnja ili Ostalo.
- **Mesto**: na primer „Niš, Dom omladine“.
- **Program**: izveštaj se prikazuje i na stranici tog programa.
- **Status**: isto kao kod tekstova. Autor bira Nacrt ili „Pošalji uredniku na odobrenje“.
- **Komentar urednika**: poruka autoru šta treba ispraviti.

**Fotografije i video**:

- **Glavna fotografija** i **Opis fotografije (alt tekst)**.

- **Video umesto fotografije (opciono)**: kratak snimak koji se na sajtu prikazuje na mestu fotografije. Vrti se u krug, bez zvuka, a posetilac može da ga zaustavi ili uključi zvuk. MP4 ili WebM, do 40 MB. Najbolje izgleda kratak snimak od 10 do 30 sekundi.
- Fotografiju dodaj i kad imaš video: ona se vidi dok se video učitava, na spiskovima (kartice) i kad neko podeli link na mrežama.

- **Galerija**: do 30 fotografija sa aktivnosti. Prevuci ih da promeniš redosled.

Aktivnosti nemaju datum objave ni zakazivanje. Izveštaj se pojavljuje na sajtu čim dobije status Objavljeno.

#### Kako da dodaš izveštaj sa aktivnosti

1. Otvori **Aktivnosti** i klikni **Novi izveštaj**.
2. Upiši naslov i kratak tekst izveštaja.
3. Izaberi datum, vrstu, mesto i program.
4. Dodaj glavnu fotografiju sa opisom, pa ostale fotografije u galeriju.
5. Urednik: status **Objavljeno**. Autor: **Pošalji uredniku na odobrenje**.
6. Klikni **Napravi**.

Pre objave proveri da imaš dozvolu ljudi sa fotografija, posebno kad su na njima maloletnici.

### Programi

Programi su oblasti rada udruženja. Vide se na stranici Programi, a do 6 programa i na početnoj. Ovaj deo vide samo urednik i administrator.

Forma:

**Opis programa** (kartice Srpski / English):

- **Naziv oblasti**: obavezan na srpskom.
- **Kratak opis (za karticu)**: jedna-dve rečenice.
- **Kome je namenjen (ciljna grupa)**.
- **Opis i primeri aktivnosti**: duži opis.

**Prikaz**:

- **Ikonica**: sličica na kartici programa.
- **Redosled**: manji broj ide pre.
- **Vidljiv na sajtu**: isključi da sakriješ program.
- **Prikaži na početnoj**: na početnoj se prikazuje do 6 programa.
- **Fotografija** i **Opis fotografije (alt tekst)**.

**Galerija**: do 30 fotografija.

Na stranici programa sajt sam prikazuje aktivnosti i tekstove koji su vezani za taj program.

U spisku programa možeš direktno da uključiš ili isključiš „Vidljiv“ i „Na početnoj“, bez otvaranja programa.

Ako obrišeš program, tekstovi i aktivnosti ostaju, samo više nisu vezani ni za jedan program. Bolje je isključiti „Vidljiv na sajtu“.

### Kampanje

Kampanje su peticije i druge akcije. Svaka ima svoju stranicu, a spisak kampanja je u footeru sajta pod „Kampanje“. Ovaj deo vide samo urednik i administrator.

Forma:

**Kampanja** (kartice Srpski / English):

- **Naslov**: obavezan na srpskom.
- **Kratak opis**.
- **Tekst**: ceo tekst kampanje.

**Podešavanja**:

- **Status**: Nacrt ili Objavljeno.
- **Prikupljaj potpise (peticija)**: uključi ako kampanja ima formu za potpis.
- **Kampanja je aktivna**: isključi kad se kampanja završi. Stranica ostaje u arhivi, a forma za potpis se zatvara.
- **Cilj (broj potpisa)**: pojavljuje se samo kad je uključeno prikupljanje potpisa. Nije obavezan.
- **Redosled**: manji broj ide pre. Aktivne kampanje se na sajtu uvek prikazuju pre završenih.
- **Fotografija** i **Opis fotografije (alt tekst)**.

- **Video umesto fotografije (opciono)**: kratak snimak koji se na sajtu prikazuje na mestu fotografije. Vrti se u krug, bez zvuka, a posetilac može da ga zaustavi ili uključi zvuk. MP4 ili WebM, do 40 MB. Najbolje izgleda kratak snimak od 10 do 30 sekundi.
- Fotografiju dodaj i kad imaš video: ona se vidi dok se video učitava, na spiskovima (kartice) i kad neko podeli link na mrežama.

U spisku kampanja vidiš da li kampanja ima peticiju, koliko ima potpisa, i možeš direktno da uključiš ili isključiš „Aktivna“.

#### Kako da pokreneš novu peticiju

1. Otvori **Kampanje** i klikni dugme za dodavanje gore desno.
2. Upiši naslov, kratak opis i tekst.
3. Uključi **Prikupljaj potpise (peticija)** i, po želji, upiši cilj.
4. Ostavi uključeno **Kampanja je aktivna**.
5. Dodaj fotografiju sa opisom.
6. Status **Objavljeno**, pa **Napravi**.

#### Kako da završiš kampanju

Isključi **Aktivna** u spisku kampanja (ili u formi). Stranica ostaje na sajtu, ali niko više ne može da potpiše. Potpisi ostaju sačuvani.

### Kategorije bloga

Kategorije služe za razvrstavanje tekstova. Na blogu posetioci mogu da filtriraju tekstove po kategoriji. Ovaj deo vide samo urednik i administrator.

Svaka kategorija ima **Naziv** (obavezan) i **Naziv (EN)**. U spisku vidiš i koliko tekstova ima u svakoj kategoriji.

- Novu kategoriju dodaješ dugmetom gore desno.
- Naziv menjaš klikom na **Uredi**. Promena naziva ne menja adresu kategorije.
- **Ne briši kategorije „Analize“ i „Javne politike“.** Od njih zavisi odeljak „Analize i javne politike“ na početnoj. Ako treba, slobodno im promeni naziv.
- Kad obrišeš kategoriju, njeni tekstovi ostaju, ali bez kategorije.

---

## 5. O nama

Sve u ovoj grupi vide samo urednik i administrator.

### Tim

Članovi tima prikazuju se na stranici Tim, podeljeni u grupe.

Polja:

- **Ime i prezime** (obavezno).
- **Grupa**: Upravni odbor, Tim ili Volonteri.
- **Uloga** (obavezno) i **Uloga (EN)**: na primer „Predsednik udruženja“.
- **Jedna rečenica o sebi** i verzija **(EN)**.
- **Imejl (javno)**: ovaj imejl se prikazuje na sajtu. Upiši ga samo ako osoba to želi.
- **Redosled**.
- **Fotografija**: isečak je kvadratan.
- **Vidljiv na sajtu**.

#### Kako da dodaš člana tima

1. Otvori **Tim** i klikni dugme za dodavanje gore desno.
2. Popuni ime, grupu i ulogu. Dodaj rečenicu o sebi i fotografiju.
3. Klikni **Napravi**.
4. Za redosled klikni dugme za promenu redosleda iznad spiska i prevuci osobu na pravo mesto.

Kad neko ode iz tima, isključi **Vidljiv** umesto da ga brišeš.

### Partneri

Partneri se prikazuju sa logom na početnoj, na stranici O nama i na stranici Partneri (podeljeni po vrsti).

Polja:

- **Naziv** (obavezno).
- **Vrsta**: Institucija, Organizacija, Međunarodni partner ili Medij.
- **Sajt**: link na sajt partnera.
- **Redosled**.
- **Logo**: PNG ili SVG sa providnom pozadinom izgleda najbolje. Ako nema loga, prikazuje se naziv.
- **Vidljiv na sajtu**.

### U medijima

Linkovi na tekstove o udruženju u drugim medijima. Prikazuju se na stranici „U medijima“, a označeni i na početnoj (do 10 najnovijih).

Polja:

- **Naslov teksta** (obavezno).
- **Medij** (obavezno): na primer „Južne vesti“.
- **Datum** (obavezno).
- **Link** (obavezno): pun link do teksta.
- **Jezik teksta**: Srpski ili Engleski.
- **Prikaži na početnoj**.

Klik na naslov u spisku otvara tekst u novoj kartici, da proveriš da link radi.

### Fotografije (početna)

Fotografije za traku sa slikama na početnoj (do 10 vidljivih, po redosledu).

Polja:

- **Fotografija** (obavezno).
- **Opis fotografije** (obavezno) i **Opis fotografije (EN)**.
- **Redosled**.
- **Prikaži na sajtu**.

### Stranice

Ovde su stranice sa stalnim tekstom: **Politika privatnosti**, **Politika kolačića** i druge koje napraviš.

Polja:

- **Adresa (slug)**: deo adrese stranice. Ako ga ostaviš prazno, pravi se iz naslova. Koristi samo mala slova, brojeve i crtice.
- **Naslov** i **Tekst** (kartice Srpski / English): obavezni na srpskom.

Stranica nema status: čim je sačuvaš, javna je.

#### Kako da napraviš novu stranicu

1. Otvori **Stranice** i klikni dugme za dodavanje gore desno.
2. Upiši naslov i tekst. Adresu možeš da ostaviš praznu.
3. Klikni **Napravi**.
4. U spisku klikni **Pogledaj** da otvoriš stranicu i kopiraš njen link.

Nova stranica se ne pojavljuje sama u meniju. Link do nje podeli ili ga ubaci u neki tekst.

#### Kako da obrišeš stranicu

Klikni **Izbriši** u redu stranice ili na stranici za uređivanje, pa potvrdi.

**Politika privatnosti** i **Politika kolačića** ne mogu da se obrišu, i adresa im se ne može menjati. Na njih vode sve forme na sajtu. Njihov tekst slobodno menjaj.

---

## 6. Prijave

U ovoj grupi su lični podaci ljudi koji su popunili forme na sajtu. Vide ih samo urednik i administrator. Ovde ništa ne možeš da dodaš ručno, sve stiže sa sajta.

### Pridruži se

Prijave sa forme „Pridruži se“. Broj u meniju pokazuje koliko prijava ima status „Nova“.

U spisku vidiš ime, godine i grad, interesovanja, imejl, telefon, status i datum. Obavezni su samo ime, imejl, godine i saglasnost; grad, telefon, interesovanja i poruka mogu biti prazni. Neotvorene prijave su podebljane. Kod osoba mlađih od 18 godina piše „maloletan“.

Statusi prijave:

| Status | Kada |
|---|---|
| **Nova** | Prijava je stigla, niko se još nije javio. |
| **Kontaktiran** | Javili smo se osobi. |
| **Uključen** | Osoba je postala član ili volonter. |
| **Arhivirana** | Završeno, ne treba više ništa. |

#### Kako da obradiš prijavu

1. Otvori **Pridruži se** i klikni **Pregledaj** kod prijave. Prijava se time označava kao pročitana.
2. Pročitaj podatke, interesovanja i poruku. Kod maloletnih vidiš i da li je data saglasnost roditelja.
3. Klikni **Odgovori imejlom**. Otvara se tvoj program za poštu sa već upisanom adresom.
4. Kad se javiš, klikni **Obradi prijavu**, izaberi status (na primer „Kontaktiran“) i po želji upiši **Internu belešku**. Beleška je samo za tim.
5. Status možeš da promeniš i direktno u spisku, u koloni Status.

Kopija svake nove prijave stiže i imejlom, na adresu iz Podešavanja (kartica Pridruži se).

#### Kako da preuzmeš spisak prijava

Klikni **Preuzmi CSV** gore desno. Dobijaš fajl sa svim prijavama koji se otvara u Excelu (slova č, ć, š, ž, đ se vide ispravno).

### Potpisi peticija

Svi potpisi sa svih kampanja. Vidiš ime i prezime, grad, imejl, razlog („Potpisujem zato što…“), kampanju i vreme potpisa. Kolona Telefon je sakrivena, možeš da je uključiš preko ikonice za kolone iznad spiska.

- Filter **Kampanja** prikazuje potpise samo jedne kampanje.
- **Preuzmi CSV** preuzima sve potpise, sa kolonom „Kampanja“. Filter ne utiče na fajl.
- Potpis možeš da obrišeš (na primer ako neko traži da se njegov potpis ukloni).

### Newsletter

Spisak imejl adresa prijavljenih na newsletter, sa jezikom, datumom prijave i datumom odjave.

Newsletter se ne šalje iz admin panela. Postupak je:

1. Klikni **Preuzmi CSV**. Fajl sadrži samo aktivne pretplatnike (bez odjavljenih).
2. Uvezi fajl u servis za slanje mejlova (MailerLite ili Brevo).
3. Pošalji newsletter iz tog servisa.

Kolona „Odjavljen“ pokazuje ko se odjavio preko sajta. Ko se odjavi u MailerLite-u ili Brevo-u, ne označava se ovde sam. Ako neko traži da ga skineš sa spiska, obriši njegovu adresu. Filter **Aktivni** prikazuje samo aktivne ili samo odjavljene.

### Poruke sa sajta

Poruke sa kontakt forme. Broj u meniju pokazuje nepročitane poruke. Nove poruke imaju oznaku „Novo“ i podebljano ime.

#### Kako da pročitaš i odgovoriš na poruku

1. Otvori **Poruke sa sajta** i klikni **Pregledaj**. Poruka se time označava kao pročitana.
2. Klikni **Odgovori imejlom**. Otvara se tvoj program za poštu sa adresom i temom.
3. Kad je poruka rešena i ne treba ti više, možeš da je obrišeš.

Filter **Pročitano** prikazuje samo pročitane ili samo nepročitane. Poruka ne može ponovo da se označi kao nepročitana.

Kopija svake poruke stiže i imejlom, na adresu iz Podešavanja (kartica Kontakt i mreže).

---

## 7. Sistem

Ovu grupu vidi samo administrator.

### Korisnici

Ovde praviš naloge za članove tima koji rade na sajtu.

Polja:

- **Ime i prezime**.
- **Imejl**: služi za prijavu. Dva naloga ne mogu imati isti imejl.
- **Uloga**: Administrator, Urednik ili Autor (vidi tabelu u delu 1).
- **Lozinka**: najmanje 8 znakova. Kod izmene naloga ostavi prazno da zadržiš postojeću lozinku.

#### Kako da napraviš nalog za novog autora

1. Otvori **Korisnici** i klikni dugme za dodavanje gore desno.
2. Upiši ime i imejl, izaberi ulogu **Autor**.
3. Smisli privremenu lozinku i klikni **Napravi**.
4. Pošalji osobi adresu admin panela, imejl i lozinku, odvojeno i ne javno.

#### Kako da promeniš nečiju lozinku

1. Otvori **Korisnici** i klikni **Uredi** kod osobe.
2. Upiši novu lozinku i sačuvaj.

Svako svoju lozinku menja i sam, u **Profilu** (klik na inicijal gore desno), ili preko „Zaboravili ste lozinku?“ na stranici za prijavu.

Kad neko više ne radi na sajtu, obriši njegov nalog. Svoj nalog ne možeš da obrišeš, pa uvek ostaje bar jedan administrator.

### Podešavanja sajta

Ovde je tekst koji se retko menja: naziv, logo, uvod na početnoj, kontakt i slično. Podešavanja imaju sedam kartica. Na dnu je dugme **Sačuvaj podešavanja**, ono čuva sve kartice odjednom.

#### Identitet

- **Udruženje**: Naziv (obavezno), Sedište, Podnaslov (SR i EN, na primer „Udruženje mladih iz Niša“), Godina osnivanja, Datum registracije, Matični broj, PIB.
- **Logo**: Logo (u boji), Beli logo (za tamnu pozadinu) i Favicon (kvadrat, najmanje 192 piksela; to je sličica u kartici pregledača). Ako je prazno, koristi se podrazumevani logo.
- **Boje** (zatvoren deo, klikni da otvoriš): Glavna plava (meni, naslovi, footer) i Akcenat (dugme „Pridruži se“). Ako je prazno, koriste se boje iz loga. Menjaj samo ako se menja vizuelni identitet.

#### Početna

**Uvodna sekcija (hero)** je prvi deo početne strane.

- **Glavna poruka**: jedna rečenica o misiji, do 140 znakova. Obavezna na srpskom.
- **Podnaslov**: kratko objašnjenje ispod glavne poruke.

- **Poruke koje se smenjuju (opciono)**: dodaj do 4 poruke (SR i po želji EN). Glavna poruka se na svakih pet sekundi smenjuje sa njima. Ako ih nema, stoji samo glavna poruka.

**Pozadina uvodne sekcije** je fotografija ili video iza glavne poruke. Tekst je uvek ispred.

- **Fotografija**: široka fotografija, ljudi u akciji ili Niš. Ako je prazno, koristi se podrazumevana fotografija Niša.
- **Video u pozadini (opciono)**: ako ga dodaš, prikazuje se umesto fotografije i vrti se u krug, bez zvuka. MP4 ili WebM, do 40 MB. Najbolje je 10 do 20 sekundi, bez naglih rezova. Fotografija se vidi dok se video učitava.
- **Opis fotografije / videa**: jednom rečenicom, šta se vidi.
- **Raspored**: **Desni deo** (tekst levo na beloj pozadini, fotografija ili video desno, sa kosim rezom iz loga) ili **Preko cele širine** (video iza celog teksta, sa tamnoplavim slojem da se beli tekst lako čita).
- **Futuristički efekat**: preko fotografije ili videa stavlja plavu obradu boje, tanku svetleću mrežu i sporo zumiranje. Isključi ga ako želiš prirodne boje.

Posetilac uvek može da zaustavi pokret dugmetom u donjem desnom uglu uvodne sekcije. Kome je na računaru ili telefonu uključeno „smanji pokrete“, video i smena poruka ne kreću sami.

#### Kako da staviš video u pozadinu početne

1. Otvori **Podešavanja sajta**, karticu **Početna**.
2. U delu **Pozadina uvodne sekcije** klikni na polje **Video u pozadini** i izaberi snimak.
3. Sačekaj da se traka učitavanja završi.
4. Izaberi **Raspored** i uključi ili isključi **Futuristički efekat**.
5. Klikni **Sačuvaj podešavanja** i otvori početnu stranu sajta da proveriš.

Da vratiš fotografiju, obriši video iz polja (klik na x) i sačuvaj.

**Brojke** se prikazuju u traci ispod uvodne sekcije, samo ako su unete. Unosi samo stvarne brojke.

1. Klikni **Dodaj brojku**.
2. Upiši **Broj** (na primer „120+“), **Opis (SR)** (na primer „članova i volontera“) i po želji **Opis (EN)**.
3. Možeš da dodaš najviše 4 brojke i da ih prevlačiš za redosled.
4. Sačuvaj podešavanja.

#### O nama

Tekstovi stranice O nama (kartice Srpski / English):

- **Misija** (do 3 rečenice).
- **Ko smo i istorijat**.
- **Vrednosti**: jedna vrednost po redu, na primer „Solidarnost: …“.
- **Nepartijski stav**.

Prazan red između pasusa pravi novi pasus.

#### Pridruži se

Tekstovi stranice Pridruži se (kartice Srpski / English):

- **Uvod: zašto se pridružiti**.
- **Načini učešća**: jedan po redu.
- **Kada odgovaramo**: na primer „Javljamo se u roku od 7 dana.“

I polje **Prijave šalji na imejl**: na ovu adresu stiže kopija svake prijave. Ako je prazno, koristi se imejl udruženja.

#### Kontakt i mreže

- **Imejl udruženja**, **Telefon**, **Adresa**: prikazuju se na stranici Kontakt.
- **Poruke sa kontakt forme šalji na**: ako je prazno, koristi se imejl udruženja.
- **Google Maps embed URL**: mapa na stranici Kontakt. U Google Maps izaberi Podeli, pa Ugradi mapu, i kopiraj samo adresu koja stoji iza `src=` (između navodnika).
- **Društvene mreže**: Instagram, TikTok, Facebook, YouTube, LinkedIn. Upiši pun link profila. Prazna polja se ne prikazuju.

#### Newsletter i analitika

- **Poziv za prijavu** (SR i EN): kratka rečenica uz formu za newsletter u footeru.
- **Analitika bez kolačića**: brojanje poseta preko servisa Plausible ili Umami. Ovo obično podešava tehnička osoba. Izaberi servis, pa upiši adresu skripte i domen sajta (ili Website ID za Umami). „Isključeno“ gasi analitiku.

#### SEO

Kako se sajt prikazuje u Google-u i kad se deli na mrežama:

- **Naslov sajta u pretraživačima** (SR i EN). Ako je prazno: „Naziv — podnaslov“.
- **Opis sajta** (SR i EN): jedna-dve rečenice o udruženju.
- **Slika za deljenje na mrežama**: veličina 1200×630 piksela. Pojavljuje se kad neko podeli link sajta.

### Forum

Na sajtu postoji i modul Forum (konferencije), ali je isključen i sakriven. Može da ga uključi tehnička osoba.

---

## 8. Saveti i česti problemi

### Tekst se ne vidi na sajtu

- Proveri da li je status **Objavljeno**. Nacrt i „Čeka odobrenje“ se ne vide.
- Kod tekstova proveri **Datum objave**. Ako je u budućnosti, tekst je zakazan.
- Kod programa, članova tima, partnera i fotografija proveri prekidač **Vidljiv na sajtu**.
- Kod kampanja proveri status **Objavljeno**.
- Osveži stranicu u pregledaču.

### Tekst se ne vidi na početnoj

Početna prikazuje samo najnovije: 3 analize i javne politike, 4 aktivnosti i 2 ostala teksta. Kod ostalih tekstova uključi **Istakni na početnoj** da tekst dođe prvi. Kod programa i medija proveri prekidač za početnu.

### Ne mogu da izmenim svoj tekst (autor)

Kad urednik objavi tekst, autor više ne može da ga menja ni briše. Javi se uredniku.

### Ne vidim neki deo menija

Meni zavisi od uloge. Autor vidi samo Tekstove i Aktivnosti. Korisnike i Podešavanja vidi samo administrator.

### Fotografija neće da se učita

- Fotografija sme da ima najviše 8 MB. Fotografije sa telefona su obično manje.
- Koristi JPG ili PNG.
- Ako je internet spor, sačekaj da se traka učitavanja završi pre čuvanja.
- PDF prilog sme da ima najviše 20 MB.

### Video neće da se učita

- Video sme da ima najviše 40 MB i mora biti MP4 ili WebM. Snimci sa telefona su često veći: skrati ih ili smanji kvalitet (na primer na 1080p) pre slanja.
- Snimak sa iPhone-a u formatu MOV prvo pretvori u MP4.

### Zaboravljena lozinka

1. Na stranici za prijavu klikni **Zaboravili ste lozinku?**.
2. Upiši imejl sa kojim se prijavljuješ.
3. Na imejl stiže link za novu lozinku. Klikni ga i upiši novu lozinku.

Ako imejl ne stigne za nekoliko minuta, pogledaj spam. Ako ni tamo nije, javi se administratoru da ti postavi novu lozinku.

### Lični podaci su privatni

Prijave za članstvo, potpisi peticija, poruke i imejlovi pretplatnika su lični podaci. Među njima su i podaci maloletnih.

- Ne deli ih van tima i ne objavljuj ih.
- CSV fajlove ne šalji javno i ne ostavljaj ih na zajedničkim računarima. Obriši ih kad ti više ne trebaju.
- Ako neko traži da se njegovi podaci obrišu, obriši njegovu prijavu, potpis ili pretplatu.

### Pre nego što obrišeš

Brisanje je trajno. Ako nisi siguran, sakrij zapis (Nacrt ili „Vidljiv na sajtu“ isključeno). Sakriveno uvek možeš da vratiš.
