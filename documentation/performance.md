# Performance

## Data Caching

Models automatically cache JSON data in memory. Once loaded, data is reused for subsequent calls.

## Memory Usage

Large datasets (especially areas with 149,000+ records) are loaded into memory. Use `getActive()` methods to filter data before processing.

## Best Practices

```php
// Good: Filter before processing
$activeCountries = Country::getActive();
foreach ($activeCountries as $country) {
    // Process
}

// Less efficient: Filter during processing
$allCountries = Country::all();
foreach ($allCountries as $country) {
    if ($country->is_activated) {
        // Process
    }
}
```

## Pagination

For large datasets, implement pagination:

```php
function paginate(array $items, int $page = 1, int $perPage = 15): array
{
    $offset = ($page - 1) * $perPage;
    return array_slice($items, $offset, $perPage);
}

$cities = City::getByCountryId(1);
$paginated = paginate($cities, 1, 15);
```
