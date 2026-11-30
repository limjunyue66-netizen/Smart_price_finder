<?php

namespace App\Adapters;

use App\JsonStore;

class OfficialStoreAdapter implements PlatformAdapter
{
    public function getPlatformName(): string
    {
        return 'Brand Official Stores';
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
            // Must be an official store
            if (!str_contains(strtolower($item['platform']), 'official')) {
                continue;
            }

            $name = strtolower($item['product_name']);
            $category = strtolower($item['category'] ?? '');
            $store = strtolower($item['store_name'] ?? '');
            $sku = strtolower($item['sku'] ?? '');

            $allMatched = true;
            foreach ($keywords as $kw) {
                if (!str_contains($name, $kw) && !str_contains($category, $kw) && !str_contains($store, $kw) && !str_contains($sku, $kw)) {
                    $allMatched = false;
                    break;
                }
            }

            if ($allMatched) {
                $matches[] = $item;
            }
        }

        return $matches;
    }
}
