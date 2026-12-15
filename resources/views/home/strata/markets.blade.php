@extends('home.strata.layout')

@section('title', 'Live Markets & Asset Desk — ' . ($settings->site_name ?? 'Vestara Capital'))

@section('content')
@php
    $siteName = $settings->site_name ?? 'Vestara Capital';
    $strata = $settings ? $settings->getStrataContent() : \App\Models\Settings::getStrataDefaults($siteName);
    $primaryUrl = auth()->check() ? route('mplans') : route('register');
@endphp

<main class="strata-inner-main">
  <!-- Hero Page Banner -->
  <section class="strata-page-banner">
    <div class="lp-container">
      <div class="strata-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Live Markets</span>
      </div>

      <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px;">
        <div>
          <h1 class="strata-page-title">
            Live <span class="lp-heading-accent">Markets</span> &amp; Asset Desk
          </h1>
          <p class="strata-page-lead">
            Real-time global liquidity pricing, interactive institutional charting, and multi-asset venue telemetry powering {{ $siteName }}'s market-neutral execution engine.
          </p>
        </div>
        <span class="strata-live-badge" id="marketFeedStatus">
          <span class="strata-live-dot" aria-hidden="true"></span>
          <span>Live Venue Telemetry</span>
        </span>
      </div>
    </div>
  </section>

  <section class="strata-inner-section">
    <div class="lp-container">
      <!-- Live Spot Watchlist Cards (Auto-updated via Public Spot Feed with Instant Fallback) -->
      <div class="strata-markets-strip" id="liveMarketsGrid" style="margin-bottom: 32px;">
        <button type="button" class="strata-market-card is-active" data-market-symbol="BINANCE:BTCUSDT" data-coin-id="bitcoin">
          <div class="strata-market-head">
            <span class="strata-market-sym">BTC / USDT</span>
            <span class="strata-market-delta is-up" data-coin-change="bitcoin">+2.14%</span>
          </div>
          <div class="strata-market-price" data-coin-price="bitcoin">$91,428.50</div>
          <div class="strata-market-sub">Bitcoin · Spot Benchmark</div>
        </button>

        <button type="button" class="strata-market-card" data-market-symbol="BINANCE:ETHUSDT" data-coin-id="ethereum">
          <div class="strata-market-head">
            <span class="strata-market-sym">ETH / USDT</span>
            <span class="strata-market-delta is-up" data-coin-change="ethereum">+1.85%</span>
          </div>
          <div class="strata-market-price" data-coin-price="ethereum">$3,452.10</div>
          <div class="strata-market-sub">Ethereum · Layer-1 Liquidity</div>
        </button>

        <button type="button" class="strata-market-card" data-market-symbol="BINANCE:SOLUSDT" data-coin-id="solana">
          <div class="strata-market-head">
            <span class="strata-market-sym">SOL / USDT</span>
            <span class="strata-market-delta is-up" data-coin-change="solana">+3.42%</span>
          </div>
          <div class="strata-market-price" data-coin-price="solana">$184.20</div>
          <div class="strata-market-sub">Solana · High-Throughput Rail</div>
        </button>

        <button type="button" class="strata-market-card" data-market-symbol="BINANCE:BNBUSDT" data-coin-id="binancecoin">
          <div class="strata-market-head">
            <span class="strata-market-sym">BNB / USDT</span>
            <span class="strata-market-delta is-up" data-coin-change="binancecoin">+0.95%</span>
          </div>
          <div class="strata-market-price" data-coin-price="binancecoin">$612.30</div>
          <div class="strata-market-sub">BNB · Exchange Settlement</div>
        </button>

        <button type="button" class="strata-market-card" data-market-symbol="BINANCE:XRPUSDT" data-coin-id="ripple">
          <div class="strata-market-head">
            <span class="strata-market-sym">XRP / USDT</span>
            <span class="strata-market-delta is-up" data-coin-change="ripple">+1.26%</span>
          </div>
          <div class="strata-market-price" data-coin-price="ripple">$2.18</div>
          <div class="strata-market-sub">XRP · Cross-Border Rail</div>
        </button>
      </div>

      <!-- Interactive Institutional Chart Container -->
      <div class="strata-glass-panel strata-chart-panel" style="margin-bottom: 32px;">
        <div class="strata-chart-toolbar">
          <div>
            <h2 class="strata-card-h3" style="margin-bottom: 4px;" id="activeChartTitle">BTC / USDT — Institutional Spot Chart</h2>
            <p class="strata-card-p" style="font-size: 13px;">Click any asset card above or switch pairs below to inspect real-time candlestick depth.</p>
          </div>
          <div class="strata-chart-tabs" role="tablist" aria-label="Select chart pair">
            <button type="button" class="strata-chart-tab is-active" data-chart-pair="BINANCE:BTCUSDT" data-chart-label="BTC / USDT">BTC</button>
            <button type="button" class="strata-chart-tab" data-chart-pair="BINANCE:ETHUSDT" data-chart-label="ETH / USDT">ETH</button>
            <button type="button" class="strata-chart-tab" data-chart-pair="BINANCE:SOLUSDT" data-chart-label="SOL / USDT">SOL</button>
            <button type="button" class="strata-chart-tab" data-chart-pair="BINANCE:BNBUSDT" data-chart-label="BNB / USDT">BNB</button>
            <button type="button" class="strata-chart-tab" data-chart-pair="BINANCE:XRPUSDT" data-chart-label="XRP / USDT">XRP</button>
          </div>
        </div>

        <div class="strata-tv-frame" id="strataTvChartMount" aria-label="Interactive live cryptocurrency market chart"></div>
      </div>

      <!-- Desk Telemetry Metrics -->
      <div class="strata-grid-4" style="margin-bottom: 32px;">
        <div class="strata-stat-card">
          <div class="strata-stat-num">{{ $strata['stat_1_value'] }}</div>
          <div class="strata-stat-lbl" style="text-transform: capitalize;">Assets {{ $strata['stat_1_label'] }}</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">&lt; 14ms</div>
          <div class="strata-stat-lbl">Cross-Venue Routing Latency</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">1:1</div>
          <div class="strata-stat-lbl">Segregated Custody Backing</div>
        </div>
        <div class="strata-stat-card">
          <div class="strata-stat-num">{{ $strata['stat_3_value'] }}</div>
          <div class="strata-stat-lbl">Order-Router Uptime SLA</div>
        </div>
      </div>

      <!-- Execution Architecture Capabilities -->
      <div class="strata-grid-3">
        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
          </div>
          <h3 class="strata-card-h3">Market-Neutral Spreads</h3>
          <p class="strata-card-p">Our routing desk harvests cross-exchange order-book spreads and funding basis inefficiencies without exposing principal to directional speculation.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
          </div>
          <h3 class="strata-card-h3">Deep Multi-Venue Liquidity</h3>
          <p class="strata-card-p">Connected settlement corridors spanning major spot and stablecoin venues ensure instant deposits, automated yield credits, and rapid withdrawals.</p>
        </div>

        <div class="strata-glass-panel">
          <div class="strata-card-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          </div>
          <h3 class="strata-card-h3">Automated Risk Guardrails</h3>
          <p class="strata-card-p">Continuous collateral monitoring and automated circuit breakers ring-fence vault capital during abnormal volatility spikes across global markets.</p>
        </div>
      </div>

      <!-- Bottom CTA Band -->
      <div class="strata-cta-band">
        <div>
          <h3 class="strata-card-h3" style="font-size: 24px; margin-bottom: 6px;">Put global market liquidity to work for your portfolio</h3>
          <p class="strata-card-p">Explore active investment packages engineered for automated scheduled returns and protected principal.</p>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <a href="{{ route('frontend.plans') }}" class="lp-btn-violet">
            <span>Explore Investment Plans</span>
            <span aria-hidden="true">→</span>
          </a>
          <a href="{{ $primaryUrl }}" class="lp-link-ghost" style="padding: 12px 18px;">
            {{ auth()->check() ? 'Open Dashboard' : 'Create Account' }}
          </a>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection

