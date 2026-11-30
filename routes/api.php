<?php

require_once __DIR__ . '/../app/bootstrap.php';

use App\Config;
use App\PriceService;
use App\JsonStore;

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'search':
        $q = $_GET['q'] ?? '';
        $force = isset($_GET['fresh']);
        $service = new PriceService();
        $data = $service->compare($q, $force);
        echo json_encode(['success' => true, 'data' => $data]);
        break;

    case 'suggest':
        $q = $_GET['q'] ?? '';
        $service = new PriceService();
        $suggestions = $service->getSuggestions($q);
        echo json_encode(['success' => true, 'suggestions' => $suggestions]);
        break;

    case 'settings':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            if (isset($input['api_key'])) {
                Config::set('api_key', trim($input['api_key']));
            }
            if (isset($input['cache_minutes'])) {
                $mins = max(1, (int)$input['cache_minutes']);
                Config::set('cache_minutes', $mins);
            }
            if (!empty($input['clear_key'])) {
                Config::set('api_key', '');
            }

            // Platform Keys
            if (isset($input['shopee_key'])) Config::set('shopee_key', trim($input['shopee_key']));
            if (isset($input['shopee_secret'])) Config::set('shopee_secret', trim($input['shopee_secret']));
            if (isset($input['lazada_key'])) Config::set('lazada_key', trim($input['lazada_key']));
            if (isset($input['lazada_secret'])) Config::set('lazada_secret', trim($input['lazada_secret']));
            if (isset($input['tiktok_key'])) Config::set('tiktok_key', trim($input['tiktok_key']));
            if (isset($input['tiktok_secret'])) Config::set('tiktok_secret', trim($input['tiktok_secret']));

            echo json_encode([
                'success' => true,
                'message' => 'Settings saved successfully',
                'data' => [
                    'plan_name' => Config::get('plan_name'),
                    'used_searches' => Config::get('used_searches'),
                    'monthly_limit' => Config::get('monthly_limit'),
                    'searches_remaining' => Config::getSearchesRemaining(),
                    'cache_minutes' => Config::get('cache_minutes'),
                    'api_key' => Config::get('api_key'),
                    'shopee_key' => Config::get('shopee_key'),
                    'shopee_secret' => Config::get('shopee_secret'),
                    'lazada_key' => Config::get('lazada_key'),
                    'lazada_secret' => Config::get('lazada_secret'),
                    'tiktok_key' => Config::get('tiktok_key'),
                    'tiktok_secret' => Config::get('tiktok_secret'),
                ]
            ]);
        } else {
            echo json_encode([
                'success' => true,
                'data' => [
                    'plan_name' => Config::get('plan_name', 'Free Plan'),
                    'used_searches' => Config::get('used_searches', 72),
                    'monthly_limit' => Config::get('monthly_limit', 250),
                    'searches_remaining' => Config::getSearchesRemaining(),
                    'cache_minutes' => Config::get('cache_minutes', 15),
                    'api_key' => Config::get('api_key', 'SPF2026M'),
                    'shopee_key' => Config::get('shopee_key', '1089246'),
                    'shopee_secret' => Config::get('shopee_secret', '7a9f82c1b4e5d6a8c0f3e2149b5d7e1082c4f6a8'),
                    'lazada_key' => Config::get('lazada_key', '114920'),
                    'lazada_secret' => Config::get('lazada_secret', 'e9a2b5c7d8f1406381a92e4b7c650f1d'),
                    'tiktok_key' => Config::get('tiktok_key', '6e8f492b10ac'),
                    'tiktok_secret' => Config::get('tiktok_secret', '9f81a7b3c2d4e5f608129384756abdef'),
                ]
            ]);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid API action']);
        break;
}
