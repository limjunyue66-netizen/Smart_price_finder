# Malaysia Smart Price Finder

> **Find the Cheapest Price Across Malaysia Instantly**  
> Real-Time Malaysia Price Comparison across Shopee MY, Lazada MY, TikTok Shop MY, Brand Official Stores, and Malaysian Retail Pharmacies (Watsons, Guardian, Caring).

---

## 📸 Screenshots & Previews

| Homepage Interface | Live Price Comparison Results |
| :---: | :---: |
| ![Homepage](docs/screenshots/01_homepage.png) | ![Search Results](docs/screenshots/02_search_results_honor.png) |

| Multi-Platform Comparison (Accessories) | Healthcare & Pharmacy Comparison |
| :---: | :---: |
| ![Logitech Mouse](docs/screenshots/03_search_results_mouse.png) | ![T3 Oil](docs/screenshots/04_search_results_t3_oil.png) |

---

## 🌟 Quick Start Guide

### 1. Requirements
- XAMPP / Apache with PHP 8.1+
- SQLite PDO extension enabled (default in PHP 8.2)

### 2. Running in XAMPP
1. Keep this project inside `C:\xampp\htdocs\Smart_price_finder`.
2. Start **Apache** in XAMPP Control Panel.
3. Open your browser and navigate to:
   - `http://localhost/Smart_price_finder/`
   - or `http://localhost/Malaysia Smart Price Finder/` (symbolic junction linked)

### 3. Alternative: Running via PHP Built-in Server
You can also launch instantly from terminal:
```bash
cd c:\xampp\htdocs\Smart_price_finder
php -S localhost:8080
```
Then visit `http://localhost:8080/`.

---

## 🏗️ Architecture & Features

1. **Clean Responsive UI / UX**:
   - Pixel-accurate implementation matching the product design specifications.
   - Header Quota Pill displaying remaining searches in real-time (`Searches Left: X / 250`).
   - Modal dialog for `API Key Settings` and customizable `Cache Minutes`.
   - Live autocomplete with `Compare Live` instant action.
   - Quick-try tags for trending Malaysian searches (`honor x9d 5g`, `logitech m330 mouse`, `msi m99 pro mouse`, `t3 oil`).

2. **Price Comparison Engine (`app/PriceService.php`)**:
   - Aggregates multi-platform offers via adapter pattern (`ShopeeAdapter`, `LazadaAdapter`, `TikTokAdapter`, `PharmacyAdapter`).
   - Automatically detects and highlights the **Cheapest Platform & Deal** with the Hero Card.
   - Summarizes lowest price per platform in a comparison grid.
   - Displays all sorted offers (Cheapest First) with platform badges, price formatting, and deep-link buttons.

3. **Rate Limiting & High-Throughput Caching**:
   - Monthly quota tracking with persistent storage.
   - Configurable TTL cache (default 15 minutes) to eliminate redundant outbound API requests.

4. **Compliance & Integration Alternatives**:
   - Detailed integration documentation for Shopee Affiliate API / Open Platform v2, Lazada Lazop, and TikTok Partner Center.
   - Full support for Involve Asia Affiliate Data Feeds and built-in CSV bulk import (`data/sample_products_import.csv`).

---

## 🤖 Master AI Prompt

Below is the Master AI Prompt designed to reproduce or scale this project:

```markdown
You are an expert full-stack engineer and enterprise system architect specializing in Southeast Asian e-commerce comparison platforms.

### Project Title
Malaysia Smart Price Finder (Real-Time Multi-Platform Price Comparison System)

### Goal
Build an ultra-fast, robust, and clean price comparison engine tailored for Malaysian shoppers. The platform aggregates live product prices, discounts, and shipping fees from Shopee Malaysia, Lazada Malaysia, TikTok Shop Malaysia, brand official stores, and major healthcare/pharmacy chains (Watsons, Guardian, Caring).

### Technical Stack
- Backend: PHP 8.1+ (PSR-4 compliant, modular MVC architecture, adapter pattern)
- Storage: SQLite / MySQL with automatic schema migrations and CSV bulk seeding
- Frontend: Responsive vanilla CSS & modern ES6 JavaScript (Zero heavy build dependencies, native fast rendering)
- Caching & Quota: Atomic monthly search quota management (e.g. 250 searches/mo) and file-based normalized TTL cache (default 15 mins)

### Core UI / UX Requirements
1. Header:
   - Brand Logo: "MALAYSIA SMART PRICE FINDER" with blue badge icon
   - Live Quota Pill: "Searches Left: [remaining] / [limit]"
   - Action Button: "API Settings" with key icon opening settings modal
2. Hero Section:
   - Badge: "⚡ Real-Time Malaysia Price Comparison"
   - Main Title: "Find the Cheapest Price Across Malaysia Instantly"
   - Subtitle: Clear description of cross-platform price search
   - Modern search input with magnifying glass, autofocus, search submit button
   - Live autocomplete suggestions showing search history and "Compare Live" buttons
   - Quick-try keyword tags: honor x9d 5g, logitech m330 mouse, msi m99 pro mouse, msi m99 pro, t3 oil
   - Supported platform indicator dots: Shopee MY (red), Lazada MY (blue), TikTok Shop MY (dark), Watsons/Guardian/Caring (green)
3. Results Presentation:
   - Hero Best Deal Card: Highlighted with green accent, trophy badge "Cheapest Platform", product title, store name, shipping status, large formatted price in RM, and direct "Buy on [Platform]" button
   - Platform Summary Grid: Quick cards showing lowest price for each platform, with the cheapest highlighted in green
   - All Price Comparisons (Cheapest First): Detailed table/list sorted strictly by ascending price, with platform tags, "Cheapest" pill for the top offer, and "View" outbound buttons
4. Settings Modal:
   - Plan info (Current Plan, Used This Month, Searches Remaining in bold green)
   - API Key masked input and Cache Minutes configuration
   - Action buttons: "Clear" and "Save"

### Integration & Architecture Documentation
Provide comprehensive architectural documentation (`docs/Malaysia_Smart_Price_Finder_Architecture.md`) detailing:
- Shopee Malaysia Affiliate Open API & Open Platform v2 HMAC-SHA256 signature flows
- Lazada Lazop REST gateway specifications
- TikTok Shop Partner Center Product Basic API scope and shop cipher authentication
- Compliant fallback solutions via Involve Asia affiliate feeds and automated CSV ingestion.
```

---

## 📄 License

This project is licensed under the terms of the [MIT License](LICENSE).
