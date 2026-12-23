<?php
/*
 * Ustawienia formularza kontaktowego.
 *
 * 1. Skopiuj ten plik jako konfiguracja.php (w tym samym folderze co wyslij.php).
 * 2. Wpisz prawdziwe adresy.
 * 3. Wgraj konfiguracja.php na serwer ręcznie. Ten plik NIE trafia do repozytorium
 *    (jest w .gitignore), więc adresy nie będą publicznie widoczne.
 */
return [
    // Gdzie mają przychodzić zgłoszenia (adres nie jest widoczny na stronie)
    'odbiorca' => 'adres-odbiorcy@example.com',

    // Z jakiego adresu wychodzi mail. Musi być w domenie strony, np. formularz@twojadomena.pl,
    // inaczej poczta może trafiać do spamu. Najlepiej założyć taką skrzynkę na hostingu.
    'nadawca' => 'formularz@twojadomena.pl',

    // Nazwa nadawcy widoczna w skrzynce odbiorcy
    'nazwa_nadawcy' => 'Formularz ze strony',

    // Temat maila; na końcu doklejany jest wybrany temat zgłoszenia
    'temat' => 'Nowe zgłoszenie ze strony',

    // Ile zgłoszeń z jednego adresu IP w ciągu 10 minut (ochrona przed zasypaniem skrzynki)
    'limit' => 5,
];
