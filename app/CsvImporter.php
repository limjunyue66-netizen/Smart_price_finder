<?php

namespace App;

use PDO;

class CsvImporter
{
    public function importFromFile(string $filePath): int
    {
        if (!file_exists($filePath)) {
            return 0;
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return 0;
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return 0;
        }

        $headerMap = array_flip(array_map('trim', $header));
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO products 
            (sku, product_name, category, platform, store_name, price, currency, shipping_fee, free_shipping, product_url, rating, updated_at)
            VALUES 
            (:sku, :product_name, :category, :platform, :store_name, :price, :currency, :shipping_fee, :free_shipping, :product_url, :rating, :updated_at)
        ");

        $count = 0;
        $pdo->beginTransaction();

        while (($row = fgetcsv($handle)) !== false) {
            if (empty($row) || !isset($row[$headerMap['product_name'] ?? 1])) {
                continue;
            }

            $stmt->execute([
                ':sku' => $row[$headerMap['sku'] ?? -1] ?? ('SKU-' . uniqid()),
                ':product_name' => trim($row[$headerMap['product_name'] ?? 1]),
                ':category' => $row[$headerMap['category'] ?? 2] ?? 'General',
                ':platform' => trim($row[$headerMap['platform'] ?? 3]),
                ':store_name' => trim($row[$headerMap['store_name'] ?? 4]),
                ':price' => (float)($row[$headerMap['price'] ?? 5] ?? 0.0),
                ':currency' => $row[$headerMap['currency'] ?? 6] ?? 'MYR',
                ':shipping_fee' => (float)($row[$headerMap['shipping_fee'] ?? 7] ?? 0.0),
                ':free_shipping' => (int)($row[$headerMap['free_shipping'] ?? 8] ?? 1),
                ':product_url' => trim($row[$headerMap['product_url'] ?? 9]),
                ':rating' => (float)($row[$headerMap['rating'] ?? 10] ?? 5.0),
                ':updated_at' => $row[$headerMap['updated_at'] ?? 11] ?? date('Y-m-d H:i:s'),
            ]);
            $count++;
        }

        $pdo->commit();
        fclose($handle);

        return $count;
    }
}
