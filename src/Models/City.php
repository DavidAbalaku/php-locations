<?php

declare(strict_types=1);

namespace PhpLocations\Models;

/**
 * City model for working with city data
 * 
 * @property int $id
 * @property string $name
 * @property int $country_id
 * @property int $city_code
 * @property string $latitude
 * @property string $longitude
 * @property bool $is_activated
 */
class City
{
    private static ?array $data = null;
    private array $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    /**
     * Get all cities from JSON data
     */
    public static function all(): array
    {
        $data = self::loadData();
        return array_map(fn($item) => new self($item), $data);
    }

    /**
     * Get active cities only
     */
    public static function getActive(): array
    {
        $data = self::loadData();
        $active = array_filter($data, fn($item) => ($item['is_activated'] ?? 1) == 1);
        return array_map(fn($item) => new self($item), $active);
    }

    /**
     * Get cities by country ID
     */
    public static function getByCountryId(int $countryId): array
    {
        $data = self::loadData();
        $filtered = array_filter($data, fn($item) => ($item['country_id'] ?? 0) == $countryId);
        return array_map(fn($item) => new self($item), $filtered);
    }

    /**
     * Find a city by ID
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

        $jsonPath = __DIR__ . '/../../database/data/cities.json';
        
        if (!file_exists($jsonPath)) {
            return [];
        }

        $content = file_get_contents($jsonPath);
        $data = json_decode($content, true);
        
        self::$data = is_array($data) ? $data : [];
        
        return self::$data;
    }

    /**
     * Get country for this city
     */
    public function getCountry(): ?Country
    {
        $countryId = $this->attributes['country_id'] ?? 0;
        return $countryId > 0 ? Country::find($countryId) : null;
    }

    /**
     * Get areas for this city
     */
    public function getAreas(): array
    {
        return Area::getByCityId($this->attributes['id'] ?? 0);
    }
}
