<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

$endpoint_secret = getenv('STRIPE_WEBHOOK_SECRET') ?: 'whsec_xxx';

$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

try {
  $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
} catch(\UnexpectedValueException $e) {
  http_response_code(400); echo 'Invalid payload'; exit;
} catch(\Stripe\Exception\SignatureVerificationException $e) {
  http_response_code(400); echo 'Invalid signature'; exit;
}

if ($event->type === 'checkout.session.completed') {
  // TODO: zapisz status płatności w bazie, wyślij mail itd.
}

http_response_code(200);
echo 'ok';
