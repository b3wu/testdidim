<?php
// Uzupełnij swoje klucze i domenę:
define('STRIPE_SECRET_KEY', getenv('STRIPE_SECRET_KEY') ?: 'sk_test_xxx');
define('DOMAIN', getenv('DOMAIN') ?: 'https://twoja-domena.pl');

// Uwaga: Zainstaluj zależności: composer require stripe/stripe-php
