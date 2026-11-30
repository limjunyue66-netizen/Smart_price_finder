<?php

namespace App\Adapters;

use App\JsonStore;

class LazadaAdapter implements PlatformAdapter
{
    public function getPlatformName(): string
    {
        return 'Lazada Malaysia';
    }

    public function search(string $query): array
    {
        return JsonStore::searchProducts($query, 'Lazada Malaysia');
    }
}