@section('scripts')
<script>
  (function () {
    var currentSymbol = 'BINANCE:BTCUSDT';
    var mountEl = document.getElementById('strataTvChartMount');
    var titleEl = document.getElementById('activeChartTitle');
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-market-symbol]'));
    var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-chart-pair]'));

    function getActiveTheme() {
      return document.documentElement.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
    }

    function renderTradingViewChart(symbol) {
      if (!mountEl) return;
      currentSymbol = symbol || currentSymbol;
      var theme = getActiveTheme();
      mountEl.innerHTML = '';

      var container = document.createElement('div');
      container.className = 'tradingview-widget-container';
      container.style.width = '100%';
      container.style.height = '100%';

      var widgetDiv = document.createElement('div');
      widgetDiv.className = 'tradingview-widget-container__widget';
      widgetDiv.style.width = '100%';
      widgetDiv.style.height = '100%';
      container.appendChild(widgetDiv);

      var script = document.createElement('script');
      script.type = 'text/javascript';
      script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js';
      script.async = true;
      script.textContent = JSON.stringify({
        autosize: true,
        symbol: currentSymbol,
        interval: '60',
        timezone: 'Etc/UTC',
        theme: theme,
        style: '1',
        locale: 'en',
        hide_top_toolbar: false,
        hide_legend: false,
        allow_symbol_change: true,
        save_image: false,
        calendar: false,
        backgroundColor: theme === 'light' ? '#ffffff' : '#0f0e18',
        gridColor: theme === 'light' ? 'rgba(20, 17, 38, 0.06)' : 'rgba(255, 255, 255, 0.06)',
        support_host: 'https://www.tradingview.com'
      });

      container.appendChild(script);
      mountEl.appendChild(container);
    }

    function selectPair(symbol, label) {
      cards.forEach(function (c) {
        c.classList.toggle('is-active', c.getAttribute('data-market-symbol') === symbol);
      });
      tabs.forEach(function (t) {
        t.classList.toggle('is-active', t.getAttribute('data-chart-pair') === symbol);
      });
      if (titleEl && label) {
        titleEl.textContent = label + ' — Institutional Spot Chart';
      }
      renderTradingViewChart(symbol);
    }

    cards.forEach(function (card) {
      card.addEventListener('click', function () {
        var sym = card.getAttribute('data-market-symbol');
        var symLabel = card.querySelector('.strata-market-sym');
        selectPair(sym, symLabel ? symLabel.textContent.trim() : sym);
      });
    });

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        selectPair(tab.getAttribute('data-chart-pair'), tab.getAttribute('data-chart-label'));
      });
    });

    // Re-sync chart palette whenever user toggles Light / Dark view
    var observer = new MutationObserver(function (mutations) {
      for (var i = 0; i < mutations.length; i++) {
        if (mutations[i].attributeName === 'data-theme') {
          renderTradingViewChart(currentSymbol);
          break;
        }
      }
    });
    observer.observe(document.documentElement, { attributes: true });

    // Fetch live spot prices (graceful fallback if offline/rate-limited)
    function refreshLivePrices() {
      fetch('https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,solana,binancecoin,ripple&vs_currencies=usd&include_24hr_change=true')
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (data) {
          if (!data) return;
          Object.keys(data).forEach(function (id) {
            var item = data[id];
            if (!item || typeof item.usd !== 'number') return;
            var priceEl = document.querySelector('[data-coin-price="' + id + '"]');
            var changeEl = document.querySelector('[data-coin-change="' + id + '"]');
            if (priceEl) {
              var decimals = item.usd >= 100 ? 2 : (item.usd >= 1 ? 2 : 4);
              priceEl.textContent = '$' + item.usd.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            }
            if (changeEl && typeof item.usd_24h_change === 'number') {
              var ch = item.usd_24h_change;
              changeEl.textContent = (ch >= 0 ? '+' : '') + ch.toFixed(2) + '%';
              changeEl.classList.toggle('is-up', ch >= 0);
              changeEl.classList.toggle('is-down', ch < 0);
            }
          });
        })
        .catch(function () {});
    }

    renderTradingViewChart(currentSymbol);
    refreshLivePrices();
    setInterval(refreshLivePrices, 60000);
  })();
</script>
@endsection
