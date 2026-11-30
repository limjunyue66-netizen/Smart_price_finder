<?php

namespace App\Adapters;

use App\Config;

class ThirdPartyApiAdapter
{
    /**
     * Fetch live price comparison results from 3rd-party aggregators (e.g. SerpApi Google Shopping Malaysia or RapidAPI).
     *
     * @param string $query
     * @return array
     */
    public static function fetchLiveResults(string $query): array
    {
        $apiKey = trim(Config::get('api_key', ''));
        if (empty($apiKey)) {
            return [];
        }

        // If user configured SerpApi Key (usually 64-char hex)
        if (strlen($apiKey) >= 32) {
            return self::querySerpApi($query, $apiKey);
        }

        return [];
    }

    private static function querySerpApi(string $query, string $apiKey): array
    {
        $url = 'https://serpapi.com/search.json?' . http_build_query([
            'engine' => 'google_shopping',
            'q' => $query,
            'gl' => 'my',
            'hl' => 'en',
            'api_key' => $apiKey,
            'num' => 10
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $resp = curl_exec($ch);
        curl_close($ch);

        if (!$resp) {
            return [];
        }

        $json = json_decode($resp, true);
        if (!isset($json['shopping_results']) || !is_array($json['shopping_results'])) {
            return [];
        }

        $offers = [];
        foreach ($json['shopping_results'] as $item) {
            $extractedPrice = $item['extracted_price'] ?? null;
            if (!$extractedPrice && isset($item['price'])) {
                preg_match('/[\d\.,]+/', $item['price'], $m);
                $extractedPrice = isset($m[0]) ? (float)str_replace(',', '', $m[0]) : 0;
            }

            if (!$extractedPrice) {
                continue;
            }

            $source = $item['source'] ?? 'Online Store';
            $platform = 'Online Store';
            if (stripos($source, 'Shopee') !== false) {
                $platform = 'Shopee Malaysia';
            } elseif (stripos($source, 'Lazada') !== false) {
                $platform = 'Lazada Malaysia';
            } elseif (stripos($source, 'TikTok') !== false) {
                $platform = 'TikTok Shop Malaysia';
            } else {
                $platform = $source;
            }

            $offers[] = [
                'sku' => 'SERP-' . ($item['position'] ?? uniqid()),
                'product_name' => $item['title'] ?? $query,
                'category' => 'General',
                'platform' => $platform,
                'store_name' => $source,
                'price' => (float)$extractedPrice,
                'currency' => 'MYR',
                'shipping_fee' => 0.0,
                'free_shipping' => 1,
                'product_url' => $item['link'] ?? '#',
                'rating' => (float)($item['rating'] ?? 4.8),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }

        return $offers;
    }
}
