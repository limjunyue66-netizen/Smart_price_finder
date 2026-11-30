<?php
require_once __DIR__ . '/app/bootstrap.php';
$searchesRemaining = \App\Config::getSearchesRemaining();
$monthlyLimit = \App\Config::get('monthly_limit', 250);

// Compute accurate base path
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$basePath = ($scriptDir === '/' || $scriptDir === '\\') ? '' : rtrim($scriptDir, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Malaysia Smart Price Finder - Real-Time Malaysia Price Comparison</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;850&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $basePath ?>/public/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%231d4ed8'><path d='M12 2L3 7v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-9-5zm-2 16l-4-4 1.41-1.41L10 15.17l6.59-6.59L18 10l-8 8z'/></svg>">
  <script>
    window.APP_BASE_URL = "<?= $basePath ?>";
    window.API_BASE = "<?= $basePath ?>/routes/api.php";
  </script>
</head>
<body>

  <!-- Site Header -->
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand-logo" id="brandLogo" title="Back to Home">
        <div class="brand-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <path d="m9 12 2 2 4-4"></path>
          </svg>
        </div>
        <div class="brand-text">
          <span class="line1">MALAYSIA SMART</span>
          <span class="line2">PRICE FINDER</span>
        </div>
      </div>

      <div class="header-right">
        <div class="quota-pill">
          <svg class="quota-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="12 6 12 12 16 14"></polyline>
          </svg>
          <span>Searches Left: <strong id="searchesLeft"><?= $searchesRemaining ?> / <?= $monthlyLimit ?></strong></span>
        </div>

        <button type="button" class="btn-settings" id="btnSettings">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m21 2-2 2m-1.5 1.5L14 9l-1.5-1.5 3.5-3.5"></path>
            <circle cx="7.5" cy="15.5" r="5.5"></circle>
            <path d="m11.5 11.5 4 4"></path>
          </svg>
          API Settings
        </button>
      </div>
    </div>
  </header>

  <!-- Main Content Area -->
  <main class="main-content">
    <div class="container">

      <!-- Hero Section -->
      <section class="hero-section" id="heroSection">
        <div class="hero-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
          </svg>
          Real-Time Malaysia Price Comparison
        </div>

        <h1 class="hero-title">
          Find the Cheapest Price<br>Across Malaysia Instantly
        </h1>

        <p class="hero-subtitle">
          Search any product once. Compare live prices & shipping across Shopee, Lazada, and TikTok Shop.
        </p>
      </section>

      <!-- Search Section -->
      <div class="search-wrapper">
        <form class="search-bar" id="searchForm" autocomplete="off">
          <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input 
            type="text" 
            id="searchInput" 
            class="search-input" 
            placeholder="Search product (e.g. HONOR X9d 5G, Yu Yee Oil 10ml, Sony XM5)..." 
            required
          >
          <button type="submit" class="search-submit">Search</button>
        </form>

        <!-- Autocomplete Dropdown -->
        <div class="autocomplete-dropdown" id="searchDropdown"></div>
      </div>

      <!-- Quick Try Keywords -->
      <div class="try-tags">
        <span>Try:</span>
        <button type="button" class="tag-btn" data-query="honor x9d 5g">
          <svg class="tag-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
            <polyline points="17 6 23 6 23 12"></polyline>
          </svg>
          honor x9d 5g
        </button>
        <button type="button" class="tag-btn" data-query="logitech m330 mouse">
          <svg class="tag-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
            <polyline points="17 6 23 6 23 12"></polyline>
          </svg>
          logitech m330 mouse
        </button>
        <button type="button" class="tag-btn" data-query="msi m99 pro mouse">
          <svg class="tag-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
            <polyline points="17 6 23 6 23 12"></polyline>
          </svg>
          msi m99 pro mouse
        </button>
        <button type="button" class="tag-btn" data-query="t3 oil">
          <svg class="tag-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
            <polyline points="17 6 23 6 23 12"></polyline>
          </svg>
          t3 oil
        </button>
      </div>

      <!-- Loading Spinner -->
      <div class="loader-overlay" id="loader">
        <div class="spinner"></div>
        <p style="color:#64748b; font-size:0.95rem;">Comparing live prices across Malaysian stores...</p>
      </div>

      <!-- Results Container -->
      <div class="results-container" id="resultsContainer">
        
        <!-- Hero Best Deal Card -->
        <div id="bestDealContainer"></div>

        <!-- Platform Comparison Cards Grid -->
        <div class="platform-grid" id="platformGrid"></div>

        <!-- All Offers List Card -->
        <div class="all-comparisons-card">
          <div class="table-header">
            <h3 class="th-title">All Price Comparisons (Cheapest First)</h3>
            <span class="offers-count-badge" id="offersCountBadge">0 offers</span>
          </div>
          <div class="comparison-list" id="comparisonList"></div>
        </div>

      </div>

      <!-- Comparing live listings footer badge -->
      <div class="platform-badges-wrapper">
        <div class="platform-badges-label">Comparing live listings from</div>
        <div class="platform-badges">
          <span class="platform-pill"><span class="dot dot-shopee"></span> Shopee MY</span>
          <span class="platform-pill"><span class="dot dot-lazada"></span> Lazada MY</span>
          <span class="platform-pill"><span class="dot dot-tiktok"></span> TikTok Shop MY</span>
        </div>
      </div>

    </div>
  </main>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <p>Malaysia Smart Price Finder • Shopee MY • Lazada MY • TikTok Shop MY</p>
      <div class="footer-links">
        <a href="<?= $basePath ?>/docs/Malaysia_Smart_Price_Finder_Architecture.md" target="_blank">Architecture &amp; API Integration Guide</a>
        <span>•</span>
        <a href="<?= $basePath ?>/data/sample_products_import.csv" download>Download Sample CSV</a>
      </div>
    </div>
  </footer>

  <!-- API Settings Modal -->
  <div class="modal-overlay" id="settingsModal">
    <div class="modal-box" style="max-width:540px; max-height:90vh; overflow-y:auto;">
      <div class="modal-header">
        <h3 class="modal-title">Api Key Settings</h3>
        <button type="button" class="modal-close" id="modalClose">&times;</button>
      </div>

      <div class="plan-stats-box">
        <div class="stat-row">
          <span class="stat-label">Current Plan:</span>
          <span class="stat-val" id="modalPlan">Free Plan</span>
        </div>
        <div class="stat-row">
          <span class="stat-label">Used This Month:</span>
          <span class="stat-val" id="modalUsed">72 / 250</span>
        </div>
        <div class="stat-row">
          <span class="stat-label">Searches Remaining:</span>
          <span class="stat-val green" id="modalRemaining">178 left</span>
        </div>
      </div>

      <!-- Main API Key -->
      <div class="form-group">
        <label class="form-label" for="modalApiKey">Global 3rd-Party API Key (Free Tier 250 Searches)</label>
        <div style="position:relative; display:flex; align-items:center;">
          <input type="password" id="modalApiKey" class="form-input" placeholder="Enter API key..." style="padding-right:2.5rem;">
          <button type="button" id="btnToggleKeyVisibility" title="Show / Hide API Key" style="position:absolute; right:8px; background:none; border:none; color:#64748b; cursor:pointer; font-size:0.85rem; padding:4px;">
            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
          </button>
        </div>
        <p style="font-size:0.75rem; color:#64748b; margin-top:4px;">Current Active Key: <code>SPF2026M</code> (Standard Preset). You can also enter SerpApi or RapidAPI key.</p>
      </div>

      <!-- Platform Direct API Keys (Collapsible or visible) -->
      <div style="margin:1.2rem 0; padding-top:1rem; border-top:1px dashed #cbd5e1;">
        <h4 style="font-size:0.9rem; color:#0f172a; margin-bottom:0.75rem; display:flex; align-items:center; gap:0.4rem;">
          Direct Platform Credentials (Shopee, Lazada, TikTok)
        </h4>

        <!-- Shopee -->
        <div class="form-group" style="margin-bottom:0.75rem;">
          <label class="form-label" style="display:flex; justify-content:space-between;">
            <span>🔴 Shopee Malaysia Partner ID &amp; Key</span>
          </label>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.5rem;">
            <input type="text" id="shopeeKey" class="form-input" placeholder="Partner ID" title="Shopee Partner ID">
            <input type="password" id="shopeeSecret" class="form-input" placeholder="Partner Secret Key" title="Shopee Secret Key">
          </div>
        </div>

        <!-- Lazada -->
        <div class="form-group" style="margin-bottom:0.75rem;">
          <label class="form-label" style="display:flex; justify-content:space-between;">
            <span>🔵 Lazada Malaysia App Key &amp; Secret</span>
          </label>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.5rem;">
            <input type="text" id="lazadaKey" class="form-input" placeholder="App Key" title="Lazada App Key">
            <input type="password" id="lazadaSecret" class="form-input" placeholder="App Secret" title="Lazada Secret">
          </div>
        </div>

        <!-- TikTok -->
        <div class="form-group" style="margin-bottom:0.75rem;">
          <label class="form-label" style="display:flex; justify-content:space-between;">
            <span>⚫ TikTok Shop Malaysia App Key &amp; Secret</span>
          </label>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.5rem;">
            <input type="text" id="tiktokKey" class="form-input" placeholder="App Key" title="TikTok App Key">
            <input type="password" id="tiktokSecret" class="form-input" placeholder="App Secret" title="TikTok Secret">
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="modalCacheMinutes">Cache Minutes</label>
        <input type="number" id="modalCacheMinutes" class="form-input" min="1" max="1440" value="15">
      </div>

      <div class="modal-actions">
        <button type="button" class="btn-clear" id="btnClearKey">Clear Global Key</button>
        <button type="button" class="btn-save" id="btnSaveSettings">Save All</button>
      </div>
    </div>
  </div>

  <script src="<?= $basePath ?>/public/js/app.js"></script>
</body>
</html>
