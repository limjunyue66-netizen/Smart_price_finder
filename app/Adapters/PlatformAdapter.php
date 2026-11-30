<?php

namespace App\Adapters;

interface PlatformAdapter
{
    /**
     * Search products for given query from the target e-commerce platform.
     *
     * @param string $query
     * @return array
     */
    public function search(string $query): array;

    /**
     * Return platform unique code or name
     *
     * @return string
     */
    public function getPlatformName(): string;
}
