<?php

namespace App;

class Config
{
    private static ?array $settings = null;
    private static string $configFile = __DIR__ . '/../storage/settings.json';

    public static function init(): void
    {
        if (self::$settings === null) {
            $defaultSettings = [
                'api_key' => 'SPF2026M',
                'cache_minutes' => 15,
                'monthly_limit' => 250,
                'used_searches' => 72,
                'plan_name' => 'Free Plan',
                'recent_searches' => [
                    'honor x9d 5g',
                    'honor x7e phone',
                    'logitech m330 mouse',
                    'msi m99 pro mouse',
                    't3 oil'
                ],
                'shopee_key' => '1089246',
                'shopee_secret' => '7a9f82c1b4e5d6a8c0f3e2149b5d7e1082c4f6a8',
                'lazada_key' => '114920',
                'lazada_secret' => 'e9a2b5c7d8f1406381a92e4b7c650f1d',
                'tiktok_key' => '6e8f492b10ac',
                'tiktok_secret' => '9f81a7b3c2d4e5f608129384756abdef',
            ];

            if (file_exists(self::$configFile)) {
                $loaded = json_decode(file_get_contents(self::$configFile), true);
                if (is_array($loaded)) {
                    self::$settings = array_merge($defaultSettings, $loaded);
                    return;
                }
            }

            self::$settings = $defaultSettings;
            self::save();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::init();
        return self::$settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        self::init();
        self::$settings[$key] = $value;
        self::save();
    }

    public static function all(): array
    {
        self::init();
        return self::$settings;
    }

    public static function save(): void
    {
        $dir = dirname(self::$configFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents(self::$configFile, json_encode(self::$settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public static function recordSearch(string $query): void
    {
        self::init();
        self::$settings['used_searches'] = min(
            self::$settings['monthly_limit'],
            (int)self::$settings['used_searches'] + 1
        );

        $query = trim($query);
        if ($query !== '') {
            $recent = self::$settings['recent_searches'] ?? [];
            $recent = array_values(array_filter($recent, fn($item) => strtolower($item) !== strtolower($query)));
            array_unshift($recent, $query);
            self::$settings['recent_searches'] = array_slice($recent, 0, 10);
        }

        self::save();
    }

    public static function getSearchesRemaining(): int
    {
        self::init();
        $limit = (int)self::$settings['monthly_limit'];
        $used = (int)self::$settings['used_searches'];
        return max(0, $limit - $used);
    }
}
