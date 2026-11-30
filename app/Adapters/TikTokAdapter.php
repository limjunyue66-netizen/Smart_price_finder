<?php

namespace App\Adapters;

use App\JsonStore;

class TikTokAdapter implements PlatformAdapter
{
    public function getPlatformName(): string
    {
        return 'TikTok Shop Malaysia';
    }

    public function search(string $query): array
    {
        return JsonStore::searchProducts($query, 'TikTok Shop Malaysia');
    }
}
