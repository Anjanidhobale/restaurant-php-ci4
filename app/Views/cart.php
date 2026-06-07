<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Restaurant Cart</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
  h1 { margin-bottom: 20px; color: #333; font-size: 24px; }

  .container { display: flex; gap: 24px; max-width: 1000px; margin: auto; }

  .menu { flex: 1; }
  .menu h2 { margin-bottom: 12px; font-size: 18px; }

  .item-card {
    background: #fff; border-radius: 8px; padding: 16px;
    margin-bottom: 10px; display: flex; justify-content: space-between;
    align-items: center; box-shadow: 0 1px 4px rgba(0,0,0,0.1);
  }
  .item-card .name { font-weight: bold; font-size: 15px; }
  .item-card .price { color: #555; margin-top: 4px; font-size: 14px; }

  .add-btn {
    background: #e44d26; color: #fff; border: none;
    padding: 8px 20px; border-radius: 6px; cursor: pointer;
    font-size: 14px; font-weight: bold;
  }
  .add-btn:hover { background: #c0392b; }

  .cart {
    width: 340px; background: #fff; border-radius: 8px;
    padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    align-self: flex-start;
  }
  .cart h2 { margin-bottom: 16px; font-size: 18px; }

  .cart-item {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 10px;
  }
  .cart-item .info { flex: 1; }
  .cart-item .info strong { display: block; font-size: 14px; }
  .cart-item .info span { font-size: 12px; color: #777; }

  .qty-controls { display: flex; align-items: center; gap: 8px; margin: 0 10px; }
  .qty-btn {
    width: 26px; height: 26px; border-radius: 50%; border: 1px solid #ccc;
    background: #f0f0f0; cursor: pointer; font-size: 16px; line-height: 1;
  }
  .qty-btn:hover { background: #ddd; }

  .line-total { font-weight: bold; font-size: 14px; min-width: 50px; text-align: right; }

  .empty { color: #aaa; font-style: italic; text-align: center; padding: 20px 0; }

  .summary { margin-top: 16px; border-top: 2px solid #eee; padding-top: 14px; }
  .summary-row {
    display: flex; justify-content: space-between;
    margin-bottom: 8px; font-size: 14px;
  }
  .summary-row.grand { font-weight: bold; font-size: 16px; margin-top: 4px; }
  .summary-row.tax-row { color: #e44d26; }
</style>
</head>
<body>

<h1>🍽️ Restaurant Menu</h1>

<div class="container">
  <!-- MENU -->
  <div class="menu">
    <h2>Menu Items</h2>

    <div class="item-card">
      <div>
        <div class="name">Item 1</div>
        <div class="price">£10.00</div>
      </div>
      <button class="add-btn" onclick="addToCart(1, 'Item 1', 10.00)">Add</button>
    </div>

    <div class="item-card">
      <div>
        <div class="name">Item 2</div>
        <div class="price">£7.50</div>
      </div>
      <button class="add-btn" onclick="addToCart(2, 'Item 2', 7.50)">Add</button>
    </div>

    <div class="item-card">
      <div>
        <div class="name">Item 3</div>
        <div class="price">£5.00</div>
      </div>
      <button class="add-btn" onclick="addToCart(3, 'Item 3', 5.00)">Add</button>
    </div>

    <div class="item-card">
      <div>
        <div class="name">Item 4</div>
        <div class="price">£2.50</div>
      </div>
      <button class="add-btn" onclick="addToCart(4, 'Item 4', 2.50)">Add</button>
    </div>

    <div class="item-card">
      <div>
        <div class="name">Item 5</div>
        <div class="price">£3.00</div>
      </div>
      <button class="add-btn" onclick="addToCart(5, 'Item 5', 3.00)">Add</button>
    </div>
  </div>

  <!-- CART -->
  <div class="cart">
    <h2>🛒 Order Summary</h2>
    <div id="cart-items">
      <p class="empty">No items added yet.</p>
    </div>
    <div class="summary" id="summary" style="display:none">
      <div class="summary-row grand">
        <span>Total (Incl Tax):</span>
        <span id="total-incl">£0.00</span>
      </div>
      <div class="summary-row tax-row">
        <span>Tax (12.5%):</span>
        <span id="tax-amount">£0.00</span>
      </div>
      <div class="summary-row">
        <span>Total (Excl Tax):</span>
        <span id="total-excl">£0.00</span>
      </div>
    </div>
  </div>
</div>

<script>
  // Prices are INCLUSIVE of 12.5% tax
  // Tax portion = total × (12.5 / 112.5) = total / 9
  const TAX_RATE = 12.5;
  let cart = {};

  function addToCart(id, name, price) {
    if (cart[id]) {
      cart[id].qty++;
    } else {
      cart[id] = { name, price, qty: 1 };
    }
    render();
  }

  function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    render();
  }

  function render() {
    const container = document.getElementById('cart-items');
    const summary   = document.getElementById('summary');
    const keys = Object.keys(cart);

    if (keys.length === 0) {
      container.innerHTML = '<p class="empty">No items added yet.</p>';
      summary.style.display = 'none';
      return;
    }

    let totalIncl = 0;
    let html = '';

    keys.forEach(id => {
      const item = cart[id];
      const lineTotal = item.price * item.qty;
      totalIncl += lineTotal;
      html += `
        <div class="cart-item">
          <div class="info">
            <strong>${item.name}</strong>
            <span>£${item.price.toFixed(2)} each</span>
          </div>
          <div class="qty-controls">
            <button class="qty-btn" onclick="changeQty(${id}, -1)">−</button>
            <span>${item.qty}</span>
            <button class="qty-btn" onclick="changeQty(${id}, +1)">+</button>
          </div>
          <div class="line-total">£${lineTotal.toFixed(2)}</div>
        </div>`;
    });

    // Tax is inclusive: extract tax from total
    const taxAmt    = totalIncl * (TAX_RATE / (100 + TAX_RATE));
    const totalExcl = totalIncl - taxAmt;

    container.innerHTML = html;
    summary.style.display = 'block';
    document.getElementById('total-incl').textContent = '£' + totalIncl.toFixed(2);
    document.getElementById('tax-amount').textContent  = '£' + taxAmt.toFixed(2);
    document.getElementById('total-excl').textContent  = '£' + totalExcl.toFixed(2);
  }
</script>
</body>
</html>