DIDIM — kompletna paczka (PHP + Stripe) — 2025-08-11
=============================================================================

Co jest w środku?
- public/ (strony .php z ujednoliconym header/footer i czarno-białym stylem)
- api/ (PHP: create_checkout.php, webhook.php, config.php)
- assets/ (css/js/img)
- composer.json (Stripe SDK)

Jak uruchomić lokalnie / na serwerze (Apache/Nginx + PHP):
1) W katalogu projektu wykonaj: `composer install` (pobierze stripe/stripe-php do vendor/).
2) Ustaw zmienne środowiskowe w serwerze/hosting panelu:
   - STRIPE_SECRET_KEY = sk_test_...
   - STRIPE_WEBHOOK_SECRET = whsec_...
   - DOMAIN = https://twoja-domena.pl
3) Ustaw webhook w Stripe na: https://twoja-domena.pl/api/webhook.php
4) Wgraj swoje obrazki (podmień pliki w assets/img/brand i assets/img/menu — zachowaj nazwy plików).
5) Wejdź na /order.php — dodaj produkty i kliknij „Zamów i zapłać”.

Synchronizacja metody „Odbiór osobisty / Dostawa”:
- Działa globalnie przez localStorage.
- Wybór na jednej stronie automatycznie obowiązuje na drugiej.
- Wycena dostawy (+6 PLN) ustawia się automatycznie.

Miłej pracy! 💪