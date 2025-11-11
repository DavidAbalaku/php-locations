<?php

declare(strict_types=1);

namespace PhpLocations\Models;

/**
 * Area model for working with area data
 * 
 * @property int $id
 * @property string $name
 * @property int $city_id
 * @property int $country_id
 * @property string $latitude
 * @property string $longitude
 * @property bool $is_activated
 */
class Area
{
    private static ?array $data = null;
    private array $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    /**
     * Get all areas from JSON data
     */
    public static function all(): array
    {
        $data = self::loadData();
        return array_map(fn($item) => new self($item), $data);
    }

    /**
     * Get active areas only
     */
    public static function getActive(): array
    {
        $data = self::loadData();
        $active = array_filter($data, fn($item) => ($item['is_activated'] ?? 1) == 1);
        return array_map(fn($item) => new self($item), $active);
    }

    /**
     * Get areas by city ID
     */
    public static function getByCityId(int $cityId): array
    {
        $data = self::loadData();
        $filtered = array_filter($data, fn($item) => ($item['city_id'] ?? 0) == $cityId);
        return array_map(fn($item) => new self($item), $filtered);
    }

    /**
     * Get areas by country ID
     */
    public static function getByCountryId(int $countryId): array
    {
        $data = self::loadData();
        $filtered = array_filter($data, fn($item) => ($item['country_id'] ?? 0) == $countryId);
        return array_map(fn($item) => new self($item), $filtered);
    }

    /**
     * Find an area by ID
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

        $jsonPath = __DIR__ . '/../../database/data/areas.json';
        
        if (!file_exists($jsonPath)) {
            return [];
        }

        $content = file_get_contents($jsonPath);
        $data = json_decode($content, true);
        
        self::$data = is_array($data) ? $data : [];
        
        return self::$data;
    }

    /**
     * Get city for this area
     */
    public function getCity(): ?City
    {
        $cityId = $this->attributes['city_id'] ?? 0;
        return $cityId > 0 ? City::find($cityId) : null;
    }

    /**
     * Get country for this area
     */
    public function getCountry(): ?Country
    {
        $countryId = $this->attributes['country_id'] ?? 0;
        return $countryId > 0 ? Country::find($countryId) : null;
    }
}
