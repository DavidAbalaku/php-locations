<?php

declare(strict_types=1);

namespace PhpLocations\Models;

/**
 * Country model for working with country data
 * 
 * @property int $id
 * @property string $name
 * @property string $iso3
 * @property string $iso2
 * @property string $numeric_code
 * @property string $phonecode
 * @property string $currency
 * @property string $currency_name
 * @property string $currency_symbol
 * @property string $tld
 * @property string $native_name
 * @property string $latitude
 * @property string $longitude
 * @property bool $is_activated
 * @property string $emoji
 * @property string $emojiU
 * @property array $translations
 */
class Country
{
    private static ?array $data = null;
    private array $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    /**
     * Get all countries from JSON data
     */
    public static function all(): array
    {
        $data = self::loadData();
        return array_map(fn($item) => new self($item), $data);
    }

    /**
     * Get active countries only
     */
    public static function getActive(): array
    {
        $data = self::loadData();
        $active = array_filter($data, fn($item) => ($item['is_activated'] ?? 1) == 1);
        return array_map(fn($item) => new self($item), $active);
    }

    /**
     * Find a country by ID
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
     * Find a country by ISO2 code
     */
    public static function findByIso2(string $iso2): ?self
    {
        $data = self::loadData();
        foreach ($data as $item) {
            if (($item['iso2'] ?? '') === strtoupper($iso2)) {
                return new self($item);
            }
        }
        return null;
    }

    /**
     * Find a country by ISO3 code
     */
    public static function findByIso3(string $iso3): ?self
    {
        $data = self::loadData();
        foreach ($data as $item) {
            if (($item['iso3'] ?? '') === strtoupper($iso3)) {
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

        $jsonPath = __DIR__ . '/../../database/data/countries.json';
        
        if (!file_exists($jsonPath)) {
            return [];
        }

        $content = file_get_contents($jsonPath);
        $data = json_decode($content, true);
        
        self::$data = is_array($data) ? $data : [];
        
        return self::$data;
    }

    /**
     * Get cities for this country
     */
    public function getCities(): array
    {
        return City::getByCountryId($this->attributes['id'] ?? 0);
    }
}
