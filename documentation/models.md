# Models

## Country

```php
Country::all(): array
Country::getActive(): array
Country::find(int $id): ?Country
Country::findByIso2(string $iso2): ?Country
Country::findByIso3(string $iso3): ?Country
$country->getCities(): array
```

## City

```php
City::all(): array
City::getActive(): array
City::getByCountryId(int $countryId): array
City::find(int $id): ?City
$city->getCountry(): ?Country
$city->getAreas(): array
```

## Area

```php
Area::all(): array
Area::getActive(): array
Area::getByCityId(int $cityId): array
Area::getByCountryId(int $countryId): array
Area::find(int $id): ?Area
$area->getCity(): ?City
$area->getCountry(): ?Country
```

## Currency

```php
Currency::all(): array
Currency::getActive(): array
Currency::find(int $id): ?Currency
Currency::findByIso(string $iso): ?Currency
```

## Language

```php
Language::all(): array
Language::find(int $id): ?Language
Language::findByIso(string $iso): ?Language
```
