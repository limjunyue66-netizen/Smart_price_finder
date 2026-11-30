<?php

namespace App\Adapters;

use App\JsonStore;

class PharmacyAdapter implements PlatformAdapter
{
    public function getPlatformName(): string
    {
        return 'Pharmacies & Official Stores';
    }

    public function search(string $query): array
    {
        $all = JsonStore::getAllProducts();
        $query = trim(strtolower($query));
        if ($query === '') {
            return [];
        }

        $keywords = array_filter(explode(' ', $query));
        $matches = [];

        foreach ($all as $item) {
            // Exclude standard 3 platforms
            if (in_array($item['platform'], ['Shopee Malaysia', 'Lazada Malaysia', 'TikTok Shop Malaysia'])) {
                continue;
            }

            $name = strtolower($item['product_name']);
            $category = strtolower($item['category'] ?? '');
            $store = strtolower($item['store_name'] ?? '');

            $allMatched = true;
            foreach ($keywords as $kw) {
                if (!str_contains($name, $kw) && !str_contains($category, $kw) && !str_contains($store, $kw)) {
                    $allMatched = false;
                    break;
                }
            }

            if ($allMatched) {
                $matches[] = $item;
            }
        }

        usort($matches, fn($a, $b) => $a['price'] <=> $b['price']);
        return $matches;
    }
}
