<?php $pageTitle = "Zamówienie — DIDIM"; include __DIR__."/partials/header.php"; ?>
<section class="section"><div class="container">
  <h1>Twoje zamówienie</h1>
  <div class="grid grid-2">
    <div>
      <h3>Dane klienta</h3>
      <label>Imię i nazwisko<input id="name" placeholder="Jan Kowalski"></label>
      <label>Telefon<input id="phone" placeholder="+48 600 000 000"></label>
      <div class="notice">Wybór sposobu realizacji (poniżej) jest wspólny dla całej strony i zapisuje się automatycznie.</div>
      <label>Sposób realizacji</label>
      <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px">
        <label><input type="radio" name="deliveryMethod" value="pickup"> Odbiór osobisty</label>
        <label><input type="radio" name="deliveryMethod" value="delivery"> Dostawa (+6 PLN)</label>
      </div>
      <div id="addr">
        <label>Ulica i nr<input id="street" placeholder="Przykładowa 10/2"></label>
        <label>Kod pocztowy<input id="zip" placeholder="00-000"></label>
        <label>Miasto<input id="city" placeholder="Warszawa"></label>
      </div>
    </div>
    <div>
      <h3>Podsumowanie</h3>
      <table class="table"><thead><tr><th>Produkt</th><th>Cena</th><th>Ilość</th><th>Suma</th><th></th></tr></thead><tbody id="order-items"></tbody></table>
      <div class="totals">
        <div>Razem: <strong id="sum-subtotal">0,00 PLN</strong></div>
        <div>Dostawa: <strong id="sum-delivery">0,00 PLN</strong></div>
        <div>Do zapłaty: <strong id="sum-total">0,00 PLN</strong></div>
      </div>
      <div style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap">
        <button id="payNow" class="cta">Zamów i zapłać</button>
        <button id="clearCart" class="cta" style="background:#000;color:#fff;border:1px solid var(--line)" onclick="localStorage.removeItem('cart_didim_php'); location.reload()">Wyczyść koszyk</button>
      </div>
      <p class="kicker">Zamówienia wyłącznie z płatnością online (Stripe Checkout).</p>
    </div>
  </div>
</div></section>
<?php include __DIR__."/partials/footer.php"; ?>
