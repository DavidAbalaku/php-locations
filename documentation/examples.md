# Examples

## Simple Dropdown

```php
<?php
use PhpLocations\Models\Country;

$countries = Country::getActive();
?>

<select name="country_id">
    <option value="">Select Country</option>
    <?php foreach ($countries as $country): ?>
        <option value="<?= $country->id ?>"><?= $country->name ?></option>
    <?php endforeach; ?>
</select>
```

## Display Location

```php
<?php
use PhpLocations\Models\Country;
use PhpLocations\Models\City;

$country = Country::findByIso2('US');
$city = City::find(123);

if ($country) {
    echo $country->emoji . ' ' . $country->name;
    if ($city) {
        echo ', ' . $city->name;
    }
}
?>
```

## API Endpoint

```php
<?php
require_once 'vendor/autoload.php';

use PhpLocations\Models\City;

header('Content-Type: application/json');

$countryId = $_GET['country_id'] ?? null;

if ($countryId) {
    $cities = City::getByCountryId((int)$countryId);
    $result = [];
    foreach ($cities as $city) {
        if ($city->is_activated) {
            $result[$city->id] = $city->name;
        }
    }
    echo json_encode($result);
} else {
    echo json_encode([]);
}
?>
```
