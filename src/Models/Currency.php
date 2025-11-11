<?php

declare(strict_types=1);

namespace PhpLocations\Models;

/**
 * Currency model for working with currency data
 * 
 * @property int $id
 * @property string $arabic
 * @property string $name
 * @property string $iso
 * @property string $symbol
 * @property float $exchange_rate
 * @property bool $is_activated
 * @property array $translations
 */
class Currency
{
    private static ?array $data = null;
    private array $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    /**
     * Get all currencies from JSON data
     */
    public static function all(): array
    {
        $data = self::loadData();
        return array_map(fn($item) => new self($item), $data);
    }

    /**
     * Get active currencies only
     */
    public static function getActive(): array
    {
        $data = self::loadData();
        $active = array_filter($data, fn($item) => ($item['is_activated'] ?? 1) == 1);
        return array_map(fn($item) => new self($item), $active);
    }

    /**
     * Find a currency by ID
     */
    public static function find(int $id): ?self
    {
        $data = self::loadData();
        foreach ($data as $item) {
            if (($item['id'] ?? null) == $id) {
                return new self($item);
            }
        }
        return null;
    }

    /**
     * Find a currency by ISO code
     */
    public static function findByIso(string $iso): ?self
    {
        $data = self::loadData();
        foreach ($data as $item) {
            if (($item['iso'] ?? '') === strtoupper($iso)) {
                return new self($item);
            }
        }
        return null;
    }

    /**
     * Get attribute value
     */
    public function __get(string $key)
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Check if attribute exists
     */
    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Get all attributes as array
     */
    public function toArray(): array
    {
        return $this->attributes;
    }

    /**
     * Load data from JSON file
     */
    private static function loadData(): array
    {
        if (self::$data !== null) {
            return self::$data;
        }

        $jsonPath = __DIR__ . '/../../database/data/currencies.json';
        
        if (!file_exists($jsonPath)) {
            return [];
        }

        $content = file_get_contents($jsonPath);
        $data = json_decode($content, true);
        
        self::$data = is_array($data) ? $data : [];
        
        return self::$data;
    }
}
