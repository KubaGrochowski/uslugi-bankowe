# Strona: Tomasz Suski - Usługi Bankowe

Strona statyczna z jednym skryptem PHP do formularza. Wgraj pliki na hosting z PHP (bez `.claude`, `propozycje`, `README.md` i `konfiguracja.przyklad.php`), a do tego ręcznie `konfiguracja.php` (punkt 2).

## 1. Stałe w `script.js`

| Stała | Na co zmienić |
| --- | --- |
| `BANK_NAME` | nazwa banku w mianowniku; wstawia się wszędzie na stronie |
| `FORM_ENDPOINT` | skrypt formularza, `wyslij.php`; zwykle nie trzeba zmieniać |

Na GitHub Pages PHP nie działa, więc tam formularz tylko informuje, że to wersja podglądowa i nic nie wysłał.

## 2. Formularz: `wyslij.php` i `konfiguracja.php`

1. Skopiuj `konfiguracja.przyklad.php` jako `konfiguracja.php` i wpisz:
   - `odbiorca`: adres, na który mają przychodzić zgłoszenia (nie jest widoczny na stronie),
   - `nadawca`: adres w domenie strony, np. `formularz@twojadomena.pl`; najlepiej załóż taką skrzynkę na hostingu, inaczej maile mogą trafiać do spamu.
2. Wgraj `konfiguracja.php` na serwer obok `wyslij.php`. Ten plik jest w `.gitignore` i nie trafia do repozytorium, bo repozytorium jest publiczne.
3. Na hostingu sprawdź, czy domena ma ustawiony rekord SPF (zwykle hosting robi to sam).
4. Wyślij zgłoszenie testowe. W skrzynce „Odpowiedz” trafia od razu do osoby z formularza.

Skrypt sprawdza pola tak samo jak strona, odrzuca boty (ukryte pole) i przyjmuje najwyżej 5 zgłoszeń z jednego adresu IP w ciągu 10 minut (`limit` w konfiguracji).

## 3. „Znajdź i zamień” w całym folderze

| Placeholder | Na co zmienić |
| --- | --- |
| `kubagrochowski.github.io/uslugi-bankowe` | własna domena, gdy ją podłączysz |
| `ING Bank Śląski S.A.` | jak `BANK_NAME`; tekst widoczny bez JavaScriptu |
| `9:00–17:00` i `Mo-Fr 09:00-17:00` | godziny pracy (strona i dane strukturalne) |

Dane firmy są już wpisane: Tomasz Suski - Usługi Bankowe, NIP 525-249-19-22. Strona celowo nie podaje adresu e-mail (kontakt telefonem albo przez formularz), adresu ani numeru KNF (według klienta nie jest wymagany).

## 4. Zdjęcie w folderze `img`

| Plik | Wymiary |
| --- | --- |
| `doradca.webp` | 800 × 880, portret |

`og.png` nie zawiera danych klienta i może zostać.

## 5. Animacje

| Plik | Co robi |
| --- | --- |
| `miasto.js` | żyjące miasto na starcie i ulica nad stopką (canvas) |
| `ruch.js` | przejścia między sekcjami, wejścia elementów, lista etapów z tramwajem |

Przycisk pauzy zatrzymuje ruch tła. Gdy ktoś ma w systemie wyłączone animacje, strona jest nieruchoma i w pełni czytelna.

Po zmianie `style.css` lub plików `.js` podbij numer `?v=` w linkach w `index.html` i w `polityka-prywatnosci.html`. Wtedy przeglądarki od razu pobiorą nowe pliki zamiast trzymać stare przez 10 minut.

## 6. Fonty

Anton, Onest i IBM Plex Mono leżą w folderze `fonts` (tylko znaki łacińskie z polskimi), podłączone w `style.css`. Strona nie łączy się z Google Fonts. Licencja: `fonts/OFL.txt`.

## 7. SEO

- Tytuł, opis i nagłówek H1 celują w frazy „kredyt dla wspólnoty mieszkaniowej” i „kredyt na remont wspólnoty”.
- Dane strukturalne (JSON-LD w `index.html`): WebSite, FinancialService i Person.
- Po przeniesieniu na własną domenę:
  1. Podmień adres github.io we wszystkich plikach `.html` oraz w `sitemap.xml`, `robots.txt` i `llms.txt` („Znajdź i zamień” w całym folderze).
  2. Zmień w `index.html` i w czterech poradnikach `noindex, follow` na `index, follow, max-image-preview:large`.
  3. Dodaj domenę w Google Search Console i zgłoś `sitemap.xml`.
  4. Załóż profil firmy w Google (Google Business Profile) jako firma działająca w terenie, bez adresu: Warszawa i cała Polska, kategoria związana z usługami finansowymi, telefon i adres strony. To najważniejsze dla wyników lokalnych.
  5. Proś zadowolonych klientów o opinie w profilu Google. Nie wpisuj opinii na stronę, dopóki nie są prawdziwe.

## 8. Poradniki (podstrony)

Cztery podstrony pod konkretne wyszukiwania: `kredyt-na-remont-wspolnoty.html`, `refinansowanie-kredytu-wspolnoty.html`, `rachunek-dla-wspolnoty.html` i `platnosci-masowe-dla-wspolnoty.html`. Każda ma krótkie „W skrócie”, najczęstsze pytania (też w danych strukturalnych FAQPage, które chętnie cytują wyszukiwarki i AI) i przycisk do formularza, który od razu zaznacza właściwy temat (`./?temat=01#kontakt`). Linki do nich są pod ofertą i w stopce. Treści warto dać Tomkowi do przeczytania, bo opisują jego pracę.

`llms.txt` to krótki opis strony dla asystentów AI.

## 9. Przed publikacją

- Sprawdź tekst „O mnie” i politykę prywatności (zawiera też informację o cookies). To wzór, powinien go przejrzeć prawnik.
- Wyślij zgłoszenie testowe i sprawdź skrzynkę, także spam.
- Strona działa na GitHub Pages: https://kubagrochowski.github.io/uslugi-bankowe/
- Na razie jest ukryta przed Google. Po uzupełnieniu danych zmień w `index.html` `noindex, follow` na `index, follow, max-image-preview:large`.
- Po publikacji zgłoś `sitemap.xml` w Google Search Console.
