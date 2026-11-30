document.addEventListener('DOMContentLoaded', () => {
  // Elements
  const searchForm = document.getElementById('searchForm');
  const searchInput = document.getElementById('searchInput');
  const searchDropdown = document.getElementById('searchDropdown');
  const resultsContainer = document.getElementById('resultsContainer');
  const heroSection = document.getElementById('heroSection');
  const loader = document.getElementById('loader');
  const searchesLeftEl = document.getElementById('searchesLeft');
  const brandLogo = document.getElementById('brandLogo');

  // Modal elements
  const btnSettings = document.getElementById('btnSettings');
  const settingsModal = document.getElementById('settingsModal');
  const modalClose = document.getElementById('modalClose');
  const modalPlan = document.getElementById('modalPlan');
  const modalUsed = document.getElementById('modalUsed');
  const modalRemaining = document.getElementById('modalRemaining');
  const modalApiKey = document.getElementById('modalApiKey');
  const modalCacheMinutes = document.getElementById('modalCacheMinutes');
  const btnSaveSettings = document.getElementById('btnSaveSettings');
  const btnClearKey = document.getElementById('btnClearKey');
  const btnToggleKeyVisibility = document.getElementById('btnToggleKeyVisibility');

  // Platform Direct Credentials Inputs
  const shopeeKeyInput = document.getElementById('shopeeKey');
  const shopeeSecretInput = document.getElementById('shopeeSecret');
  const lazadaKeyInput = document.getElementById('lazadaKey');
  const lazadaSecretInput = document.getElementById('lazadaSecret');
  const tiktokKeyInput = document.getElementById('tiktokKey');
  const tiktokSecretInput = document.getElementById('tiktokSecret');

  // Try tag buttons
  const tryButtons = document.querySelectorAll('.tag-btn');

  // Robust Base API URL determination
  let API_BASE = window.API_BASE;
  if (!API_BASE) {
    const rawPath = window.location.pathname.replace(/\/index\.php.*$/i, '').replace(/\/search.*$/i, '').replace(/\/$/, '');
    API_BASE = (rawPath ? rawPath : '') + '/routes/api.php';
  }

  // 1. Initial State Check (URL query param)
  const urlParams = new URLSearchParams(window.location.search);
  const initialQuery = urlParams.get('q');
  if (initialQuery) {
    searchInput.value = initialQuery;
    performSearch(initialQuery);
  }

  // Brand Logo click resets to homepage
  if (brandLogo) {
    brandLogo.addEventListener('click', () => {
      const cleanPath = window.location.pathname.replace(/\/search.*$/, '');
      window.history.pushState({}, '', cleanPath);
      resultsContainer.style.display = 'none';
      heroSection.style.display = 'block';
      searchInput.value = '';
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // 2. Try Tag clicks
  tryButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const query = btn.dataset.query;
      searchInput.value = query;
      performSearch(query);
    });
  });

  // 3. Search Form Submit
  searchForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const query = searchInput.value.trim();
    if (!query) {
      searchInput.focus();
      return;
    }
    searchDropdown.style.display = 'none';
    performSearch(query);
  });

  // 4. Autocomplete / Suggestions
  let debounceTimer = null;
  searchInput.addEventListener('input', () => {
    const term = searchInput.value.trim();
    clearTimeout(debounceTimer);

    if (term.length < 2) {
      searchDropdown.style.display = 'none';
      return;
    }

    debounceTimer = setTimeout(() => {
      fetch(`${API_BASE}?action=suggest&q=${encodeURIComponent(term)}`)
        .then(res => res.json())
        .then(res => {
          if (res.success && res.suggestions && res.suggestions.length > 0) {
            renderSuggestions(res.suggestions);
          } else {
            searchDropdown.style.display = 'none';
          }
        })
        .catch(() => {
          searchDropdown.style.display = 'none';
        });
    }, 200);
  });

  function renderSuggestions(suggestions) {
    searchDropdown.innerHTML = '';
    suggestions.forEach(item => {
      const row = document.createElement('div');
      row.className = 'autocomplete-item';
      row.innerHTML = `
        <div class="ac-left">
          <span class="ac-title">${escapeHtml(item)}</span>
          <span class="ac-sub">Recent Search</span>
        </div>
        <button type="button" class="btn-compare-live">Compare Live</button>
      `;

      row.addEventListener('click', () => {
        searchInput.value = item;
        searchDropdown.style.display = 'none';
        performSearch(item);
      });

      searchDropdown.appendChild(row);
    });
    searchDropdown.style.display = 'block';
  }

  // Close dropdown when clicked outside
  document.addEventListener('click', (e) => {
    if (!searchForm.contains(e.target)) {
      searchDropdown.style.display = 'none';
    }
  });

  // 5. Perform Search Function
  function performSearch(query) {
    // Update browser URL safely without breaking paths
    const url = new URL(window.location.href);
    url.searchParams.set('q', query);
    window.history.pushState({ path: url.toString() }, '', url.toString());

    // Update document title
    document.title = `Cheapest Price for ${query} - Malaysia Smart Price Finder`;

    // Show loading
    loader.style.display = 'block';
    resultsContainer.style.display = 'none';

    fetch(`${API_BASE}?action=search&q=${encodeURIComponent(query)}`)
      .then(res => {
        if (!res.ok) {
          throw new Error('HTTP status ' + res.status);
        }
        return res.json();
      })
      .then(response => {
        loader.style.display = 'none';
        if (response.success && response.data) {
          renderResults(response.data);
          updateQuotaDisplay(response.data.searches_left, response.data.monthly_limit || 250);
        }
      })
      .catch(err => {
        loader.style.display = 'none';
        alert('Failed to fetch price comparison data from: ' + API_BASE + '\n' + err.message);
      });
  }

  // 6. Render Search Results
  function renderResults(data) {
    resultsContainer.style.display = 'block';

    const bestDealContainer = document.getElementById('bestDealContainer');
    const platformGrid = document.getElementById('platformGrid');
    const comparisonList = document.getElementById('comparisonList');
    const offersCountBadge = document.getElementById('offersCountBadge');

    // Update count badge
    offersCountBadge.textContent = `${data.total_offers} offers`;

    // 6.1 Hero Best Deal Card
    if (data.cheapest_offer) {
      const best = data.cheapest_offer;
      const shippingLabel = best.free_shipping == 1 ? 'Free Delivery' : `Shipping RM ${parseFloat(best.shipping_fee).toFixed(2)}`;
      const bestUrl = resolveProductUrl(best.product_url);
      
      bestDealContainer.innerHTML = `
        <div class="best-deal-card">
          <div class="best-deal-badge">🏆 Cheapest Platform: ${escapeHtml(best.platform)}</div>
          <h2 class="best-deal-title">${escapeHtml(best.product_name)}</h2>
          <div class="best-deal-meta">Store: ${escapeHtml(best.store_name)} • ${shippingLabel}</div>
          <div class="best-deal-price">RM ${formatPrice(best.price)}</div>
          <a href="${escapeHtml(bestUrl)}" target="_blank" rel="noopener noreferrer" class="btn-buy-primary">
            Buy on ${escapeHtml(best.platform)}
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
              <polyline points="15 3 21 3 21 9"></polyline>
              <line x1="10" y1="14" x2="21" y2="3"></line>
            </svg>
          </a>
        </div>
      `;
    } else {
      bestDealContainer.innerHTML = `
        <div class="best-deal-card" style="border-color:#cbd5e1; text-align:center;">
          <h2 class="best-deal-title" style="color:#64748b;">No direct offers found for this query.</h2>
          <p style="margin-top:0.5rem; color:#94a3b8;">Try checking your spelling or search terms like "honor x9d 5g".</p>
        </div>
      `;
    }

    // 6.2 Platform Cards Grid
    platformGrid.innerHTML = '';
    if (data.platform_summaries && data.platform_summaries.length > 0) {
      data.platform_summaries.forEach(ps => {
        const pcard = document.createElement('a');
        pcard.href = resolveProductUrl(ps.product_url);
        pcard.target = '_blank';
        pcard.rel = 'noopener noreferrer';
        pcard.className = `platform-card ${ps.is_cheapest ? 'cheapest' : ''}`;
        pcard.style.display = 'block';
        pcard.style.cursor = 'pointer';
        pcard.innerHTML = `
          <div class="pcard-name" style="display:flex; justify-content:space-between; align-items:center;">
            <span>${escapeHtml(ps.platform)}</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
              <polyline points="15 3 21 3 21 9"></polyline>
              <line x1="10" y1="14" x2="21" y2="3"></line>
            </svg>
          </div>
          <div class="pcard-label">Lowest price</div>
          <div class="pcard-price">RM ${formatPrice(ps.lowest_price)}</div>
        `;
        platformGrid.appendChild(pcard);
      });
    }

    // 6.3 All Comparison Rows
    comparisonList.innerHTML = '';
    if (data.all_offers && data.all_offers.length > 0) {
      data.all_offers.forEach((offer, idx) => {
        const isCheapestRow = idx === 0;
        const row = document.createElement('div');
        row.className = `comparison-item ${isCheapestRow ? 'cheapest-row' : ''}`;

        const tagClass = getPlatformTagClass(offer.platform);
        const offerUrl = resolveProductUrl(offer.product_url);

        row.innerHTML = `
          <div class="c-item-left">
            <div class="c-badges">
              <span class="platform-tag ${tagClass}">${escapeHtml(offer.platform)}</span>
              ${isCheapestRow ? '<span class="badge-cheapest-pill">Cheapest</span>' : ''}
            </div>
            <div class="c-item-title">${escapeHtml(offer.product_name)}</div>
          </div>
          <div class="c-item-right">
            <div class="c-item-price">RM ${formatPrice(offer.price)}</div>
            <a href="${escapeHtml(offerUrl)}" target="_blank" rel="noopener noreferrer" class="btn-view-offer">
              View
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                <polyline points="15 3 21 3 21 9"></polyline>
                <line x1="10" y1="14" x2="21" y2="3"></line>
              </svg>
            </a>
          </div>
        `;
        comparisonList.appendChild(row);
      });
    }

    // Smooth scroll down to result card
    bestDealContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  // 7. Settings Modal Logic
  btnSettings.addEventListener('click', () => {
    fetch(`${API_BASE}?action=settings`)
      .then(res => {
        if (!res.ok) throw new Error('Failed to load settings');
        return res.json();
      })
      .then(res => {
        if (res.success && res.data) {
          modalPlan.textContent = res.data.plan_name;
          modalUsed.textContent = `${res.data.used_searches} / ${res.data.monthly_limit}`;
          modalRemaining.textContent = `${res.data.searches_remaining} left`;
          modalApiKey.value = res.data.api_key || '';
          modalCacheMinutes.value = res.data.cache_minutes || 15;

          if (shopeeKeyInput) shopeeKeyInput.value = res.data.shopee_key || '';
          if (shopeeSecretInput) shopeeSecretInput.value = res.data.shopee_secret || '';
          if (lazadaKeyInput) lazadaKeyInput.value = res.data.lazada_key || '';
          if (lazadaSecretInput) lazadaSecretInput.value = res.data.lazada_secret || '';
          if (tiktokKeyInput) tiktokKeyInput.value = res.data.tiktok_key || '';
          if (tiktokSecretInput) tiktokSecretInput.value = res.data.tiktok_secret || '';

          settingsModal.classList.add('active');
        }
      })
      .catch(err => {
        alert('Could not open settings: ' + err.message);
      });
  });

  modalClose.addEventListener('click', () => {
    settingsModal.classList.remove('active');
  });

  settingsModal.addEventListener('click', (e) => {
    if (e.target === settingsModal) {
      settingsModal.classList.remove('active');
    }
  });

  if (btnToggleKeyVisibility) {
    btnToggleKeyVisibility.addEventListener('click', () => {
      if (modalApiKey.type === 'password') {
        modalApiKey.type = 'text';
      } else {
        modalApiKey.type = 'password';
      }
    });
  }

  btnSaveSettings.addEventListener('click', () => {
    const payload = {
      api_key: modalApiKey.value.trim(),
      cache_minutes: parseInt(modalCacheMinutes.value, 10) || 15,
      shopee_key: shopeeKeyInput ? shopeeKeyInput.value.trim() : '',
      shopee_secret: shopeeSecretInput ? shopeeSecretInput.value.trim() : '',
      lazada_key: lazadaKeyInput ? lazadaKeyInput.value.trim() : '',
      lazada_secret: lazadaSecretInput ? lazadaSecretInput.value.trim() : '',
      tiktok_key: tiktokKeyInput ? tiktokKeyInput.value.trim() : '',
      tiktok_secret: tiktokSecretInput ? tiktokSecretInput.value.trim() : '',
    };

    fetch(`${API_BASE}?action=settings`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(res => res.json())
      .then(res => {
        if (res.success) {
          updateQuotaDisplay(res.data.searches_remaining, res.data.monthly_limit);
          settingsModal.classList.remove('active');
          alert('Settings & Platform API Keys updated successfully!');
        }
      })
      .catch(err => {
        alert('Error saving settings: ' + err.message);
      });
  });

  btnClearKey.addEventListener('click', () => {
    modalApiKey.value = '';
    modalApiKey.focus();
  });

  // Helper functions
  function updateQuotaDisplay(remaining, limit) {
    if (searchesLeftEl) {
      searchesLeftEl.textContent = `${remaining} / ${limit}`;
    }
  }

  function formatPrice(val) {
    return parseFloat(val).toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function getPlatformTagClass(platform) {
    if (platform.includes('Shopee')) return 'tag-shopee';
    if (platform.includes('Lazada')) return 'tag-lazada';
    if (platform.includes('TikTok')) return 'tag-tiktok';
    if (platform.includes('Watsons')) return 'tag-watsons';
    if (platform.includes('Official')) return 'tag-official';
    return 'tag-pharmacy';
  }

  function resolveProductUrl(url) {
    if (!url) return '#';
    if (url.startsWith('http://') || url.startsWith('https://')) {
      return url;
    }
    const base = window.APP_BASE_URL || '';
    return base + '/' + url.replace(/^\//, '');
  }

  function escapeHtml(str) {
    if (!str) return '';
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }
});
