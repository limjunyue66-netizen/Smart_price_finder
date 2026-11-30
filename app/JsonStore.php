<?php

namespace App;

class JsonStore
{
    private static string $productsFile = __DIR__ . '/../data/products.json';
    private static string $logsFile = __DIR__ . '/../storage/search_logs.json';
    private static ?array $cachedProducts = null;

    public static function getAllProducts(): array
    {
        if (self::$cachedProducts !== null) {
            return self::$cachedProducts;
        }

        if (file_exists(self::$productsFile)) {
            $data = json_decode(file_get_contents(self::$productsFile), true);
            if (is_array($data)) {
                self::$cachedProducts = $data;
                return self::$cachedProducts;
            }
        }

        self::$cachedProducts = [];
        return self::$cachedProducts;
    }

    public static function searchProducts(string $query, ?string $platform = null): array
    {
        $all = self::getAllProducts();
        $query = trim(strtolower($query));
        if ($query === '') {
            return [];
        }

        $keywords = array_filter(explode(' ', $query));
        $matches = [];

        foreach ($all as $item) {
            if ($platform !== null && strcasecmp($item['platform'], $platform) !== 0) {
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

        // Sort by price ascending
        usort($matches, fn($a, $b) => $a['price'] <=> $b['price']);
        return $matches;
    }

    public static function logSearch(string $query, int $resultsCount): void
    {
        $dir = dirname(self::$logsFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $logs = [];
        if (file_exists(self::$logsFile)) {
            $existing = json_decode(file_get_contents(self::$logsFile), true);
            if (is_array($existing)) {
                $logs = $existing;
            }
        }

        $logs[] = [
            'query' => $query,
            'results_count' => $resultsCount,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Keep last 100 logs
        if (count($logs) > 100) {
            $logs = array_slice($logs, -100);
        }

        file_put_contents(self::$logsFile, json_encode($logs, JSON_PRETTY_PRINT));
    }
}
