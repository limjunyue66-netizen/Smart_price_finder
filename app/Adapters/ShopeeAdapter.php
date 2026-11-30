<?php

namespace App\Adapters;

use App\JsonStore;

class ShopeeAdapter implements PlatformAdapter
{
    public function getPlatformName(): string
    {
        return 'Shopee Malaysia';
    }

    public function search(string $query): array
    {
        return JsonStore::searchProducts($query, 'Shopee Malaysia');
    }
}
