<?php
/*
 * Wysyłka formularza kontaktowego e-mailem z serwera strony.
 * Ustawienia (adresy) są w konfiguracja.php, którego nie ma w repozytorium.
 * Odpowiada w JSON: {"ok": true} albo {"ok": false, "blad": "..."}.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function odpowiedz(int $kod, array $dane): void
{
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

function blad(int $kod, string $tekst): void
{
    odpowiedz($kod, ['ok' => false, 'blad' => $tekst]);
}

// Usuwa znaki sterujące; nowe linie zostają tylko tam, gdzie pozwolimy
function czysty(string $tekst, bool $wiele_linii = false): string
{
    $tekst = str_replace(["\r\n", "\r"], "\n", $tekst);
    $tekst = preg_replace($wiele_linii ? '/[^\P{C}\n]/u' : '/\p{C}/u', '', $tekst) ?? '';
    return trim($tekst);
}

// Liczba znaków (bez rozszerzenia mbstring, którego nie każdy hosting ma)
function dlugosc(string $tekst): int
{
    return (int) preg_match_all('/./su', $tekst);
}

function pole(string $nazwa): string
{
    $wartosc = $_POST[$nazwa] ?? '';
    return is_string($wartosc) ? $wartosc : '';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    blad(405, 'Ten adres przyjmuje tylko zgłoszenia z formularza.');
}

$plik_konfiguracji = __DIR__ . '/konfiguracja.php';
if (!is_file($plik_konfiguracji)) {
    blad(500, 'Brak pliku konfiguracja.php na serwerze.');
}
$k = require $plik_konfiguracji;
$odbiorca = (string) ($k['odbiorca'] ?? '');
$nadawca = (string) ($k['nadawca'] ?? '');
if (!filter_var($odbiorca, FILTER_VALIDATE_EMAIL) || !filter_var($nadawca, FILTER_VALIDATE_EMAIL)) {
    blad(500, 'Nieprawidłowe adresy w konfiguracja.php.');
}

// Pułapka na boty: ludzie tego pola nie widzą. Udajemy sukces, nic nie wysyłamy.
if (pole('_gotcha') !== '') {
    odpowiedz(200, ['ok' => true]);
}

// Limit zgłoszeń z jednego IP w ciągu 10 minut
$limit = max(1, (int) ($k['limit'] ?? 5));
$plik_limitu = sys_get_temp_dir() . '/formularz-' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . __DIR__) . '.json';
$teraz = time();
$proby = is_file($plik_limitu) ? (json_decode((string) file_get_contents($plik_limitu), true) ?: []) : [];
$proby = array_values(array_filter($proby, fn($t) => is_int($t) && $t > $teraz - 600));
if (count($proby) >= $limit) {
    blad(429, 'Za dużo zgłoszeń w krótkim czasie. Spróbuj za kilka minut albo zadzwoń.');
}

// Sprawdzenie pól (te same zasady co w script.js)
$tematy = [
    '01' => 'Kredyt inwestycyjny',
    '02' => 'Konsolidacja (refinansowanie kredytu)',
    '03' => 'Rachunek (oszczędnościowy, płatności masowe)',
];
$nr = substr(pole('oferta'), 0, 2);
$imie = czysty(pole('imie'));
$telefon = czysty(pole('telefon'));
$email = czysty(pole('email'));
$kwota = preg_replace('/\D/', '', pole('kwota')) ?? '';
$wiadomosc = czysty(pole('wiadomosc'), true);

$bledy = [];
if (!isset($tematy[$nr])) $bledy[] = 'temat';
if (dlugosc($imie) < 2 || dlugosc($imie) > 80) $bledy[] = 'imię';
if (!preg_match('/^(?:\+48|0048|48)?[1-9]\d{8}$/', preg_replace('/[\s().-]/', '', $telefon) ?? '')) $bledy[] = 'telefon';
if (dlugosc($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $bledy[] = 'e-mail';
if (pole('zgoda') !== 'tak') $bledy[] = 'zgoda';
if (dlugosc($wiadomosc) > 2000) $bledy[] = 'wiadomość';
if ($bledy) {
    blad(400, 'Sprawdź pola: ' . implode(', ', $bledy) . '.');
}

$temat = $tematy[$nr];
if ($nr === '03' || strlen($kwota) > 9) $kwota = '';
$kwota_tekst = $kwota === '' ? '–' : number_format((int) $kwota, 0, ',', ' ') . ' zł';

$tresc = implode("\n", [
    "Temat: $temat",
    "Imię: $imie",
    "Telefon: $telefon",
    "E-mail: $email",
    "Szacowana kwota kredytu: $kwota_tekst",
    '',
    'Wiadomość:',
    $wiadomosc === '' ? '–' : $wiadomosc,
    '',
    '---',
    'Zgoda na przetwarzanie danych: tak',
    'Wysłano: ' . date('Y-m-d H:i'),
]);

$koduj = fn(string $t) => '=?UTF-8?B?' . base64_encode($t) . '?=';
$naglowki = implode("\r\n", [
    'From: ' . $koduj((string) ($k['nazwa_nadawcy'] ?? 'Formularz ze strony')) . " <$nadawca>",
    'Reply-To: ' . $koduj($imie) . " <$email>",
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);
$tytul = $koduj((string) ($k['temat'] ?? 'Nowe zgłoszenie ze strony') . ': ' . $temat);

$wyslano = mail($odbiorca, $tytul, $tresc, $naglowki, '-f' . $nadawca);
if (!$wyslano) {
    // Niektóre serwery nie pozwalają ustawić nadawcy koperty; próbujemy bez tego
    $wyslano = mail($odbiorca, $tytul, $tresc, $naglowki);
}
if (!$wyslano) {
    blad(500, 'Serwer nie wysłał wiadomości.');
}

$proby[] = $teraz;
@file_put_contents($plik_limitu, json_encode($proby), LOCK_EX);
odpowiedz(200, ['ok' => true]);
