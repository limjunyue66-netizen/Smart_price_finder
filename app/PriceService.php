<?php

namespace App;

use App\Adapters\ShopeeAdapter;
use App\Adapters\LazadaAdapter;
use App\Adapters\TikTokAdapter;
use App\Adapters\OfficialStoreAdapter;
use App\Adapters\PharmacyAdapter;
use App\Adapters\ThirdPartyApiAdapter;

class PriceService
{
    private array $adapters = [];
    private string $cacheDir = __DIR__ . '/../storage/cache';

    public function __construct()
    {
        $this->adapters = [
            new OfficialStoreAdapter(),
            new ShopeeAdapter(),
            new LazadaAdapter(),
            new TikTokAdapter(),
            new PharmacyAdapter(),
        ];

        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0777, true);
        }
    }

    public function compare(string $rawQuery, bool $forceFresh = false): array
    {
        $query = trim($rawQuery);
        if ($query === '') {
            return [
                'query' => '',
                'total_offers' => 0,
                'cheapest_offer' => null,
                'platform_summaries' => [],
                'all_offers' => [],
                'from_cache' => false,
                'searches_left' => Config::getSearchesRemaining()
            ];
        }

        $cacheKey = md5(strtolower(preg_replace('/\s+/', ' ', $query)));
        $cacheFile = $this->cacheDir . '/' . $cacheKey . '.json';
        $cacheMinutes = (int)Config::get('cache_minutes', 15);
        $cacheTtl = $cacheMinutes * 60;

        // Cache hit
        if (!$forceFresh && file_exists($cacheFile)) {
            $mtime = filemtime($cacheFile);
            if ((time() - $mtime) < $cacheTtl) {
                $cached = json_decode(file_get_contents($cacheFile), true);
                if (is_array($cached)) {
                    $cached['from_cache'] = true;
                    $cached['searches_left'] = Config::getSearchesRemaining();
                    return $cached;
                }
            }
        }

        // 1. First try live 3rd-party API if configured
        $allOffers = ThirdPartyApiAdapter::fetchLiveResults($query);

        // 2. If empty or no 3rd-party API, aggregate from local platform adapters
        if (empty($allOffers)) {
            foreach ($this->adapters as $adapter) {
                $results = $adapter->search($query);
                foreach ($results as $item) {
                    $allOffers[] = $item;
                }
            }
        }

        // 3. Fallback: Broader fuzzy search if exact keyword intersection returned empty
        if (empty($allOffers)) {
            $all = JsonStore::getAllProducts();
            $queryTerms = explode(' ', strtolower($query));
            foreach ($all as $item) {
                $name = strtolower($item['product_name']);
                foreach ($queryTerms as $t) {
                    if (strlen($t) > 2 && str_contains($name, $t)) {
                        $allOffers[] = $item;
                        break;
                    }
                }
            }
        }

        // 4. Platform Deduplication: Keep lowest price offer per platform (no repeated platforms)
        $distinctPlatformOffers = [];
        foreach ($allOffers as $offer) {
            $platform = $offer['platform'];
            if (!isset($distinctPlatformOffers[$platform])) {
                $distinctPlatformOffers[$platform] = $offer;
            } else {
                if ($offer['price'] < $distinctPlatformOffers[$platform]['price']) {
                    $distinctPlatformOffers[$platform] = $offer;
                }
            }
        }
        $allOffers = array_values($distinctPlatformOffers);

        // Sort by price ascending
        usort($allOffers, fn($a, $b) => $a['price'] <=> $b['price']);

        // Best deal hero offer (Cheapest on top)
        $cheapestOffer = !empty($allOffers) ? $allOffers[0] : null;

        // Group by platform to get lowest price per platform
        $platformSummaries = [];
        foreach ($allOffers as $offer) {
            $pName = $offer['platform'];
            $platformSummaries[$pName] = [
                'platform' => $pName,
                'lowest_price' => (float)$offer['price'],
                'product_url' => $offer['product_url'],
                'is_cheapest' => false
            ];
        }

        if ($cheapestOffer && isset($platformSummaries[$cheapestOffer['platform']])) {
            $platformSummaries[$cheapestOffer['platform']]['is_cheapest'] = true;
        }

        uasort($platformSummaries, fn($a, $b) => $a['lowest_price'] <=> $b['lowest_price']);

        // Deduct monthly search quota and record query
        Config::recordSearch($query);
        JsonStore::logSearch($query, count($allOffers));

        $payload = [
            'query' => $query,
            'total_offers' => count($allOffers),
            'cheapest_offer' => $cheapestOffer,
            'platform_summaries' => array_values($platformSummaries),
            'all_offers' => $allOffers,
            'from_cache' => false,
            'searches_left' => Config::getSearchesRemaining(),
            'searches_used' => Config::get('used_searches', 72),
            'monthly_limit' => Config::get('monthly_limit', 250),
        ];

        file_put_contents($cacheFile, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $payload;
    }

    public function getSuggestions(string $input): array
    {
        $input = trim(strtolower($input));
        $recent = Config::get('recent_searches', []);

        if ($input === '') {
            return array_slice($recent, 0, 5);
        }

        $matched = [];
        foreach ($recent as $item) {
            if (stripos($item, $input) !== false) {
                $matched[] = $item;
            }
        }

        $all = JsonStore::getAllProducts();
        foreach ($all as $item) {
            $title = $item['product_name'];
            if (stripos($title, $input) !== false) {
                $shortTitle = mb_substr($title, 0, 48);
                if (!in_array($shortTitle, $matched)) {
                    $matched[] = $shortTitle;
                }
            }
        }

        return array_slice($matched, 0, 6);
    }
}
