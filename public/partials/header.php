<?php /* wspólny nagłówek */ ?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo $pageTitle ?? 'DIDIM'; ?></title>
  <link rel="icon" href="/assets/img/brand/logo.png" type="image/png" />
  <link rel="stylesheet" href="/assets/css/styles.css" />
</head>
<body>
  <header class="header">
    <div class="container">
      <div class="topbar">
        <a class="brand" href="/index.php">
          <img id="brand-logo" src="/assets/img/brand/logo.png" alt="Logo" />
          <strong>DIDIM</strong>
        </a>
        <a class="cart-btn" href="/order.php">
          Koszyk <span class="cart-count">0</span>
        </a>
      </div>
      <nav class="links">
        <a href="/index.php">Start</a>
        <a href="/menu.php">Menu</a>
        <a href="/order.php">Zamówienie</a>
        <a href="/contact.php">Kontakt</a>
        <a href="/regulamin.php">Regulamin</a>
        <a href="/privacy.php">Prywatność</a>
      </nav>
    </div>
  </header>
