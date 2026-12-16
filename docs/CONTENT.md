# Nova Generacija: sadržaj sa sadašnjeg sajta

16. 12. 2026. · Boris Boncic

Sve što trenutni sajt novageneracija.rs ima i što vredi preneti na novi sajt. Tekstovi su
preneti doslovno, bez izmena. Na starom sajtu ništa nije menjano.

## Šta sajt sada ima

Sajt je mali: 3 stranice (Početna, Potpiši peticiju, Politika kolačića), 1 objava
(podrazumevani "Hello world!" koji je i dalje objavljen) i 15 slika u medijskoj biblioteci.
Tema je Enfold, izrada Web Studio Pejcic. Aktivni dodaci koji se vide spolja: Fluent Forms
(forma peticije), Wordfence (zaštita) i Complianz (kolačići).

## Osnovni podaci o udruženju

- Naziv: Nova Generacija (udruženje)
- Osnovano: 2021. godine
- Zvanično registrovano: 1. februara 2023. godine
- Sedište: Niš
- Instagram: instagram.com/novageneracijanis
- TikTok: tiktok.com/@novageneracija
- Facebook: link na sajtu je pogrešan, vodi na tuđu grupu "wpformsvip" (ostatak šablona).
  Za novi sajt treba pravi link stranice udruženja.

## Tekst: O nama (početna strana)

Nova Generacija je udruženje osnovano 2021. godine, a zvanično registrovano 1. februara
2023. godine, sa sedištem u Nišu. Nastali smo iz potrebe da gradimo moderno, odgovorno i
solidarno društvo, u kojem svaki pojedinac ima priliku da doprinese i bude deo promena.

Naš rad usmeren je na unapređenje položaja mladih, osnaživanje žena, podršku porodici i
zaštitu najugroženijih. Poseban fokus stavljamo na promociju ljudskih i manjinskih prava,
razvoj obrazovanja i kulture, kao i unapređenje zdravstvene zaštite i kvaliteta života svih
građana. Aktivno učestvujemo u društvenim procesima, sa posebnim akcentom na praćenje
izbornih procesa i jačanje svesti o značaju demokratije i aktivnog građanstva. Kao
organizacija, učestvovali smo u posmatranju izbora u Nišu, Zaječaru, Kosjeriću, Negotinu,
Boru, Knjaževcu i Bajinoj Bašti.

## Tekst: glavna poruka na početnoj

- Naslov: ZAHTEVAMO VANREDNE IZBORE U NIŠU
- Dugme: Potpiši peticiju

## Tekst: stranica Potpiši peticiju

Pokrećemo ovu peticiju jer verujemo da Niš zaslužuje poštenu, odgovornu i transparentnu
vlast. U poslednje vreme svedoci smo ozbiljnih afera, sumnji na korupciju i hapšenja gradskih
funkcionera, što je dodatno narušilo poverenje građana u institucije koje bi trebalo da rade
u njihovom interesu.

Grad u kojem živimo ne sme da funkcioniše na osnovu ličnih interesa, netransparentnih
odluka i zloupotreba položaja. Niš mora biti grad u kojem se odluke donose u korist svih
građana, gde postoji odgovornost za javni novac i gde zakon važi jednako za sve.

Zato tražimo raspisivanje vanrednih lokalnih izbora kao jedini demokratski način da građani
ponovo odluče kome daju poverenje da vodi grad. Ova peticija je prilika da zajedno pokažemo
da želimo promenu, da želimo sistem koji funkcioniše i grad koji ima budućnost.

Ovo je pitanje dostojanstva, pravde i odgovornosti.

Zato, MORA SE MENJA.

### Forma peticije (polja)

| Polje | Tekst u polju / napomena |
|---|---|
| Ime | Upišite vaše ime |
| Prezime | Upišite vaše prezime |
| Grad | |
| Država | |
| Email | Nećemo prikazati vašu imejl adresu javno na mreži. |
| Broj telefona | Unesite Vaš broj telefona |
| Potpisujem zato što... (opciono) | |
| Dugme | Potpisujem peticiju |

Potpisi se čuvaju u WordPress adminu: Fluent Forms > Entries. To su lični podaci građana,
pa ih treba izvesti (Export, CSV) pre bilo kakvog gašenja ili selidbe i preneti u novi sistem
(`php artisan campaign:import-signatures`, vidi README).

## Meni i futer

- Meni: Početna, Potpiši peticiju
- Futer: © Copyright - Nova generacija | Design by Web Studio Pejcic
- Stranica Politika kolačića je generisana dodatkom Complianz. Na novom sajtu je nova,
  prilagođena novom sistemu.

## Slike

| Fajl | Gde se koristi | U novom sajtu |
|---|---|---|
| logo-site.png | logo u zaglavlju | public/images/logo.png |
| logo-site-white.png | beli logo (tamna pozadina) | public/images/logo-white.png |
| favicon.png | ikonica u tabu pregledača | public/images/favicon.png |
| univerzitet.jpg | početna | traka fotografija |
| 1.jpeg do 6.jpeg | početna (galerija) | traka fotografija / hero |
| spomen-park.jpg | stranica peticije | traka fotografija |
| Tvrdjava.jpg | stranica peticije | kampanja (peticija) |
| white-pattern-bg.jpg | pozadinska šara | public/images/pattern.jpg |

Nijedna slika nije imala alt tekst; u novom sajtu svaka fotografija ima alt polje.
Jedna fotografija (spomenik sa konjanikom, potpis "photo by master") nije korišćena jer ima vodeni
žig autora — upotreba tek uz dozvolu.

## Šta fali za novi sajt

Ovo trenutni sajt nema, a treba prikupiti pre pokretanja:

- Kontakt: email, telefon, adresa
- Matični broj i PIB udruženja
- Tim i organi udruženja (predsednik, upravni odbor), sa fotografijama
- Projekti i aktivnosti, posebno posmatranje izbora u 7 gradova (datumi, rezultati, fotografije)
- Pravi Facebook link
- Tekst za sekciju Pridruži se (u novom sajtu postoji privremeni tekst, menja se u adminu)
- Prve blog objave i osoba zadužena za pisanje
- Meta opis sajta

## Problemi trenutnog sajta (da se ne ponove)

- Ceo sadržaj je dupliran (posebna verzija za računar i telefon), pa Google vidi isti tekst dva puta
- Objava "Hello world!" je i dalje javna
- Facebook ikonica vodi na tuđu grupu
- Nema meta opisa ni alt tekstova
- Sajt ima samo jednu temu (peticija), nema priče o udruženju, projekata ni načina da se neko uključi
