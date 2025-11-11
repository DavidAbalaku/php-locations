# Usage

## Basic Usage

### Countries

```php
use PhpLocations\Models\Country;

// Get all countries
$countries = Country::all();

// Get only active countries
$activeCountries = Country::getActive();

// Find by ID or ISO codes
$country = Country::find(1);
$country = Country::findByIso2('US');
$country = Country::findByIso3('USA');

// Access properties
echo $country->name;
echo $country->iso2;
echo $country->currency;

// Get cities for a country
$cities = $country->getCities();
```

### Cities

```php
use PhpLocations\Models\City;

// Get all cities
$cities = City::all();

// Get active cities
$activeCities = City::getActive();

// Get cities by country
$cities = City::getByCountryId(1);

// Find by ID
$city = City::find(1);

// Get related data
$country = $city->getCountry();
$areas = $city->getAreas();
```

### Areas

```php
use PhpLocations\Models\Area;

// Get all areas
$areas = Area::all();

// Get active areas
$activeAreas = Area::getActive();

// Get areas by city or country
$areas = Area::getByCityId(1);
$areas = Area::getByCountryId(1);

// Find by ID
$area = Area::find(1);

// Get related data
$city = $area->getCity();
$country = $area->getCountry();
```

### Currencies

```php
use PhpLocations\Models\Currency;

// Get all currencies
$currencies = Currency::all();

// Get active currencies
$activeCurrencies = Currency::getActive();

// Find by ID or ISO
$currency = Currency::find(1);
$currency = Currency::findByIso('USD');

// Access properties
echo $currency->name;
echo $currency->symbol;
```

### Languages

```php
use PhpLocations\Models\Language;

// Get all languages
$languages = Language::all();

// Find by ID or ISO
$language = Language::find(1);
$language = Language::findByIso('en');
```
