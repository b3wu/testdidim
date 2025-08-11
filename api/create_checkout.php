<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

header('Content-Type: application/json');

try {
  \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
  $raw = file_get_contents('php://input');
  $body = json_decode($raw, true);
  $cart = $body['cart'] ?? [];
  if (!is_array($cart) || count($cart) === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Cart is empty']);
    exit;
  }
  $delivery = isset($body['delivery']) ? floatval($body['delivery']) : 0;
  $currency = $body['currency'] ?? 'pln';

  $line_items = [];
  foreach ($cart as $it) {
    $name = $it['name'] ?? 'Produkt';
    $price = isset($it['price']) ? floatval($it['price']) : 0;
    $qty = isset($it['qty']) ? intval($it['qty']) : 1;
    $line_items[] = [
      'price_data' => [
        'currency' => $currency,
        'product_data' => ['name' => $name],
        'unit_amount' => intval(round($price * 100))
      ],
      'quantity' => max(1, $qty),
    ];
  }
  if ($delivery > 0) {
    $line_items[] = [
      'price_data' => [
        'currency' => $currency,
        'product_data' => ['name' => 'Dostawa'],
        'unit_amount' => intval(round($delivery * 100))
      ],
      'quantity' => 1,
    ];
  }

  $session = \Stripe\Checkout\Session::create([
    'mode' => 'payment',
    'line_items' => $line_items,
    'success_url' => DOMAIN . '/success.php?session_id={CHECKOUT_SESSION_ID}',
    'cancel_url'  => DOMAIN . '/cancel.php',
  ]);

  echo json_encode(['url' => $session->url]);
} catch (\Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
