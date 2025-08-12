<?php
require 'header.php';
?>
<div class="topbar">
  <div class="brand">My Wallet</div>
  <div class="right">
    <a href="login.php" class="btn btn-light btn-sm">Login</a>
  </div>
</div>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-8">
      <h3>Crypto Prices (sorted by price: high → low)</h3>
      <div class="card card-crypto">
        <div class="card-body" id="crypto-list">
          <!-- JS will populate -->
          <p>Loading prices...</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <h5>Forex animation</h5>
      <!-- Put your animation or short video in assets/forex_animation.gif or .mp4 -->
      <img src="assets/forex_animation.gif" alt="Forex animation" class="img-fluid mb-2">
      <p class="text-muted small">Animated candlesticks or short video about Forex.</p>
    </div>
  </div>
</div>

<script>
// Fetch top coins from CoinGecko and display sorted by current_price desc
async function loadCryptos(){
  try {
    const res = await fetch('https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&per_page=50&page=1');
    const data = await res.json();
    // sort by current_price desc
    data.sort((a,b) => b.current_price - a.current_price);
    const container = document.getElementById('crypto-list');
    container.innerHTML = '';
    const table = document.createElement('table');
    table.className = 'table table-sm';
    table.innerHTML = '<thead><tr><th>Coin</th><th>Price (USD)</th><th>24h %</th></tr></thead>';
    const tbody = document.createElement('tbody');
    data.forEach(c => {
      const tr = document.createElement('tr');
      tr.innerHTML = `<td><img src="${c.image}" width="20" alt=""> ${c.name} (${c.symbol.toUpperCase()})</td>
                      <td>$${Number(c.current_price).toLocaleString()}</td>
                      <td>${c.price_change_percentage_24h ? c.price_change_percentage_24h.toFixed(2) + '%' : 'N/A'}</td>`;
      tbody.appendChild(tr);
    });
    table.appendChild(tbody);
    container.appendChild(table);
  } catch (err) {
    document.getElementById('crypto-list').innerHTML = '<p class="text-danger">Failed to load prices.</p>';
    console.error(err);
  }
}
loadCryptos();
</script>

<?php
require 'footer.php';
?>