/* ---------- Ustawienia do podmiany ---------- */
const BANK_NAME = 'ING Bank Śląski S.A.';
// Skrypt PHP na serwerze strony; adres odbiorcy jest w konfiguracja.php
const FORM_ENDPOINT = 'wyslij.php';

/* ---------- Dane wspólne dla wszystkich podstron ---------- */
document.querySelectorAll('[data-bank]').forEach((el) => { el.textContent = BANK_NAME; });
document.querySelectorAll('[data-year]').forEach((el) => { el.textContent = new Date().getFullYear(); });

/* ---------- Menu mobilne ---------- */
const burger = document.querySelector('.burger');
if (burger) initMenu();

function initMenu() {
  const menu = document.getElementById('menu');
  const isOpen = () => menu.classList.contains('open');
  const toggle = (open) => {
    burger.setAttribute('aria-expanded', String(open));
    menu.classList.toggle('open', open);
  };

  burger.addEventListener('click', () => toggle(!isOpen()));
  menu.addEventListener('click', ({ target }) => { if (target.closest('a')) toggle(false); });
  document.addEventListener('click', ({ target }) => { if (isOpen() && !target.closest('.top')) toggle(false); });
  document.addEventListener('keydown', ({ key }) => {
    if (key === 'Escape' && isOpen()) { toggle(false); burger.focus(); }
  });
}

/* ---------- Formularz ---------- */
const form = document.getElementById('form');
if (form) initForm();

function initForm() {
  const fields = form.elements;
  const status = document.getElementById('status');
  const done = document.getElementById('done');
  const button = form.querySelector('button[type=submit]');
  const phone = document.querySelector('[data-phone]').textContent;

  const rules = {
    oferta: () => (fields.oferta.value ? '' : 'Wybierz jedną z trzech ofert.'),
    imie: () => (fields.imie.value.trim().length > 1 ? '' : 'Wpisz swoje imię.'),
    telefon: () => {
      const digits = fields.telefon.value.replace(/[\s().-]/g, '');
      if (!digits) return 'Wpisz numer telefonu.';
      return /^(?:\+48|0048|48)?[1-9]\d{8}$/.test(digits) ? '' : 'Podaj polski numer: 9 cyfr, np. 600 100 200.';
    },
    email: () => {
      const value = fields.email.value.trim();
      if (!value) return 'Wpisz adres e-mail.';
      return /^[^\s@]+@[^\s@]+\.[^\s@.]{2,}$/.test(value) ? '' : 'Sprawdź adres e-mail, np. anna@poczta.pl.';
    },
    zgoda: () => (fields.zgoda.checked ? '' : 'Zaznacz zgodę, żeby wysłać zgłoszenie.'),
  };
  const isChoice = (el) => el.type === 'radio' || el.type === 'checkbox';

  // Ustawia stan pola: błąd albo poprawne
  const check = (name) => {
    const message = rules[name]();
    const error = document.getElementById(`e-${name}`);
    error.textContent = message;
    error.parentElement.classList.toggle('bad', Boolean(message));
    error.parentElement.classList.toggle('good', !message);
    if (fields[name] instanceof Element) fields[name].setAttribute('aria-invalid', String(Boolean(message)));
    return !message;
  };

  const say = (message) => { status.textContent = message; };

  form.noValidate = true;

  // Przy temacie „Rachunek” (03) pole kwoty kredytu jest ukryte i nie jest wysyłane
  const amountField = document.getElementById('pole-kwota');
  const syncAmount = () => {
    const account = fields.oferta.value.startsWith('03');
    amountField.hidden = account;
    fields.kwota.disabled = account;
  };
  form.querySelectorAll('[name=oferta]').forEach((radio) => radio.addEventListener('change', syncAmount));
  syncAmount();

  // „Wybieram tę ofertę” zaznacza kafelek, a przewija zwykły link do #kontakt
  document.querySelectorAll('[data-offer]').forEach((link) => {
    link.addEventListener('click', () => {
      form.querySelector(`[data-no="${link.dataset.offer}"]`).checked = true;
      check('oferta');
      syncAmount();
    });
  });

  // Link z poradnika: ./?temat=02#kontakt zaznacza od razu właściwy kafelek
  const temat = new URLSearchParams(location.search).get('temat');
  const kafelek = temat && form.querySelector(`[data-no="${CSS.escape(temat)}"]`);
  if (kafelek) { kafelek.checked = true; syncAmount(); }

  // Sprawdzamy po wyjściu z wypełnionego pola, a błąd znika od razu po poprawce
  form.addEventListener('focusout', ({ target }) => {
    if (rules[target.name] && !isChoice(target) && target.value) check(target.name);
  });
  form.addEventListener('input', ({ target }) => {
    if (target.name === 'kwota') formatAmount(target);
    else if (rules[target.name] && (isChoice(target) || target.closest('.bad, .good'))) check(target.name);
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (button.disabled) return;
    say('');

    const invalid = Object.keys(rules).filter((name) => !check(name));
    if (invalid.length) {
      say(invalid.length === 1 ? 'Popraw zaznaczone pole.' : `Popraw zaznaczone pola (${invalid.length}).`);
      const first = fields[invalid[0]];
      (first instanceof Element ? first : first[0]).focus();
      return;
    }

    // GitHub Pages nie uruchamia PHP: tam formularz tylko informuje, że nic nie wysłał
    if (location.hostname.endsWith('github.io')) {
      say(`To wersja podglądowa strony, formularz zacznie działać na docelowym serwerze. Zgłoszenie nie zostało wysłane. Zadzwoń: ${phone}.`);
      return;
    }

    const data = new FormData(form);
    if (fields.kwota.value && !fields.kwota.disabled) data.set('kwota', `${fields.kwota.value} zł`);

    button.disabled = true;
    button.textContent = 'Wysyłam…';
    try {
      const response = await fetch(FORM_ENDPOINT, { method: 'POST', body: data, headers: { Accept: 'application/json' } });
      const result = await response.json().catch(() => ({}));
      if (!response.ok || !result.ok) throw Object.assign(new Error(`HTTP ${response.status}`), { reason: result.blad });
      form.hidden = true;
      done.hidden = false;
      done.focus();
    } catch (error) {
      const reason = error.reason ? ` ${error.reason}` : '';
      say(`Nie udało się wysłać zgłoszenia.${reason} Spróbuj ponownie albo zadzwoń: ${phone}.`);
    } finally {
      button.disabled = false;
      button.textContent = 'Wyślij zgłoszenie';
    }
  });
}

// 350000 → 350 000, z zachowaniem pozycji kursora
function formatAmount(input) {
  const digitsBefore = input.value.slice(0, input.selectionStart).replace(/\D/g, '').length;
  const digits = input.value.replace(/\D/g, '').replace(/^0+/, '').slice(0, 8);
  input.value = digits.replace(/\B(?=(\d{3})+$)/g, ' ');
  let caret = 0;
  for (let seen = 0; seen < digitsBefore && caret < input.value.length; caret += 1) {
    if (/\d/.test(input.value[caret])) seen += 1;
  }
  input.setSelectionRange(caret, caret);
}
