# Strona: Tomasz Suski - Usługi Bankowe

Statyczna strona: wgraj pliki na dowolny hosting (bez `.claude`, `propozycje` i `README.md`).

## 1. Stałe w `script.js`

| Stała | Na co zmienić |
| --- | --- |
| `BANK_NAME` | nazwa banku w mianowniku; wstawia się wszędzie na stronie |
| `FORM_ENDPOINT` | adres formularza, np. `https://formspree.io/f/abcd1234` |

Dopóki `FORM_ENDPOINT` zawiera `TWOJE_ID`, formularz informuje, że zgłoszenie nie zostało wysłane.

## 2. „Znajdź i zamień” w całym folderze

| Placeholder | Na co zmienić |
| --- | --- |
| `kubagrochowski.github.io/uslugi-bankowe` | własna domena, gdy ją podłączysz |
| `[okres przechowywania]` | polityka prywatności, np. 12 miesięcy |
| `ING Bank Śląski S.A.` | jak `BANK_NAME`; tekst widoczny bez JavaScriptu |
| `9:00–17:00` i `Mo-Fr 09:00-17:00` | godziny pracy (strona i dane strukturalne) |

Dane firmy są już wpisane: Tomasz Suski - Usługi Bankowe, NIP 525-249-19-22, e-mail tomasz.suski@przedstawiciel.ing.pl. Strona celowo nie podaje adresu ani numeru KNF (według klienta nie jest wymagany).

## 3. Zdjęcie w folderze `img`

| Plik | Wymiary |
| --- | --- |
| `doradca.webp` | 800 × 880, portret |

`og.png` nie zawiera danych klienta i może zostać.

## 4. Animacje

| Plik | Co robi |
| --- | --- |
| `miasto.js` | żyjące miasto na starcie i ulica nad stopką (canvas) |
| `ruch.js` | przejścia między sekcjami, wejścia elementów, lista etapów z tramwajem |

Przycisk pauzy zatrzymuje ruch tła. Gdy ktoś ma w systemie wyłączone animacje, strona jest nieruchoma i w pełni czytelna.

Po zmianie `style.css` lub plików `.js` podbij numer `?v=` w linkach w `index.html` i w `polityka-prywatnosci.html`. Wtedy przeglądarki od razu pobiorą nowe pliki zamiast trzymać stare przez 10 minut.

## 5. Fonty

Anton, Onest i IBM Plex Mono leżą w folderze `fonts` (tylko znaki łacińskie z polskimi), podłączone w `style.css`. Strona nie łączy się z Google Fonts. Licencja: `fonts/OFL.txt`.

## 6. Przed publikacją

- Sprawdź tekst „O mnie” i politykę prywatności (zawiera też informację o cookies). To wzór, powinien go przejrzeć prawnik.
- Wyślij zgłoszenie testowe i sprawdź skrzynkę, także spam.
- Strona działa na GitHub Pages: https://kubagrochowski.github.io/uslugi-bankowe/
- Na razie jest ukryta przed Google. Po uzupełnieniu danych zmień w `index.html` `noindex, follow` na `index, follow, max-image-preview:large`.
- Po publikacji zgłoś `sitemap.xml` w Google Search Console.
